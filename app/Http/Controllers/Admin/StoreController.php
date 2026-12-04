<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(Request $request): View
    {
        $stores = Store::with(['seller', 'category'])
            ->withCount('products')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.admin.stores.index', compact('stores'));
    }

    public function show(Store $store): View
    {
        $store->load(['seller', 'category', 'application']);
        $products = $store->products()->with('images')->latest()->paginate(10);

        return view('dashboard.admin.stores.show', compact('store', 'products'));
    }

    public function suspend(Request $request, Store $store, NotificationService $notifications): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $store->update([
            'status' => Store::STATUS_SUSPENDED,
            'suspended_at' => now(),
            'rejection_reason' => $data['reason'],
        ]);

        if ($store->seller) {
            $notifications->notifyUser(
                $store->seller,
                'Loja suspensa',
                'A loja “'.$store->name.'” foi suspensa. Motivo: '.$data['reason'],
                route('home.index'),
                'bi-shop',
            );
        }

        return back()->with('success', 'Loja suspensa.');
    }

    public function reactivate(Store $store, NotificationService $notifications): RedirectResponse
    {
        $store->update([
            'status' => Store::STATUS_APPROVED,
            'suspended_at' => null,
            'rejection_reason' => null,
            'approved_at' => $store->approved_at ?? now(),
        ]);

        if ($store->seller) {
            $notifications->notifyUser(
                $store->seller,
                'Loja reactivada',
                'A loja “'.$store->name.'” foi reactivada. Já podes voltar a vender.',
                route('seller.dashboard'),
                'bi-shop',
            );
        }

        return back()->with('success', 'Loja reactivada.');
    }

    public function toggleOfficial(Store $store): RedirectResponse
    {
        $store->update(['is_official' => ! $store->is_official]);

        return back()->with('success', 'Loja '.($store->is_official ? 'marcada' : 'desmarcada').' como oficial.');
    }
}
