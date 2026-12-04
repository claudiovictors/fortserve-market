<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $reviews = Review::with(['user', 'product.images', 'store'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($q) => $q->where('comment', 'like', '%'.$request->string('q').'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.admin.reviews.index', compact('reviews'));
    }

    public function updateStatus(Request $request, Review $review): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,pending,rejected'],
        ]);

        $review->update(['status' => $data['status']]);
        $this->refreshProductRating($review);

        return back()->with('success', 'Estado da avaliação actualizado.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $product = $review->product;
        $review->delete();

        if ($product) {
            $this->refreshProductRating($review);
        }

        return back()->with('success', 'Avaliação eliminada.');
    }

    private function refreshProductRating(Review $review): void
    {
        $product = $review->product;

        if (! $product) {
            return;
        }

        $approved = $product->allReviews()->where('status', Review::STATUS_APPROVED);

        $product->update([
            'rating_avg' => round((float) (clone $approved)->avg('rating'), 2),
            'rating_count' => (clone $approved)->count(),
        ]);
    }
}
