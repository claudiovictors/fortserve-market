<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function show(Store $store): View
    {
        abort_unless($store->isApproved(), 404);

        $store->load(['category', 'seller']);

        $products = $store->activeProducts()
            ->with(['images', 'store'])
            ->latest()
            ->paginate(12);

        return view('pages.store', compact('store', 'products'));
    }
}
