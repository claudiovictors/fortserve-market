<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(private readonly NotificationService $notifications)
    {
    }

    public function index(Request $request): View
    {
        $reviews = $request->user()
            ->reviews()
            ->with('product.images')
            ->latest()
            ->paginate(10);

        return view('dashboard.customer.reviews', compact('reviews'));
    }

    public function create(Request $request, Product $product): View|RedirectResponse
    {
        $already = Review::where('user_id', $request->user()->id)->where('product_id', $product->id)->exists();

        if ($already) {
            return redirect()->route('products.show', $product)->with('error', 'Já avaliaste este produto.');
        }

        $purchased = $request->user()->orders()
            ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_SHIPPED, Order::STATUS_PROCESSING, Order::STATUS_CONFIRMED])
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->exists();

        abort_unless($purchased, 403, 'Só podes avaliar produtos que compraste.');

        return view('dashboard.customer.review-create', compact('product'));
    }

    public function store(ReviewRequest $request, Product $product): RedirectResponse
    {
        $purchased = $request->user()->orders()
            ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_SHIPPED, Order::STATUS_PROCESSING, Order::STATUS_CONFIRMED])
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->exists();

        abort_unless($purchased, 403, 'Só podes avaliar produtos que compraste.');

        $order = $request->user()->orders()
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->latest()
            ->first();

        DB::transaction(function () use ($request, $product, $order) {
            Review::updateOrCreate(
                ['user_id' => $request->user()->id, 'product_id' => $product->id],
                [
                    'store_id' => $product->store_id,
                    'order_id' => $order?->id,
                    'rating' => $request->integer('rating'),
                    'title' => $request->input('title'),
                    'comment' => $request->input('comment'),
                    'status' => Review::STATUS_APPROVED,
                ]
            );

            $avg = (float) $product->reviews()->avg('rating');
            $count = $product->reviews()->count();
            $product->update(['rating_avg' => round($avg, 2), 'rating_count' => $count]);
        });

        if ($product->store?->seller) {
            $this->notifications->notifyUser(
                $product->store->seller,
                'Nova avaliação recebida',
                $request->user()->name.' avaliou '.$product->name.' com '.$request->integer('rating').' estrelas.',
                route('seller.reviews.index'),
                'bi-star',
            );
        }

        return redirect()->route('products.show', $product)->with('success', 'Avaliação publicada. Obrigado!');
    }
}
