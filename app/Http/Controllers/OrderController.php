<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['items'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.customer.orders', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $order->load(['items.store', 'items.product.images']);

        return view('dashboard.customer.order-show', compact('order'));
    }

    public function cancel(Request $request, Order $order, NotificationService $notifications): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== Order::STATUS_PENDING) {
            return back()->with('error', 'Esta encomenda já não pode ser cancelada.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => Order::STATUS_CANCELLED]);
            $order->restoreStock();
        });

        $order->load('items.store.seller');

        foreach ($order->items->pluck('store')->filter()->unique('id') as $store) {
            if ($store->seller) {
                $notifications->notifyUser(
                    $store->seller,
                    'Encomenda cancelada pelo cliente',
                    'A encomenda '.$order->order_number.' foi cancelada pelo cliente.',
                    route('seller.orders.show', $order),
                    'bi-x-circle',
                );
            }
        }

        return back()->with('success', 'Encomenda cancelada e stock reposto.');
    }
}
