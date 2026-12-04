<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly NotificationService $notifications,
    ) {
    }

    public function index(): View|RedirectResponse
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'O teu carrinho está vazio.');
        }

        $subtotal = (float) $items->sum('line_total');
        $shipping = 0.0;

        return view('pages.checkout', compact('items', 'subtotal', 'shipping'));
    }

    public function store(\App\Http\Requests\CheckoutRequest $request): RedirectResponse
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'O teu carrinho está vazio.');
        }

        $data = $request->validated();
        $subtotal = (float) $items->sum('line_total');
        $shipping = strcasecmp($data['province'], 'Luanda') === 0 ? 0.0 : 2500.0;
        $total = $subtotal + $shipping;

        try {
            $order = DB::transaction(function () use ($request, $data, $items, $subtotal, $shipping, $total) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => $this->orderNumber(),
                'status' => Order::STATUS_PENDING,
                'payment_status' => Order::PAYMENT_PENDING,
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'discount' => 0,
                'total' => $total,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'province' => $data['province'],
                'municipality' => $data['municipality'],
                'address' => $data['address'],
                'notes' => $data['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($items as $item) {
                /** @var Product $product */
                $product = Product::whereKey($item['product']->id)->lockForUpdate()->first();

                if (! $product || $product->status !== Product::STATUS_ACTIVE) {
                    throw new \RuntimeException('Um dos produtos já não está disponível.');
                }

                if ($product->stock < $item['quantity']) {
                    throw new \RuntimeException('Stock insuficiente para '.$product->name.'.');
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'store_id' => $product->store_id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => (float) $product->price * $item['quantity'],
                    'options' => null,
                ]);

                $product->decrement('stock', $item['quantity']);
                $product->increment('sold_count', $item['quantity']);
            }

                return $order;
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        $this->cart->clear();

        $order->load('items.store.seller');

        foreach ($order->items->pluck('store')->filter()->unique('id') as $store) {
            if ($store->seller) {
                $this->notifications->notifyUser(
                    $store->seller,
                    'Nova encomenda recebida',
                    'Recebeste a encomenda '.$order->order_number.' no valor de '.number_format((float) $order->total, 0, ',', '.').' Kz.',
                    route('seller.orders.show', $order),
                    'bi-bag-check',
                );
            }
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Encomenda criada com sucesso. Obrigado pela tua compra!');
    }

    private function orderNumber(): string
    {
        do {
            $number = 'FS'.now()->format('ymd').strtoupper(Str::random(5));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
