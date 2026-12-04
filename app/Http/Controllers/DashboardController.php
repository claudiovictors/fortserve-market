<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\StoreApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isSeller() && $user->hasApprovedStore()) {
            return redirect()->route('seller.dashboard');
        }

        $orders = $user->orders()->with('items')->latest();

        $stats = [
            'orders' => (clone $orders)->count(),
            'pending' => (clone $orders)->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING, Order::STATUS_SHIPPED])->count(),
            'delivered' => (clone $orders)->where('status', Order::STATUS_DELIVERED)->count(),
            'spent' => (float) (clone $orders)->where('status', '!=', Order::STATUS_CANCELLED)->sum('total'),
            'favorites' => $user->favorites()->count(),
        ];

        $recentOrders = (clone $orders)->take(5)->get();

        $recommended = Product::with(['store', 'images'])
            ->active()
            ->inRandomOrder()
            ->take(6)
            ->get()
            ->map->toCardArray()
            ->all();

        $application = $user->latestStoreApplication;

        return view('dashboard.customer.index', compact('stats', 'recentOrders', 'recommended', 'application'));
    }
}
