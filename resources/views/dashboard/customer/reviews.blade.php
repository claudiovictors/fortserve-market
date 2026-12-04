@extends('layouts.dashboard')

@section('title', 'As minhas avaliações')

@section('content')
    @php
        $stars = function (int $rating) {
            $html = '';
            for ($i = 1; $i <= 5; $i++) {
                $html .= '<i class="bi ' . ($i <= $rating ? 'bi-star-fill' : 'bi-star') . '"></i>';
            }
            return new \Illuminate\Support\HtmlString($html);
        };
    @endphp

    <x-dashboard.page-head title="As minhas avaliações" subtitle="Opiniões que publicaste sobre produtos que compraste." />

    @if ($reviews->isEmpty())
        <div class="dash-card">
            <div class="empty-state">
                <span class="empty-state__icon"><i class="bi bi-star"></i></span>
                <h3>Ainda não avaliaste produtos</h3>
                <p>Depois de receberes uma encomenda, podes avaliar os produtos que compraste.</p>
                <a href="{{ route('orders.index') }}" class="dash-btn dash-btn--primary">Ver as minhas compras</a>
            </div>
        </div>
    @else
        <div class="stack">
            @foreach ($reviews as $review)
                <x-dashboard.card>
                    <div class="dash-review">
                        <img src="{{ $review->product?->image_url ?? asset('assets/products/img-1.webp') }}"
                             alt="{{ $review->product?->name }}" class="thumb thumb--lg">

                        <div class="dash-review__body">
                            <div class="dash-review__head">
                                <div>
                                    <a href="{{ $review->product ? route('products.show', $review->product) : '#' }}" class="dash-review__title">
                                        {{ $review->product?->name ?? 'Produto removido' }}
                                    </a>
                                    <span class="dash-stars">{{ $stars($review->rating) }}</span>
                                </div>
                                <x-dashboard.status-badge :status="$review->status" />
                            </div>

                            @if ($review->title)
                                <strong>{{ $review->title }}</strong>
                            @endif
                            <p>{{ $review->comment }}</p>
                            <small class="cell-muted">Publicada em {{ $review->created_at->format('d/m/Y') }}</small>

                            @if ($review->seller_reply)
                                <div class="dash-review__reply">
                                    <strong><i class="bi bi-arrow-return-right"></i> Resposta do vendedor</strong>
                                    <p>{{ $review->seller_reply }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </x-dashboard.card>
            @endforeach
        </div>

        <x-dashboard.pagination :paginator="$reviews" />
    @endif
@endsection
