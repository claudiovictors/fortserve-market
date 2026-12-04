@extends('layouts.main')

@section('title', $store->name)

@section('content')
    <main class="home container catalog-page store-page">

        <nav class="breadcrumb" aria-label="Caminho">
            <a href="{{ route('home.index') }}">Início</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('products.index') }}">Produtos</a>
            <i class="bi bi-chevron-right"></i>
            <span aria-current="page">{{ $store->name }}</span>
        </nav>

        <section class="panel store-hero" aria-label="Sobre a loja">
            <div class="store-hero__banner">
                @if ($store->banner_url)
                    <img src="{{ $store->banner_url }}" alt="">
                @endif
            </div>

            <div class="store-hero__body">
                <img class="store-hero__logo" src="{{ $store->logo_url }}" alt="Logótipo de {{ $store->name }}">

                <div class="store-hero__info">
                    <h1 class="store-hero__name">
                        {{ $store->name }}
                        @if ($store->is_official)
                            <i class="bi bi-patch-check-fill" title="Loja oficial"></i>
                            <span class="visually-hidden">Loja oficial</span>
                        @endif
                    </h1>

                    <p class="store-hero__meta">
                        <span>
                            <i class="bi bi-geo-alt"></i>
                            {{ $store->municipality ? $store->municipality . ', ' : '' }}{{ $store->province ?? 'Angola' }}
                        </span>
                        @if ($store->category)
                            <span><i class="bi bi-tag"></i> {{ $store->category->name }}</span>
                        @endif
                    </p>
                </div>
            </div>

            @if ($store->description)
                <p class="store-hero__desc">{{ $store->description }}</p>
            @endif
        </section>

        <header class="catalog__head">
            <div>
                <h2 class="store-products-title">Produtos da loja</h2>
                <p class="catalog__count">
                    {{ $products->total() }} {{ $products->total() === 1 ? 'produto publicado' : 'produtos publicados' }}
                </p>
            </div>
        </header>

        @if ($products->isNotEmpty())
            <div class="panel">
                <div class="product-grid product-grid--4">
                    @foreach ($products as $product)
                        @include('components.products._product-card', ['product' => $product->toCardArray()])
                    @endforeach
                </div>
            </div>

            @if ($products->hasPages())
                <nav class="pagination" aria-label="Paginação">
                    @if ($products->onFirstPage())
                        <span class="pagination__nav is-disabled"><i class="bi bi-chevron-left"></i></span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="pagination__nav" aria-label="Página anterior"><i class="bi bi-chevron-left"></i></a>
                    @endif

                    @foreach ($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $n => $url)
                        @if ($n === $products->currentPage())
                            <span class="pagination__page is-current" aria-current="page">{{ $n }}</span>
                        @else
                            <a href="{{ $url }}" class="pagination__page">{{ $n }}</a>
                        @endif
                    @endforeach

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="pagination__nav" aria-label="Página seguinte"><i class="bi bi-chevron-right"></i></a>
                    @else
                        <span class="pagination__nav is-disabled"><i class="bi bi-chevron-right"></i></span>
                    @endif
                </nav>
            @endif
        @else
            <div class="panel catalog-empty">
                <span class="catalog-empty__icon"><i class="bi bi-box-seam"></i></span>
                <h2>Esta loja ainda não tem produtos</h2>
                <p>Volta em breve ou explora outros produtos da plataforma.</p>
                <a href="{{ route('products.index') }}" class="btn btn--solid">Ver todos os produtos <i class="bi bi-arrow-right"></i></a>
            </div>
        @endif
    </main>
@endsection