<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        $products = $store->products();

        $stats = [
            'products' => (clone $products)->count(),
            'active' => (clone $products)->where('status', Product::STATUS_ACTIVE)->count(),
            'pending' => (clone $products)->where('status', Product::STATUS_PENDING)->count(),
            'rejected' => (clone $products)->where('status', Product::STATUS_REJECTED)->count(),
            'low_stock' => (clone $products)->where('status', Product::STATUS_ACTIVE)->whereColumn('stock', '<=', 'low_stock_threshold')->count(),
            'orders' => Order::whereHas('items', fn ($q) => $q->where('store_id', $store->id))->count(),
            'pending_orders' => Order::whereHas('items', fn ($q) => $q->where('store_id', $store->id))
                ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING])
                ->count(),
            'sales' => (int) OrderItem::where('store_id', $store->id)
                ->whereHas('order', fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED))
                ->sum('quantity'),
            'revenue' => (float) OrderItem::where('store_id', $store->id)
                ->whereHas('order', fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED))
                ->sum('subtotal'),
        ];

        $recentOrders = Order::with(['items' => fn ($q) => $q->where('store_id', $store->id), 'user'])
            ->whereHas('items', fn ($q) => $q->where('store_id', $store->id))
            ->latest()
            ->take(6)
            ->get();

        $topProducts = (clone $products)
            ->with('images')
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = now()->startOfMonth()->subMonths($i);
            $end = (clone $start)->endOfMonth();

            $monthly[] = [
                'label' => $start->translatedFormat('M'),
                'value' => (float) OrderItem::where('store_id', $store->id)
                    ->whereHas('order', fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED)->whereBetween('created_at', [$start, $end]))
                    ->sum('subtotal'),
            ];
        }

        return view('dashboard.seller.index', compact('store', 'stats', 'recentOrders', 'topProducts', 'monthly'));
    }
}
