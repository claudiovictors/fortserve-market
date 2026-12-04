<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::active()->orderBy('sort_order')->get();
        $slug = $request->string('categoria')->toString();
        $activeCategory = $slug !== '' ? $categories->firstWhere('slug', $slug) : null;

        $base = Product::with(['store', 'images', 'category'])->active();

        $query = clone $base;

        if ($request->filled('q')) {
            $query->search($request->string('q')->toString());
        }

        if ($activeCategory) {
            $query->where('category_id', $activeCategory->id);
        }

        $provinces = array_values(array_filter((array) $request->input('provincia', []), 'is_scalar'));
        if ($provinces) {
            $query->whereHas('store', fn (Builder $q) => $q->whereIn('province', $provinces));
        }

        $types = array_values((array) $request->input('tipo', []));
        if (in_array('oficial', $types, true)) {
            $query->where(fn (Builder $q) => $q->where('is_featured', true)->orWhereHas('store', fn (Builder $s) => $s->where('is_official', true)));
        }
        if (in_array('indicado', $types, true)) {
            $query->where('is_featured', true);
        }

        if ($request->filled('min') && is_numeric($request->input('min'))) {
            $query->where('price', '>=', (float) $request->input('min'));
        }
        if ($request->filled('max') && is_numeric($request->input('max'))) {
            $query->where('price', '<=', (float) $request->input('max'));
        }
        if (in_array((string) $request->input('nota'), ['3', '4'], true)) {
            $query->where('rating_avg', '>=', (int) $request->input('nota'));
        }
        if ($request->boolean('promo')) {
            $query->whereNotNull('compare_price');
        }

        $sort = (string) $request->input('ordem', 'relevancia');
        match ($sort) {
            'preco_asc' => $query->orderBy('price'),
            'preco_desc' => $query->orderByDesc('price'),
            'vendidos' => $query->orderByDesc('sold_count'),
            'avaliados' => $query->orderByDesc('rating_avg')->orderByDesc('rating_count'),
            'desconto' => $query->orderByRaw('(compare_price - price) / NULLIF(compare_price, 0) DESC'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $catCounts = (clone $base)
            ->selectRaw('category_id, count(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $cityCounts = Store::query()
            ->where('status', Store::STATUS_APPROVED)
            ->whereHas('products', fn (Builder $q) => $q->where('status', Product::STATUS_ACTIVE))
            ->selectRaw('province, count(*) as total')
            ->groupBy('province')
            ->pluck('total', 'province');

        $cities = Store::query()
            ->where('status', Store::STATUS_APPROVED)
            ->whereNotNull('province')
            ->distinct()
            ->orderBy('province')
            ->pluck('province');

        $tagCounts = [
            'oficial' => (clone $base)->where(fn (Builder $q) => $q->where('is_featured', true)->orWhereHas('store', fn (Builder $s) => $s->where('is_official', true)))->count(),
            'indicado' => (clone $base)->where('is_featured', true)->count(),
        ];

        $promoCount = (clone $base)->whereNotNull('compare_price')->count();

        $heading = $request->filled('q')
            ? 'Resultados para “'.$request->string('q')->toString().'”'
            : ($activeCategory?->name ?? 'Todos os produtos');

        return view('pages.products', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'catCounts' => $catCounts,
            'cityCounts' => $cityCounts,
            'cities' => $cities,
            'tagCounts' => $tagCounts,
            'promoCount' => $promoCount,
            'sort' => $sort,
            'heading' => $heading,
            'filters' => [
                'q' => $request->string('q')->toString(),
                'min' => $request->input('min'),
                'max' => $request->input('max'),
                'nota' => $request->input('nota'),
                'promo' => $request->boolean('promo'),
                'provincias' => $provinces,
                'tipos' => $types,
            ],
        ]);
    }

    public function show(Product $product): View
    {
        if ($product->status !== Product::STATUS_ACTIVE || ! $product->store?->isApproved()) {
            abort(404);
        }

        $product->increment('views');
        $product->load(['store', 'category', 'images', 'reviews.user']);

        $reviews = $product->reviews;

        $distribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($reviews as $review) {
            $distribution[$review->rating] = ($distribution[$review->rating] ?? 0) + 1;
        }

        $totalReviews = $reviews->count();
        $average = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;

        $paragraphs = array_values(array_filter(preg_split('/\r?\n+/', (string) $product->description) ?: []));

        $card = [
            'sku' => $product->sku ?: 'FS-'.str_pad((string) $product->id, 5, '0', STR_PAD_LEFT),
            'tag' => $product->is_featured || $product->store->is_official ? 'Oficial' : null,
            'title' => $product->name,
            'price' => (float) $product->price,
            'old' => $product->compare_price ? (float) $product->compare_price : null,
            'sold' => $product->sold_count > 0 ? $product->sold_count.' vendidos' : 'Novo na plataforma',
            'stock' => $product->stock,
            'images' => $product->images->isNotEmpty()
                ? $product->images->pluck('path')->all()
                : ['assets/products/img-1.webp'],
            'options' => [],
            'perks' => [
                ['icon' => 'bi-truck', 'text' => 'Entrega ao domicílio'],
                ['icon' => 'bi-shield-check', 'text' => 'Vendedor verificado'],
                ['icon' => 'bi-receipt', 'text' => 'Fatura legal incluída'],
                ['icon' => 'bi-arrow-repeat', 'text' => 'Devolução em 7 dias'],
            ],
            'seller' => [
                'name' => $product->store->name,
                'city' => $product->store->province ?? 'Angola',
                'official' => (bool) $product->store->is_official,
                'url' => route('stores.show', $product->store),
            ],
            'description' => $paragraphs ?: ['Sem descrição detalhada.'],
            'highlights' => array_values(array_filter([
                $product->short_description,
                $product->category?->name ? 'Categoria: '.$product->category->name : null,
                $product->stock > 0 ? 'Disponível em stock' : 'Sob encomenda',
            ])),
            'specs' => array_filter([
                'Referência' => $product->sku,
                'Categoria' => $product->category?->name,
                'Loja' => $product->store->name,
                'Província' => $product->store->province,
                'Stock' => $product->stock.' unidades',
            ]),
            'distribution' => $distribution,
            'reviews' => $reviews->map(fn ($r) => [
                'author' => $r->user?->name ?? 'Cliente',
                'rating' => $r->rating,
                'date' => $r->created_at->toDateString(),
                'helpful' => 0,
                'verified' => true,
                'title' => $r->title ?: 'Avaliação',
                'text' => $r->comment,
                'reply' => $r->seller_reply,
            ])->all(),
            'questions' => [],
        ];

        $related = Product::with(['store', 'images'])
            ->active()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn (Builder $q) => $q->where('category_id', $product->category_id))
            ->latest()
            ->take(6)
            ->get()
            ->map->toCardArray()
            ->all();

        $canReview = false;
        $alreadyReviewed = false;

        if ($user = auth()->user()) {
            $alreadyReviewed = $product->allReviews()->where('user_id', $user->id)->exists();

            $canReview = ! $alreadyReviewed && $user->orders()
                ->whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED])
                ->whereHas('items', fn (Builder $q) => $q->where('product_id', $product->id))
                ->exists();
        }

        return view('pages.product', [
            'product' => $card,
            'average' => $average,
            'total' => $totalReviews,
            'related' => $related,
            'productModel' => $product,
            'canReview' => $canReview,
            'alreadyReviewed' => $alreadyReviewed,
        ]);
    }
}
