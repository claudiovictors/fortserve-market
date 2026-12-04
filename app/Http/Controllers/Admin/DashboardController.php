<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'sellers' => User::where('role', User::ROLE_SELLER)->count(),
            'stores_approved' => Store::where('status', Store::STATUS_APPROVED)->count(),
            'stores_pending' => Store::where('status', Store::STATUS_PENDING)->count(),
            'stores_rejected' => Store::where('status', Store::STATUS_REJECTED)->count(),
            'products_active' => Product::where('status', Product::STATUS_ACTIVE)->count(),
            'products_pending' => Product::where('status', Product::STATUS_PENDING)->count(),
            'orders' => Order::count(),
            'sales' => (float) Order::where('status', '!=', Order::STATUS_CANCELLED)->sum('total'),
        ];

        $recentApplications = StoreApplication::with('user')->latest()->take(5)->get();
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();

        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = now()->startOfMonth()->subMonths($i);
            $end = (clone $start)->endOfMonth();

            $monthly[] = [
                'label' => $start->translatedFormat('M'),
                'value' => (float) Order::where('status', '!=', Order::STATUS_CANCELLED)
                    ->whereBetween('created_at', [$start, $end])
                    ->sum('total'),
            ];
        }

        $topCategories = Category::withCount(['products' => fn ($q) => $q->where('status', Product::STATUS_ACTIVE)])
            ->orderByDesc('products_count')
            ->take(5)
            ->get();

        return view('dashboard.admin.index', compact(
            'stats', 'recentApplications', 'recentOrders', 'recentUsers', 'monthly', 'topCategories'
        ));
    }
}
