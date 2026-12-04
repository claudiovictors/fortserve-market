@extends('layouts.dashboard')

@section('title', 'Produto · ' . $product->name)

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head :title="$product->name" :subtitle="'Publicado em ' . $product->created_at->format('d/m/Y H:i')">
        <x-slot:actions>
            <a href="{{ route('admin.products.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <x-dashboard.status-badge :status="$product->status" />
        </x-slot:actions>
    </x-dashboard.page-head>

    @if ($product->rejection_reason)
        <div class="dash-alert dash-alert--error">
            <i class="bi bi-x-circle-fill"></i>
            <div><strong>Motivo de rejeição:</strong> {{ $product->rejection_reason }}</div>
        </div>
    @endif

    <div class="grid-2--wide grid-2">
        <div class="stack">
            <x-dashboard.card title="Informação do produto">
                <div class="product-detail">
                    <div class="product-detail__media">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    </div>

                    <div class="product-detail__body">
                        <div class="detail-list">
                            <div><dt>Loja</dt><dd>{{ $product->store?->name ?? '—' }}</dd></div>
                            <div><dt>Vendedor</dt><dd>{{ $product->store?->seller?->name ?? '—' }}</dd></div>
                            <div><dt>Categoria</dt><dd>{{ $product->category?->name ?? '—' }}</dd></div>
                            <div><dt>Referência</dt><dd>{{ $product->sku ?: '—' }}</dd></div>
                            <div><dt>Preço</dt><dd>{{ $fmt($product->price) }}</dd></div>
                            <div><dt>Preço antigo</dt><dd>{{ $product->compare_price ? $fmt($product->compare_price) : '—' }}</dd></div>
                            <div><dt>Stock</dt><dd>{{ $product->stock }}</dd></div>
                            <div><dt>Vendidos</dt><dd>{{ $product->sold_count }}</dd></div>
                            <div><dt>Avaliação</dt><dd>{{ number_format((float) $product->rating_avg, 1, ',', '') }} ({{ $product->rating_count }})</dd></div>
                        </div>
                    </div>
                </div>
            </x-dashboard.card>

            <x-dashboard.card title="Descrição">
                @if ($product->short_description)
                    <p class="cell-muted" style="margin-bottom:12px">{{ $product->short_description }}</p>
                @endif
                <div class="prose-dash">{!! nl2br(e($product->description)) !!}</div>
            </x-dashboard.card>

            <x-dashboard.card title="Imagens" :subtitle="$product->images->count() . ' imagem(ns)'">
                @if ($product->images->isNotEmpty())
                    <div class="image-grid">
                        @foreach ($product->images as $image)
                            <figure class="image-grid__item">
                                <img src="{{ asset($image->path) }}" alt="{{ $product->name }}">
                                @if ($image->is_primary)
                                    <figcaption>Principal</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                @else
                    <p class="cell-muted">Este produto não tem imagens.</p>
                @endif
            </x-dashboard.card>
        </div>

        <div class="stack">
            <x-dashboard.card title="Moderação">
                @if ($product->status === \App\Models\Product::STATUS_PENDING)
                    <p class="cell-muted" style="margin-bottom:14px">
                        Verifica a informação e as imagens antes de publicar o produto.
                    </p>
                    <form method="POST" action="{{ route('admin.products.approve', $product) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="dash-btn dash-btn--primary dash-btn--block">
                            <i class="bi bi-check2-circle"></i> Aprovar e publicar
                        </button>
                    </form>
                @else
                    <p class="cell-muted" style="margin-bottom:14px">
                        O produto está actualmente <strong>{{ strtolower($product->status) }}</strong>.
                    </p>
                @endif

                <form method="POST" action="{{ route('admin.products.reject', $product) }}" style="margin-top:14px">
                    @csrf
                    @method('PATCH')

                    <div class="form-field">
                        <label class="form-label" for="rejection_reason">Rejeitar produto</label>
                        <textarea class="form-textarea" id="rejection_reason" name="rejection_reason" rows="3" maxlength="1000" placeholder="Explica o que deve ser corrigido."></textarea>
                    </div>

                    <button type="submit" class="dash-btn dash-btn--danger dash-btn--block" style="margin-top:10px">
                        <i class="bi bi-x-circle"></i> Rejeitar produto
                    </button>
                </form>
            </x-dashboard.card>

            <x-dashboard.card title="Zona de risco">
                <p class="cell-muted" style="margin-bottom:12px">
                    Eliminar o produto remove-o permanentemente da plataforma.
                </p>
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                      onsubmit="return confirm('Eliminar este produto permanentemente?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dash-btn dash-btn--danger dash-btn--block">
                        <i class="bi bi-trash3"></i> Eliminar produto
                    </button>
                </form>
            </x-dashboard.card>

            @if ($product->reviews->isNotEmpty())
                <x-dashboard.card title="Avaliações" :subtitle="$product->reviews->count() . ' avaliação(ões)'">
                    <div class="activity-list">
                        @foreach ($product->reviews->take(5) as $review)
                            <div class="activity">
                                <span class="activity__icon activity__icon--orange"><i class="bi bi-star-fill"></i></span>
                                <div class="activity__body">
                                    <strong>{{ $review->user?->name ?? 'Cliente' }} · {{ $review->rating }}/5</strong>
                                    <small>{{ \Illuminate\Support\Str::limit($review->comment, 120) }}</small>
                                    <time>{{ $review->created_at->format('d/m/Y') }}</time>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-dashboard.card>
            @endif
        </div>
    </div>
@endsection
