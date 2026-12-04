@extends('layouts.main')

@php
    $fmt  = fn ($v) => number_format($v, 0, ',', '.') . ' Kz';

    $f = [
        'q'      => $filters['q'] ?? '',
        'cat'    => $activeCategory?->slug,
        'cities' => $filters['provincias'] ?? [],
        'tags'   => $filters['tipos'] ?? [],
        'min'    => $filters['min'] ?? null,
        'max'    => $filters['max'] ?? null,
        'rating' => (int) ($filters['nota'] ?? 0),
        'promo'  => (bool) ($filters['promo'] ?? false),
    ];

    $tagLabels = ['oficial' => 'Loja oficial', 'indicado' => 'Indicado'];
    $total     = $products->total();
    $base      = route('products.index');

    $buildUrl = function (array $query) use ($base) {
        return $base . ($query ? '?' . http_build_query($query) : '');
    };

    $without = function ($keys, $value = null) use ($buildUrl) {
        $query = request()->query();
        unset($query['page']);
        foreach ((array) $keys as $key) {
            if ($value !== null && isset($query[$key]) && is_array($query[$key])) {
                $query[$key] = array_values(array_filter($query[$key], fn ($v) => (string) $v !== (string) $value));
                if (! $query[$key]) unset($query[$key]);
            } else {
                unset($query[$key]);
            }
        }
        return $buildUrl($query);
    };

    $clearAll = $buildUrl($f['q'] !== '' ? ['q' => $f['q']] : []);

    $chips = [];
    if ($f['q'] !== '') $chips[] = ['label' => 'Pesquisa: ' . $f['q'], 'url' => $without('q'), 'filter' => false];
    if ($activeCategory) $chips[] = ['label' => $activeCategory->name, 'url' => $without('categoria'), 'filter' => true];
    foreach ($f['cities'] as $c) $chips[] = ['label' => $c, 'url' => $without('provincia', $c), 'filter' => true];
    foreach ($f['tags'] as $t)   $chips[] = ['label' => $tagLabels[$t] ?? $t, 'url' => $without('tipo', $t), 'filter' => true];
    if ($f['min'] !== null || $f['max'] !== null) {
        $chips[] = [
            'label'  => ($f['min'] !== null ? number_format((float) $f['min'], 0, ',', '.') : '0') . ' – '
                      . ($f['max'] !== null ? number_format((float) $f['max'], 0, ',', '.') : 'sem limite') . ' Kz',
            'url'    => $without(['min', 'max']), 'filter' => true,
        ];
    }
    if ($f['rating']) $chips[] = ['label' => $f['rating'] . ' estrelas ou mais', 'url' => $without('nota'), 'filter' => true];
    if ($f['promo'])  $chips[] = ['label' => 'Em promoção', 'url' => $without('promo'), 'filter' => true];

    $activeCount = count(array_filter($chips, fn ($c) => $c['filter']));
    $starRow = fn ($n) => str_repeat('<i class="bi bi-star-fill"></i>', $n) . str_repeat('<i class="bi bi-star"></i>', 5 - $n);
    $pageUrl = fn (int $n) => $products->url($n);
@endphp

@section('title', $f['q'] !== '' ? 'Pesquisa: ' . $f['q'] : ($activeCategory?->name ?? 'Produtos'))

@section('content')
    <main class="home container catalog-page">

        <nav class="breadcrumb" aria-label="Caminho">
            <a href="{{ route('home.index') }}">Início</a>
            <i class="bi bi-chevron-right"></i>
            @if ($activeCategory)
                <a href="{{ $base }}">Produtos</a>
                <i class="bi bi-chevron-right"></i>
                <span aria-current="page">{{ $activeCategory->name }}</span>
            @else
                <span aria-current="page">Produtos</span>
            @endif
        </nav>

        <form class="catalog" method="GET" action="{{ $base }}" data-filters-form>

            {{-- ===== Filtros ===== --}}
            <aside class="panel filters" data-filters aria-label="Filtros">
                <header class="filters__head">
                    <h2>Filtros</h2>
                    @if ($activeCount)
                        <a href="{{ $clearAll }}" class="link-btn">Limpar tudo</a>
                    @endif
                    <button type="button" class="filters__close" data-filters-close aria-label="Fechar filtros">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </header>

                <details class="fgroup" open>
                    <summary>Categorias <i class="bi bi-chevron-down"></i></summary>
                    <div class="fgroup__body">
                        <label class="fopt">
                            <input type="radio" name="categoria" value="" {{ $f['cat'] ? '' : 'checked' }}>
                            <span>Todas</span><small>{{ $total }}</small>
                        </label>
                        @foreach ($categories as $category)
                            <label class="fopt {{ empty($catCounts[$category->id]) ? 'fopt--empty' : '' }}">
                                <input type="radio" name="categoria" value="{{ $category->slug }}" {{ $f['cat'] === $category->slug ? 'checked' : '' }}>
                                <span>{{ $category->name }}</span><small>{{ $catCounts[$category->id] ?? 0 }}</small>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details class="fgroup" open>
                    <summary>Preço (Kz) <i class="bi bi-chevron-down"></i></summary>
                    <div class="fgroup__body">
                        <div class="price-range">
                            <input type="number" name="min" min="0" inputmode="numeric" placeholder="Mín."
                                   value="{{ $f['min'] }}" aria-label="Preço mínimo">
                            <span>–</span>
                            <input type="number" name="max" min="0" inputmode="numeric" placeholder="Máx."
                                   value="{{ $f['max'] }}" aria-label="Preço máximo">
                        </div>
                        <button type="submit" class="btn btn--outline btn--sm">Aplicar preço</button>
                    </div>
                </details>

                <details class="fgroup" open>
                    <summary>Ofertas e lojas <i class="bi bi-chevron-down"></i></summary>
                    <div class="fgroup__body">
                        <label class="fopt">
                            <input type="checkbox" name="promo" value="1" {{ $f['promo'] ? 'checked' : '' }}>
                            <span>Em promoção</span><small>{{ $promoCount }}</small>
                        </label>
                        @foreach ($tagLabels as $value => $label)
                            <label class="fopt">
                                <input type="checkbox" name="tipo[]" value="{{ $value }}" {{ in_array($value, $f['tags'], true) ? 'checked' : '' }}>
                                <span>{{ $label }}</span><small>{{ $tagCounts[$value] ?? 0 }}</small>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details class="fgroup" open>
                    <summary>Avaliação <i class="bi bi-chevron-down"></i></summary>
                    <div class="fgroup__body">
                        <label class="fopt">
                            <input type="radio" name="nota" value="" {{ $f['rating'] ? '' : 'checked' }}>
                            <span>Todas</span>
                        </label>
                        @foreach ([4, 3] as $n)
                            <label class="fopt">
                                <input type="radio" name="nota" value="{{ $n }}" {{ $f['rating'] === $n ? 'checked' : '' }}>
                                <span class="stars">{!! $starRow($n) !!}</span><span class="fopt__hint">ou mais</span>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details class="fgroup" open>
                    <summary>Província <i class="bi bi-chevron-down"></i></summary>
                    <div class="fgroup__body">
                        @forelse ($cities as $city)
                            <label class="fopt {{ empty($cityCounts[$city]) ? 'fopt--empty' : '' }}">
                                <input type="checkbox" name="provincia[]" value="{{ $city }}" {{ in_array($city, $f['cities'], true) ? 'checked' : '' }}>
                                <span>{{ $city }}</span><small>{{ $cityCounts[$city] ?? 0 }}</small>
                            </label>
                        @empty
                            <p class="fopt__hint">Sem lojas com produtos publicados.</p>
                        @endforelse
                    </div>
                </details>

                <noscript><button type="submit" class="btn btn--solid btn--sm">Aplicar filtros</button></noscript>

                <button type="submit" class="btn btn--solid filters__apply">
                    Ver {{ $total }} {{ $total === 1 ? 'resultado' : 'resultados' }}
                </button>
            </aside>

            <div class="catalog-overlay" data-filters-overlay></div>

            {{-- ===== Resultados ===== --}}
            <section class="catalog__main" aria-label="Resultados">

                <div class="panel catalog-search">
                    <label class="catalog-search__field">
                        <i class="bi bi-search"></i>
                        <input type="search" name="q" value="{{ $f['q'] }}" placeholder="Pesquisar produtos…"
                               aria-label="Pesquisar produtos" data-no-auto autocomplete="off">
                    </label>
                    <button type="submit" class="btn btn--solid">Pesquisar</button>
                </div>

                <header class="catalog__head">
                    <div>
                        <h1>{{ $heading }}</h1>
                        <p class="catalog__count">
                            @if ($total)
                                Mostrando {{ $products->firstItem() }}–{{ $products->lastItem() }} de {{ $total }} {{ $total === 1 ? 'produto' : 'produtos' }}
                            @else
                                Nenhum produto encontrado
                            @endif
                        </p>
                    </div>

                    <div class="catalog__tools">
                        <button type="button" class="btn btn--outline btn--sm filters-toggle" data-filters-open>
                            <i class="bi bi-sliders"></i> Filtros
                            @if ($activeCount)<span class="badge">{{ $activeCount }}</span>@endif
                        </button>

                        <label class="select">
                            <span>Ordenar por</span>
                            <select name="ordem" aria-label="Ordenar por">
                                @foreach ([
                                    'relevancia' => 'Relevância',
                                    'preco_asc'  => 'Menor preço',
                                    'preco_desc' => 'Maior preço',
                                    'vendidos'   => 'Mais vendidos',
                                    'avaliados'  => 'Melhor avaliados',
                                    'desconto'   => 'Maior desconto',
                                ] as $value => $label)
                                    <option value="{{ $value }}" {{ $sort === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </header>

                @if ($chips)
                    <div class="active-filters" aria-label="Filtros ativos">
                        @foreach ($chips as $chip)
                            <a href="{{ $chip['url'] }}" class="chip-filter" title="Remover filtro">
                                {{ $chip['label'] }} <i class="bi bi-x-lg"></i>
                            </a>
                        @endforeach
                        @if ($activeCount > 1)
                            <a href="{{ $clearAll }}" class="link-btn">Limpar tudo</a>
                        @endif
                    </div>
                @endif

                @if ($total)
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
                                <a href="{{ $products->nextPageUrl() }}" class="pagination__nav" aria-label="Próxima página"><i class="bi bi-chevron-right"></i></a>
                            @else
                                <span class="pagination__nav is-disabled"><i class="bi bi-chevron-right"></i></span>
                            @endif
                        </nav>
                    @endif
                @else
                    <div class="panel catalog-empty">
                        <span class="catalog-empty__icon"><i class="bi bi-search"></i></span>
                        <h2>Não encontrámos resultados</h2>
                        <p>Verifica a ortografia, usa palavras mais gerais ou remove alguns filtros.</p>
                        <a href="{{ $base }}" class="btn btn--solid">Ver todos os produtos <i class="bi bi-arrow-right"></i></a>
                    </div>
                @endif
            </section>
        </form>

        @include('components.products._benefits')
    </main>
@endsection

@push('scripts')
    <script>
    (function () {
        const $  = (s, r = document) => r.querySelector(s);
        const $$ = (s, r = document) => [...r.querySelectorAll(s)];

        const form    = $('[data-filters-form]');
        const panel   = $('[data-filters]');
        const overlay = $('[data-filters-overlay]');
        const mobile  = () => window.matchMedia('(max-width: 900px)').matches;

        function openFilters()  {
            panel.classList.add('is-open'); overlay.classList.add('is-open');
            document.body.classList.add('no-scroll');
        }
        function closeFilters() {
            panel.classList.remove('is-open'); overlay.classList.remove('is-open');
            document.body.classList.remove('no-scroll');
        }
        $$('[data-filters-open]').forEach(b => b.addEventListener('click', openFilters));
        $$('[data-filters-close]').forEach(b => b.addEventListener('click', closeFilters));
        overlay.addEventListener('click', closeFilters);
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeFilters(); });

        form.addEventListener('change', e => {
            if (mobile() || e.target.closest('[data-no-auto]')) return;
            form.requestSubmit();
        });

        form.addEventListener('submit', () => {
            [...form.elements].forEach(el => {
                if (!el.name) return;
                if ((el.type === 'radio' || el.type === 'checkbox') && !el.checked) return;
                if (el.value === '') el.disabled = true;
            });
            const sort = form.elements['ordem'];
            if (sort && sort.value === 'relevancia') sort.disabled = true;
        });

        window.addEventListener('pageshow', () => {
            [...form.elements].forEach(el => { el.disabled = false; });
        });
    })();
    </script>
@endpush
