<?php

namespace App\Http\Controllers\Admin;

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
        $orders = Order::with('user')
            ->withCount('items')
            ->when($request->filled('q'), fn ($q) => $q->where('order_number', 'like', '%'.$request->string('q').'%')->orWhere('customer_name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('payment'), fn ($q) => $q->where('payment_status', $request->string('payment')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['items.store', 'items.product.images', 'user']);

        return view('dashboard.admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order, NotificationService $notifications): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                Order::STATUS_PENDING,
                Order::STATUS_CONFIRMED,
                Order::STATUS_PROCESSING,
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ])],
            'payment_status' => ['required', Rule::in([
                Order::PAYMENT_PENDING,
                Order::PAYMENT_PAID,
                Order::PAYMENT_FAILED,
                Order::PAYMENT_REFUNDED,
            ])],
        ]);

        $wasCancelled = $order->status === Order::STATUS_CANCELLED;

        DB::transaction(function () use ($order, $data, $wasCancelled) {
            $order->update($data);

            if (! $wasCancelled && $data['status'] === Order::STATUS_CANCELLED) {
                $order->restoreStock();
            }
        });

        if ($order->user) {
            $notifications->notifyUser(
                $order->user,
                'Encomenda actualizada',
                'A encomenda '.$order->order_number.' está agora “'.Order::statusLabel($data['status']).'”.',
                route('orders.show', $order),
                'bi-truck',
            );
        }

        return back()->with('success', 'Encomenda actualizada.');
    }
}
