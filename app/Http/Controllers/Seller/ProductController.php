<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\NotificationService;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly UploadService $uploads)
    {
    }

    public function index(Request $request): View
    {
        $store = $this->sellerStore($request);
        $status = $request->string('status')->toString();

        $products = $store->products()
            ->with(['category', 'images'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = $store->products()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard.seller.products.index', compact('products', 'counts', 'status'));
    }

    public function create(Request $request): View
    {
        $categories = Category::active()->orderBy('sort_order')->get();

        return view('dashboard.seller.products.create', compact('categories'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $store = $this->sellerStore($request);
        $data = $request->validated();

        $product = DB::transaction(function () use ($request, $data, $store) {
            $product = $store->products()->create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'sku' => $data['sku'] ?? null,
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'],
                'price' => $data['price'],
                'compare_price' => $data['compare_price'] ?? null,
                'stock' => $data['stock'],
                'low_stock_threshold' => $data['low_stock_threshold'] ?? 5,
                'status' => Product::STATUS_PENDING,
            ]);

            $this->storeImages($request, $product);

            return $product;
        });

        app(NotificationService::class)->notifyAdmins(
            'Novo produto para aprovação',
            $store->name.' submeteu o produto “'.$product->name.'”.',
            route('admin.products.show', $product),
            'bi-box-seam',
        );

        return redirect()->route('seller.products.index')->with('success', 'Produto submetido. Aguarda aprovação do administrador.');
    }

    public function edit(Request $request, Product $product): View
    {
        $this->authorizeProduct($request, $product);

        $categories = Category::active()->orderBy('sort_order')->get();
        $product->load('images');

        return view('dashboard.seller.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorizeProduct($request, $product);
        $data = $request->validated();

        DB::transaction(function () use ($request, $data, $product) {
            $product->fill([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'sku' => $data['sku'] ?? null,
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'],
                'price' => $data['price'],
                'compare_price' => $data['compare_price'] ?? null,
                'stock' => $data['stock'],
                'low_stock_threshold' => $data['low_stock_threshold'] ?? 5,
            ]);

            if ($product->status === Product::STATUS_REJECTED || $product->status === Product::STATUS_DRAFT) {
                $product->status = Product::STATUS_PENDING;
                $product->rejection_reason = null;
            }

            $product->save();

            $this->storeImages($request, $product);
        });

        return redirect()->route('seller.products.index')->with('success', 'Produto actualizado.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeProduct($request, $product);
        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Produto eliminado.');
    }

    public function destroyImage(Request $request, Product $product, ProductImage $image): RedirectResponse
    {
        $this->authorizeProduct($request, $product);
        abort_unless($image->product_id === $product->id, 404);

        $this->uploads->deletePublic($image->path);
        $image->delete();

        return back()->with('success', 'Imagem removida.');
    }

    private function sellerStore(Request $request): \App\Models\Store
    {
        return $request->user()->store()->where('status', 'approved')->firstOrFail();
    }

    private function authorizeProduct(Request $request, Product $product): void
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();
        abort_unless($product->store_id === $store->id, 403);
    }

    private function storeImages(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $order = (int) $product->images()->max('sort_order');

        foreach ($request->file('images') as $index => $file) {
            $path = $this->uploads->storePublic($file, 'products');
            $product->images()->create([
                'path' => $path,
                'is_primary' => ! $hasPrimary && $index === 0,
                'sort_order' => ++$order,
            ]);
        }
    }
}
