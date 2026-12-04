<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function index(): View
    {
        $items = $this->cart->items();
        $subtotal = (float) $items->sum('line_total');
        $saving = (float) $items->sum(fn ($item) => max(0, ((float) ($item['product']->compare_price ?? $item['product']->price) - (float) $item['product']->price)) * $item['quantity']);

        $related = Product::with(['store', 'images'])
            ->active()
            ->latest()
            ->take(6)
            ->get()
            ->map->toCardArray()
            ->all();

        return view('pages.cart', compact('items', 'subtotal', 'saving', 'related'));
    }

    public function add(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        abort_unless(
            $product->status === Product::STATUS_ACTIVE
            && $product->store?->isApproved()
            && $product->stock > 0,
            404
        );

        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:'.$product->stock],
            'redirect' => ['nullable', 'in:cart,checkout'],
        ]);

        $this->cart->add($product, (int) ($data['quantity'] ?? 1));

        if ($request->expectsJson()) {
            return response()->json(['count' => $this->cart->count(), 'message' => 'Produto adicionado ao carrinho.']);
        }

        if (($data['redirect'] ?? null) === 'checkout') {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', 'Produto adicionado ao carrinho.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:'.$product->stock],
        ]);

        $this->cart->update($product->id, (int) $data['quantity']);

        return redirect()->route('cart.index')->with('success', 'Carrinho actualizado.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product->id);

        return redirect()->route('cart.index')->with('success', 'Produto removido do carrinho.');
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return redirect()->route('cart.index')->with('success', 'Carrinho esvaziado.');
    }
}
