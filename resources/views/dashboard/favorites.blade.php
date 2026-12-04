@extends('layouts.dashboard')

@section('title', 'Favoritos')

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head title="Lista de desejos" subtitle="Produtos que guardaste para comprar mais tarde.">
        <x-slot:actions>
            <a href="{{ route('products.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-bag"></i> Explorar produtos
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    @if ($products->isEmpty())
        <div class="dash-card">
            <div class="empty-state">
                <span class="empty-state__icon"><i class="bi bi-heart"></i></span>
                <h3>A tua lista está vazia</h3>
                <p>Guarda produtos com o coração para os encontrares mais tarde.</p>
                <a href="{{ route('products.index') }}" class="dash-btn dash-btn--primary">Ver produtos</a>
            </div>
        </div>
    @else
        <div class="dash-product-grid dash-product-grid--wide">
            @foreach ($products as $product)
                <article class="dash-product">
                    <a href="{{ route('products.show', $product) }}" class="dash-product__media">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                    </a>
                    <div class="dash-product__body">
                        <a href="{{ route('products.show', $product) }}" class="dash-product__title">{{ $product->name }}</a>
                        <strong class="dash-product__price">{{ $fmt($product->price) }}</strong>
                        <small><i class="bi bi-shop"></i> {{ $product->store?->name }}</small>

                        <div class="dash-product__actions">
                            <form method="POST" action="{{ route('favorites.toggle', $product) }}">
                                @csrf
                                <button type="submit" class="dash-btn dash-btn--outline dash-btn--sm">
                                    <i class="bi bi-heartbreak"></i> Remover
                                </button>
                            </form>
                            <a href="{{ route('products.show', $product) }}" class="dash-btn dash-btn--primary dash-btn--sm">Ver produto</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <x-dashboard.pagination :paginator="$products" />
    @endif
@endsection
