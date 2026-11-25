@extends('layouts.main')

@php
    $fmt  = fn ($v) => number_format($v, 0, ',', '.') . ' Kz';
    $norm = fn ($s) => mb_strtolower(\Illuminate\Support\Str::ascii((string) $s));

    /*
     * ===== DADOS DE EXEMPLO =====
     * Em produção, isto passa para o controller (Eloquent). A página já funciona por
     * query string (?q=&categoria=&provincia[]=&tipo[]=&min=&max=&nota=&promo=&ordem=&pagina=),
     * por isso basta o controller aplicar os mesmos filtros e enviar $results/$total/$pages.
     */
    $categories = [
        'informatica' => 'Informática',
        'smartphones' => 'Smartphones e Tablets',
        'alimentar'   => 'Loja Alimentar',
        'construcao'  => 'Construção',
        'casa'        => 'Casa e Energia',
    ];

    // título, categoria, preço, preço antigo, vendidos, província, etiqueta, nota
    $rows = [
        ['Portátil Core i5 8GB/512GB SSD',       'informatica', 520000, 640000,  320, 'Luanda',   'Oficial',  4.6],
        ['Monitor 24" Full HD IPS',              'informatica',  98000, 125000,  170, 'Luanda',   'Oficial',  4.5],
        ['Impressora Multifunções Wi-Fi',        'informatica',  89000, 110000,   85, 'Luanda',   'Oficial',  4.3],
        ['Teclado e Rato Sem Fios',              'informatica',   9500,  14000, 1200, 'Luanda',   null,       4.4],
        ['Disco SSD 1TB',                        'informatica',  62000,  78000,  240, 'Luanda',   'Indicado', 4.7],
        ['Tablet 10" 64GB',                      'informatica', 105000, 139000,  120, 'Luanda',   null,       4.2],
        ['Router Wi-Fi 6 Dual Band',             'informatica',  31000,  42000,  640, 'Luanda',   'Oficial',  4.5],
        ['Câmara de Segurança Wi-Fi 2K',         'informatica',  21500,  29000,  310, 'Luanda',   null,       4.1],

        ['Smartphone 128GB Dual SIM',            'smartphones', 185000, 249000, 1500, 'Luanda',   'Oficial',  4.5],
        ['Smartphone 256GB 5G',                  'smartphones', 320000, 399000,  210, 'Luanda',   'Oficial',  4.7],
        ['Auscultadores Bluetooth com ANC',      'smartphones',  42000,  68000,  450, 'Luanda',   null,       4.4],
        ['Powerbank 20000mAh',                   'smartphones',  13500,  19900,  980, 'Luanda',   null,       4.3],
        ['Smartwatch com Monitor Cardíaco',      'smartphones',  38000,  52000,  260, 'Luanda',   'Oficial',  4.0],
        ['Carregador Rápido 33W USB-C',          'smartphones',   7900,  11000, 1800, 'Luanda',   'Indicado', 4.2],

        ['Arroz Agulha 25kg',                    'alimentar',    38500,  45000, 3200, 'Benguela', null,       4.6],
        ['Óleo Alimentar 5L',                    'alimentar',    12500,  14000, 5400, 'Luanda',   null,       4.4],
        ['Açúcar 10kg',                          'alimentar',    14800,  null,  2100, 'Benguela', null,       4.3],
        ['Leite UHT Meio-Gordo (pack 12)',       'alimentar',    15900,  17500, 1300, 'Luanda',   null,       4.5],
        ['Massa Esparguete 500g (20 un.)',       'alimentar',    11200,  13000,  720, 'Luanda',   null,       4.2],
        ['Feijão Maquia 5kg',                    'alimentar',    16400,  null,  1100, 'Huambo',   null,       4.6],
        ['Farinha de Trigo 25kg',                'alimentar',    21000,  24500,  530, 'Benguela', 'Indicado', 4.4],

        ['Cimento Cola 25kg',                    'construcao',    9800,  12500,  870, 'Huambo',   'Indicado', 4.5],
        ['Varão de Ferro 12mm (12m)',            'construcao',    7900,   9200, 1400, 'Luanda',   null,       4.4],
        ['Berbequim sem fio 20V + 2 baterias',   'construcao',   54000,  72000,  210, 'Luanda',   'Oficial',  4.6],
        ['Chapa Zincada 3m (10 un.)',            'construcao',   48000,  null,   300, 'Huambo',   null,       4.1],
        ['Cimento Portland 42,5 (saco 50kg)',    'construcao',    6400,   7200, 4300, 'Luanda',   'Indicado', 4.7],
        ['Cabo Eléctrico 2,5mm (100m)',          'construcao',   39000,  46000,  150, 'Benguela', null,       4.3],
        ['Kit de Ferramentas 108 peças',         'construcao',   28900,  39000, 1100, 'Luanda',   'Indicado', 4.5],
        ['Tinta Plástica Branca 20L',            'construcao',   36500,  44000,  410, 'Huíla',    null,       4.4],

        ['Ar Condicionado 12000 BTU',            'casa',        340000, 410000,   60, 'Luanda',   'Oficial',  4.6],
        ['Frigorífico Combinado 300L',           'casa',        380000, null,     40, 'Luanda',   'Oficial',  4.5],
        ['Gerador a Gasolina 3kVA',              'casa',        280000, 335000,   35, 'Benguela', null,       4.2],
        ['Painel Solar 550W',                    'casa',        115000, 140000,   70, 'Luanda',   'Indicado', 4.7],
        ['Fogão 4 Bocas com Forno',              'casa',        145000, 175000,   55, 'Huambo',   null,       4.1],
        ['Ventoinha de Pé 18"',                  'casa',         18500,  24000,  410, 'Luanda',   null,       4.0],
        ['Máquina de Lavar 8kg',                 'casa',        295000, 349000,   30, 'Luanda',   'Oficial',  4.4],
        ['Bateria de Lítio 12V 100Ah',           'casa',        160000, null,     25, 'Luanda',   null,       4.3],
        ['Inversor 2000W Onda Pura',             'casa',         95000, 118000,   48, 'Luanda',   null,       4.2],
        ['Televisor LED 43" Smart Full HD',      'casa',        230000, 310000,   95, 'Luanda',   'Oficial',  4.5],
    ];

    $imgs = ['assets/products/img-1.webp', 'assets/products/img-2.webp', 'assets/products/img-3.webp', 'assets/products/img-4.jpeg'];
    $all  = [];
    foreach ($rows as $i => $r) {
        [$title, $cat, $price, $old, $soldN, $city, $tag, $rating] = $r;
        $all[] = [
            'title' => $title, 'category' => $cat, 'price' => $price, 'old' => $old,
            'soldn' => $soldN,
            'sold'  => $soldN >= 1000 ? floor($soldN / 1000) . ' mil+ vendidos' : $soldN . ' vendidos',
            'city'  => $city, 'tag' => $tag, 'rating' => $rating,
            'image' => $imgs[$i % count($imgs)], 'url' => url('/produto/demo'),
        ];
    }

    /* ===== Filtros vindos da URL ===== */
    $f = [
        'q'      => trim((string) request('q')),
        'cat'    => array_key_exists((string) request('categoria'), $categories) ? (string) request('categoria') : null,
        'cities' => array_values(array_filter(array_map('strval', array_filter((array) request('provincia', []), 'is_scalar')))),
        'tags'   => array_values(array_intersect(['oficial', 'indicado'], array_map('strval', array_filter((array) request('tipo', []), 'is_scalar')))),
        'min'    => is_numeric(request('min')) ? (int) request('min') : null,
        'max'    => is_numeric(request('max')) ? (int) request('max') : null,
        'rating' => in_array((string) request('nota'), ['3', '4'], true) ? (int) request('nota') : 0,
        'promo'  => request()->boolean('promo'),
    ];
    $sort = in_array(request('ordem'), ['preco_asc', 'preco_desc', 'vendidos', 'avaliados', 'desconto'], true)
        ? request('ordem') : 'relevancia';

    // Aplica os filtros (e ignora os grupos em $skip, para calcular contagens por grupo)
    $apply = function (array $skip = []) use ($all, $f, $norm, $categories) {
        return array_values(array_filter($all, function ($p) use ($f, $skip, $norm, $categories) {
            if (!in_array('q', $skip) && $f['q'] !== '') {
                $hay = $norm($p['title'] . ' ' . $categories[$p['category']]);
                foreach (preg_split('/\s+/', $norm($f['q'])) as $word) {
                    if ($word !== '' && !str_contains($hay, $word)) return false;
                }
            }
            if (!in_array('cat', $skip)    && $f['cat'] && $p['category'] !== $f['cat']) return false;
            if (!in_array('cities', $skip) && $f['cities'] && !in_array($p['city'], $f['cities'], true)) return false;
            if (!in_array('tags', $skip)   && $f['tags'] && !in_array($norm($p['tag']), $f['tags'], true)) return false;
            if (!in_array('price', $skip)  && $f['min'] !== null && $p['price'] < $f['min']) return false;
            if (!in_array('price', $skip)  && $f['max'] !== null && $p['price'] > $f['max']) return false;
            if (!in_array('rating', $skip) && $f['rating'] && $p['rating'] < $f['rating']) return false;
            if (!in_array('promo', $skip)  && $f['promo'] && empty($p['old'])) return false;
            return true;
        }));
    };

    /* ===== Resultados, ordenação, paginação ===== */
    $results = $apply();
    $disc = fn ($p) => !empty($p['old']) ? 1 - $p['price'] / $p['old'] : 0;
    if ($sort === 'preco_asc')  usort($results, fn ($a, $b) => $a['price'] <=> $b['price']);
    if ($sort === 'preco_desc') usort($results, fn ($a, $b) => $b['price'] <=> $a['price']);
    if ($sort === 'vendidos')   usort($results, fn ($a, $b) => $b['soldn'] <=> $a['soldn']);
    if ($sort === 'avaliados')  usort($results, fn ($a, $b) => [$b['rating'], $b['soldn']] <=> [$a['rating'], $a['soldn']]);
    if ($sort === 'desconto')   usort($results, fn ($a, $b) => $disc($b) <=> $disc($a));

    $perPage = 12;
    $total   = count($results);
    $pages   = max(1, (int) ceil($total / $perPage));
    $page    = min($pages, max(1, (int) request('pagina', 1)));
    $offset  = ($page - 1) * $perPage;
    $shown   = array_slice($results, $offset, $perPage);
    $from    = $total ? $offset + 1 : 0;
    $to      = min($offset + $perPage, $total);

    $pagesList = [];
    for ($i = 1; $i <= $pages; $i++) {
        if ($i === 1 || $i === $pages || abs($i - $page) <= 1) $pagesList[] = $i;
        elseif (end($pagesList) !== '…') $pagesList[] = '…';
    }

    /* ===== Contagens por grupo ===== */
    $catCounts  = array_count_values(array_column($apply(['cat']), 'category'));
    $cityCounts = array_count_values(array_column($apply(['cities']), 'city'));
    $tagBase    = $apply(['tags']);
    $tagCounts  = [
        'oficial'  => count(array_filter($tagBase, fn ($p) => $p['tag'] === 'Oficial')),
        'indicado' => count(array_filter($tagBase, fn ($p) => $p['tag'] === 'Indicado')),
    ];
    $promoCount = count(array_filter($apply(['promo']), fn ($p) => !empty($p['old'])));
    $cityList   = ['Luanda', 'Benguela', 'Huambo', 'Huíla'];
    $tagLabels  = ['oficial' => 'Loja oficial', 'indicado' => 'Indicado'];

    /* ===== URLs (mantêm a query string) ===== */
    $base     = url('/produtos');
    $buildUrl = fn (array $query) => $base . ($query ? '?' . http_build_query($query) : '');
    $without  = function ($keys, $value = null) use ($buildUrl) {
        $query = request()->query();
        unset($query['pagina']);
        foreach ((array) $keys as $key) {
            if ($value !== null && isset($query[$key]) && is_array($query[$key])) {
                $query[$key] = array_values(array_filter($query[$key], fn ($v) => (string) $v !== (string) $value));
                if (!$query[$key]) unset($query[$key]);
            } else {
                unset($query[$key]);
            }
        }
        return $buildUrl($query);
    };
    $pageUrl  = function (int $n) use ($buildUrl) {
        $query = request()->query();
        if ($n > 1) $query['pagina'] = $n; else unset($query['pagina']);
        return $buildUrl($query);
    };
    $clearAll = $buildUrl($f['q'] !== '' ? ['q' => $f['q']] : []);

    /* ===== Filtros ativos (chips) ===== */
    $chips = [];
    if ($f['q'] !== '') $chips[] = ['label' => 'Pesquisa: ' . $f['q'], 'url' => $without('q'), 'filter' => false];
    if ($f['cat'])      $chips[] = ['label' => $categories[$f['cat']], 'url' => $without('categoria'), 'filter' => true];
    foreach ($f['cities'] as $c) $chips[] = ['label' => $c, 'url' => $without('provincia', $c), 'filter' => true];
    foreach ($f['tags'] as $t)   $chips[] = ['label' => $tagLabels[$t], 'url' => $without('tipo', $t), 'filter' => true];
    if ($f['min'] !== null || $f['max'] !== null) {
        $chips[] = [
            'label'  => ($f['min'] !== null ? number_format($f['min'], 0, ',', '.') : '0') . ' – '
                      . ($f['max'] !== null ? number_format($f['max'], 0, ',', '.') : 'sem limite') . ' Kz',
            'url'    => $without(['min', 'max']), 'filter' => true,
        ];
    }
    if ($f['rating']) $chips[] = ['label' => $f['rating'] . ' estrelas ou mais', 'url' => $without('nota'), 'filter' => true];
    if ($f['promo'])  $chips[] = ['label' => 'Em promoção', 'url' => $without('promo'), 'filter' => true];
    $activeCount = count(array_filter($chips, fn ($c) => $c['filter']));

    $heading = $f['q'] !== ''
        ? 'Resultados para “' . $f['q'] . '”'
        : ($f['cat'] ? $categories[$f['cat']] : 'Todos os produtos');

    $starRow = fn ($n) => str_repeat('<i class="bi bi-star-fill"></i>', $n) . str_repeat('<i class="bi bi-star"></i>', 5 - $n);
@endphp

@section('title', $f['q'] !== '' ? 'Pesquisa: ' . $f['q'] : ($f['cat'] ? $categories[$f['cat']] : 'Produtos'))

@section('content')
    <main class="home container catalog-page">

        <nav class="breadcrumb" aria-label="Caminho">
            <a href="{{ route('home.index') }}">Início</a>
            <i class="bi bi-chevron-right"></i>
            @if ($f['cat'])
                <a href="{{ $base }}">Produtos</a>
                <i class="bi bi-chevron-right"></i>
                <span aria-current="page">{{ $categories[$f['cat']] }}</span>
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
                            <span>Todas</span><small>{{ count($apply(['cat'])) }}</small>
                        </label>
                        @foreach ($categories as $slug => $label)
                            <label class="fopt {{ empty($catCounts[$slug]) ? 'fopt--empty' : '' }}">
                                <input type="radio" name="categoria" value="{{ $slug }}" {{ $f['cat'] === $slug ? 'checked' : '' }}>
                                <span>{{ $label }}</span><small>{{ $catCounts[$slug] ?? 0 }}</small>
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
                                <span>{{ $label }}</span><small>{{ $tagCounts[$value] }}</small>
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
                        @foreach ($cityList as $city)
                            <label class="fopt {{ empty($cityCounts[$city]) ? 'fopt--empty' : '' }}">
                                <input type="checkbox" name="provincia[]" value="{{ $city }}" {{ in_array($city, $f['cities'], true) ? 'checked' : '' }}>
                                <span>{{ $city }}</span><small>{{ $cityCounts[$city] ?? 0 }}</small>
                            </label>
                        @endforeach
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
                                Mostrando {{ $from }}–{{ $to }} de {{ $total }} {{ $total === 1 ? 'produto' : 'produtos' }}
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
                            @foreach ($shown as $product)
                                @include('components.products._product-card', ['product' => $product])
                            @endforeach
                        </div>
                    </div>

                    @if ($pages > 1)
                        <nav class="pagination" aria-label="Paginação">
                            @if ($page > 1)
                                <a href="{{ $pageUrl($page - 1) }}" class="pagination__nav" aria-label="Página anterior"><i class="bi bi-chevron-left"></i></a>
                            @else
                                <span class="pagination__nav is-disabled"><i class="bi bi-chevron-left"></i></span>
                            @endif

                            @foreach ($pagesList as $n)
                                @if ($n === '…')
                                    <span class="pagination__gap">…</span>
                                @elseif ($n === $page)
                                    <span class="pagination__page is-current" aria-current="page">{{ $n }}</span>
                                @else
                                    <a href="{{ $pageUrl($n) }}" class="pagination__page">{{ $n }}</a>
                                @endif
                            @endforeach

                            @if ($page < $pages)
                                <a href="{{ $pageUrl($page + 1) }}" class="pagination__nav" aria-label="Próxima página"><i class="bi bi-chevron-right"></i></a>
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

        /* ---------- Gaveta de filtros (telemóvel) ---------- */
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

        /* ---------- Aplicar ao mudar (só no desktop) ---------- */
        form.addEventListener('change', e => {
            if (mobile() || e.target.closest('[data-no-auto]')) return;
            form.requestSubmit();
        });

        /* ---------- URL limpa: não envia campos vazios nem a ordem por omissão ---------- */
        form.addEventListener('submit', () => {
            [...form.elements].forEach(el => {
                if (!el.name) return;
                if ((el.type === 'radio' || el.type === 'checkbox') && !el.checked) return;
                if (el.value === '') el.disabled = true;
            });
            const sort = form.elements['ordem'];
            if (sort && sort.value === 'relevancia') sort.disabled = true;
        });

        // Ao voltar com o botão "atrás", reativa os campos
        window.addEventListener('pageshow', () => {
            [...form.elements].forEach(el => { el.disabled = false; });
        });
    })();
    </script>
@endpush