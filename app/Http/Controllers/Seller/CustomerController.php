<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        $customers = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('users', 'users.id', '=', 'orders.user_id')
            ->where('order_items.store_id', $store->id)
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->select([
                'users.id',
                'users.name',
                'users.email',
                'users.phone',
                DB::raw('SUM(order_items.subtotal) as total_spent'),
                DB::raw('COUNT(DISTINCT orders.id) as orders_count'),
                DB::raw('MAX(orders.created_at) as last_order_at'),
            ])
            ->groupBy('users.id', 'users.name', 'users.email', 'users.phone')
            ->orderByDesc('total_spent')
            ->paginate(15);

        return view('dashboard.seller.customers', compact('customers', 'store'));
    }
}
