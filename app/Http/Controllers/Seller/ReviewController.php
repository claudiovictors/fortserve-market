<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        $reviews = Review::with(['user', 'product.images'])
            ->where('store_id', $store->id)
            ->latest()
            ->paginate(10);

        $average = (float) Review::where('store_id', $store->id)->where('status', Review::STATUS_APPROVED)->avg('rating');

        return view('dashboard.seller.reviews', compact('reviews', 'store', 'average'));
    }

    public function reply(Request $request, Review $review, NotificationService $notifications): RedirectResponse
    {
        $store = $request->user()->store()->where('status', 'approved')->firstOrFail();

        abort_unless($review->store_id === $store->id, 403);

        $data = $request->validate([
            'seller_reply' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $review->update([
            'seller_reply' => $data['seller_reply'],
            'replied_at' => now(),
        ]);

        if ($review->user && $review->product) {
            $notifications->notifyUser(
                $review->user,
                'O vendedor respondeu à tua avaliação',
                $store->name.' respondeu à avaliação de “'.$review->product->name.'”.',
                route('products.show', $review->product),
                'bi-chat-left-text',
            );
        }

        return back()->with('success', 'Resposta publicada.');
    }
}
