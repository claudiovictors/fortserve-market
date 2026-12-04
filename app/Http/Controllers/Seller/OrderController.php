<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        $orders = Order::with(['items' => fn ($q) => $q->where('store_id', $store->id), 'user'])
            ->whereHas('items', fn ($q) => $q->where('store_id', $store->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.seller.orders.index', compact('orders', 'store'));
    }

    public function show(Request $request, Order $order): View
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        abort_unless($order->items()->where('store_id', $store->id)->exists(), 403);

        $order->load(['items' => fn ($q) => $q->where('store_id', $store->id), 'items.product.images', 'user']);

        return view('dashboard.seller.orders.show', compact('order', 'store'));
    }

    public function updateStatus(Request $request, Order $order, NotificationService $notifications): RedirectResponse
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        abort_unless($order->items()->where('store_id', $store->id)->exists(), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in([
                Order::STATUS_PENDING,
                Order::STATUS_CONFIRMED,
                Order::STATUS_PROCESSING,
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ])],
        ]);

        $wasCancelled = $order->status === Order::STATUS_CANCELLED;

        DB::transaction(function () use ($order, $data, $wasCancelled) {
            $order->update(['status' => $data['status']]);

            if (! $wasCancelled && $data['status'] === Order::STATUS_CANCELLED) {
                $order->restoreStock();
            }
        });

        if ($order->user) {
            $notifications->notifyUser(
                $order->user,
                'Estado da encomenda actualizado',
                'A encomenda '.$order->order_number.' está agora “'.Order::statusLabel($data['status']).'”.',
                route('orders.show', $order),
                'bi-truck',
            );
        }

        return back()->with('success', 'Estado da encomenda actualizado.');
    }
}
