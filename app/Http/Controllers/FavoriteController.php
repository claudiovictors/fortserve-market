<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['store', 'images'])
            ->whereHas('favoritedBy', fn ($q) => $q->where('users.id', auth()->id()))
            ->active()
            ->paginate(12);

        return view('dashboard.favorites', compact('products'));
    }

    public function toggle(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $exists = $user->favorites()->where('product_id', $product->id)->exists();

        if ($exists) {
            $user->favorites()->detach($product->id);
        } else {
            $user->favorites()->attach($product->id);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'favorited' => ! $exists,
                'message' => $exists ? 'Removido dos favoritos.' : 'Adicionado aos favoritos.',
            ]);
        }

        return back()->with('success', $exists ? 'Removido dos favoritos.' : 'Adicionado aos favoritos.');
    }
}
