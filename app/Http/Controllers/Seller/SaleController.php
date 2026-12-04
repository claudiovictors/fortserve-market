<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        $items = OrderItem::with(['order', 'product.images'])
            ->where('store_id', $store->id)
            ->whereHas('order', fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED))
            ->when($request->filled('from'), fn ($q) => $q->whereHas('order', fn ($o) => $o->whereDate('created_at', '>=', $request->input('from'))))
            ->when($request->filled('to'), fn ($q) => $q->whereHas('order', fn ($o) => $o->whereDate('created_at', '<=', $request->input('to'))))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'revenue' => (float) OrderItem::where('store_id', $store->id)
                ->whereHas('order', fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED))
                ->sum('subtotal'),
            'units' => (int) OrderItem::where('store_id', $store->id)
                ->whereHas('order', fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED))
                ->sum('quantity'),
            'orders' => OrderItem::where('store_id', $store->id)
                ->whereHas('order', fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED))
                ->distinct('order_id')
                ->count('order_id'),
        ];

        return view('dashboard.seller.sales', compact('items', 'stats', 'store'));
    }
}
