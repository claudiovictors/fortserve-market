@extends('layouts.dashboard')

@section('title', 'Avaliações')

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

    <x-dashboard.page-head title="Avaliações" subtitle="Opiniões dos clientes sobre os teus produtos.">
        <x-slot:actions>
            <a href="{{ route('stores.show', $store) }}" target="_blank" class="dash-btn dash-btn--outline">
                <i class="bi bi-box-arrow-up-right"></i> Ver loja
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="stats-grid stats-grid--3">
        <x-dashboard.stat-card title="Média" :value="number_format($average, 1, ',', '') . ' / 5'" icon="bi-star-fill" tone="yellow" hint="Avaliações aprovadas" />
        <x-dashboard.stat-card title="Total" :value="$reviews->total()" icon="bi-chat-left-text" tone="blue" hint="Todas as avaliações" />
        <x-dashboard.stat-card title="Com resposta" :value="$reviews->getCollection()->whereNotNull('seller_reply')->count()" icon="bi-reply" tone="green" hint="Nesta página" />
    </div>

    @if ($reviews->isEmpty())
        <div class="dash-card">
            <div class="empty-state">
                <span class="empty-state__icon"><i class="bi bi-star"></i></span>
                <h3>Ainda não tens avaliações</h3>
                <p>Quando os clientes avaliarem os teus produtos, as opiniões aparecem aqui.</p>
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

                            <small class="cell-muted">
                                {{ $review->user?->name ?? 'Cliente' }} · {{ $review->created_at->format('d/m/Y') }}
                            </small>

                            @if ($review->title)
                                <strong style="display:block;margin-top:8px">{{ $review->title }}</strong>
                            @endif
                            <p style="margin-top:6px">{{ $review->comment }}</p>

                            @if ($review->seller_reply)
                                <div class="dash-review__reply">
                                    <strong><i class="bi bi-arrow-return-right"></i> A tua resposta</strong>
                                    <p>{{ $review->seller_reply }}</p>
                                    <small class="cell-muted">{{ $review->replied_at?->format('d/m/Y H:i') }}</small>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('seller.reviews.reply', $review) }}" style="margin-top:12px">
                                @csrf
                                <div class="form-field">
                                    <label class="form-label" for="seller_reply_{{ $review->id }}">
                                        {{ $review->seller_reply ? 'Actualizar resposta' : 'Responder ao cliente' }}
                                    </label>
                                    <textarea class="form-textarea" id="seller_reply_{{ $review->id }}" name="seller_reply" rows="2" maxlength="1000" required placeholder="Responde de forma profissional e útil.">{{ old('seller_reply', $review->seller_reply) }}</textarea>
                                    @error('seller_reply')<p class="form-error">{{ $message }}</p>@enderror
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="dash-btn dash-btn--primary dash-btn--sm">
                                        <i class="bi bi-send"></i> Publicar resposta
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </x-dashboard.card>
            @endforeach
        </div>

        <x-dashboard.pagination :paginator="$reviews" />
    @endif
@endsection
