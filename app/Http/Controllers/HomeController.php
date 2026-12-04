<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\SellerCta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $base = Product::with(['store', 'images', 'category'])->active();

        $featured = (clone $base)
            ->where('is_featured', true)
            ->orderByDesc('sold_count')
            ->take(8)
            ->get();

        if ($featured->isEmpty()) {
            $featured = (clone $base)
                ->orderByDesc('sold_count')
                ->take(8)
                ->get();
        }

        $featuredProducts = $featured->map->toCardArray()->all();

        $categories = Category::active()
            ->withCount([
                'products as active_products_count' => fn (Builder $query) => $query->active(),
            ])
            ->orderBy('sort_order')
            ->get();

        return view('pages.home', [
            'featuredProducts' => $featuredProducts,
            'heroProduct' => $featuredProducts[0] ?? null,
            'categories' => $categories,
            'sellerCta' => SellerCta::for(auth()->user()),
        ]);
    }
}
