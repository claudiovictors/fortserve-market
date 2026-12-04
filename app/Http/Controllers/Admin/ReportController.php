<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $from = now()->startOfMonth()->subMonths(11);

        $monthly = [];
        for ($i = 0; $i < 12; $i++) {
            $start = (clone $from)->addMonths($i);
            $end = (clone $start)->endOfMonth();

            $monthly[] = [
                'label' => $start->translatedFormat('M Y'),
                'orders' => Order::where('status', '!=', Order::STATUS_CANCELLED)->whereBetween('created_at', [$start, $end])->count(),
                'revenue' => (float) Order::where('status', '!=', Order::STATUS_CANCELLED)->whereBetween('created_at', [$start, $end])->sum('total'),
            ];
        }

        $topStores = Store::withCount('products')
            ->withSum('orderItems as revenue', 'subtotal')
            ->orderByDesc('revenue')
            ->take(10)
            ->get();

        $topCategories = Category::withCount(['products' => fn ($q) => $q->where('status', Product::STATUS_ACTIVE)])
            ->orderByDesc('products_count')
            ->take(10)
            ->get();

        $statusBreakdown = Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $totals = [
            'users' => User::count(),
            'stores' => Store::where('status', Store::STATUS_APPROVED)->count(),
            'products' => Product::where('status', Product::STATUS_ACTIVE)->count(),
            'orders' => Order::count(),
            'revenue' => (float) Order::where('status', '!=', Order::STATUS_CANCELLED)->sum('total'),
        ];

        return view('dashboard.admin.reports', compact('monthly', 'topStores', 'topCategories', 'statusBreakdown', 'totals'));
    }
}
