<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use App\Services\NotificationService;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['store', 'category', 'images'])
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Product::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard.admin.products.index', compact('products', 'counts'));
    }

    public function show(Product $product): View
    {
        $product->load(['store.seller', 'category', 'images', 'reviews.user']);

        return view('dashboard.admin.products.show', compact('product'));
    }

    public function approve(Product $product, NotificationService $notifications): RedirectResponse
    {
        abort_unless($product->store?->isApproved(), 403, 'A loja do produto não está activa.');

        $product->update([
            'status' => Product::STATUS_ACTIVE,
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);

        if ($product->store->seller) {
            $notifications->notifyUser(
                $product->store->seller,
                'Produto aprovado',
                'O produto “'.$product->name.'” foi aprovado e já está visível na loja.',
                route('products.show', $product),
                'bi-box-seam',
            );
        }

        return back()->with('success', 'Produto aprovado e publicado.');
    }

    public function reject(Request $request, Product $product, NotificationService $notifications): RedirectResponse
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $product->update([
            'status' => Product::STATUS_REJECTED,
            'rejection_reason' => $data['rejection_reason'],
        ]);

        if ($product->store?->seller) {
            $notifications->notifyUser(
                $product->store->seller,
                'Produto rejeitado',
                'O produto “'.$product->name.'” foi rejeitado. Motivo: '.$data['rejection_reason'],
                route('seller.products.edit', $product),
                'bi-x-circle',
            );
        }

        return back()->with('success', 'Produto rejeitado.');
    }

    public function destroy(Product $product, UploadService $uploads): RedirectResponse
    {
        foreach ($product->images as $image) {
            $uploads->deletePublic($image->path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produto eliminado.');
    }
}
