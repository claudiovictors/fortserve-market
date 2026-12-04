@php
    /* ===== Helpers ===== */
    $fmt = fn ($v) => number_format($v, 0, ',', '.') . ' Kz';

    $stars = function ($rating, $class = '') {
        $html = '<span class="stars ' . $class . '" role="img" aria-label="' . number_format($rating, 1, ',', '') . ' de 5 estrelas">';
        for ($i = 1; $i <= 5; $i++) {
            if ($rating >= $i)            $html .= '<i class="bi bi-star-fill"></i>';
            elseif ($rating >= $i - 0.5)  $html .= '<i class="bi bi-star-half"></i>';
            else                          $html .= '<i class="bi bi-star"></i>';
        }
        return new \Illuminate\Support\HtmlString($html . '</span>');
    };

    /*
     * DADOS DE EXEMPLO — troca pelo produto vindo do controller/base de dados.
     */
    $product = [
        'sku'   => 'SM-128-0042',
        'tag'   => 'Oficial',
        'title' => 'Smartphone 128GB Dual SIM 6,7" AMOLED 120Hz com Câmara Tripla',
        'price' => 185000,
        'old'   => 249000,
        'sold'  => '1 mil+ vendidos',
        'stock' => 12,
        'images' => [
            'assets/products/img-1.webp',
            'assets/products/img-2.webp',
            'assets/products/img-3.webp',
            'assets/products/img-4.jpeg',
        ],
        'options' => [
            'Cor'           => ['Preto', 'Azul', 'Prata'],
            'Armazenamento' => ['64GB', '128GB', '256GB'],
        ],
        'perks' => [
            ['icon' => 'bi-truck',        'text' => 'Entrega ao domicílio'],
            ['icon' => 'bi-shield-check', 'text' => 'Garantia de 12 meses'],
            ['icon' => 'bi-receipt',      'text' => 'Fatura legal incluída'],
            ['icon' => 'bi-arrow-repeat', 'text' => 'Devolução em 7 dias'],
        ],
        'seller' => ['name' => 'TecnoLuanda Store', 'city' => 'Luanda', 'official' => true],
        'description' => [
            'Um smartphone completo para o dia a dia: ecrã AMOLED de 6,7 polegadas com taxa de atualização de 120Hz, fluidez em jogos, vídeos e redes sociais, e cores vivas mesmo sob a luz do sol.',
            'O sistema de câmara tripla com sensor principal de 50MP capta fotografias nítidas de dia e de noite. A bateria de 5000mAh aguenta um dia inteiro de utilização intensa e carrega rapidamente.',
            'Com suporte para dois cartões SIM, 4G, Wi-Fi 6 e NFC, mantém-te sempre ligado. Acompanha carregador, cabo USB-C, película aplicada e capa protetora.',
        ],
        'highlights' => [
            'Ecrã AMOLED 6,7" com 120Hz',
            'Câmara principal de 50MP',
            'Bateria de 5000mAh com carregamento rápido',
            'Dual SIM e memória expansível',
        ],
        'specs' => [
            'Ecrã'               => '6,7" AMOLED, 120Hz',
            'Processador'        => 'Octa-core 2,4GHz',
            'Memória RAM'        => '8GB',
            'Armazenamento'      => '128GB (expansível até 1TB)',
            'Câmara traseira'    => '50MP + 8MP + 2MP',
            'Câmara frontal'     => '16MP',
            'Bateria'            => '5000mAh, carregamento 33W',
            'SIM'                => 'Dual SIM (nano)',
            'Sistema operativo'  => 'Android 14',
            'Conectividade'      => '4G, Wi-Fi 6, Bluetooth 5.3, NFC',
            'Peso'               => '195g',
            'Garantia'           => '12 meses',
        ],
        'distribution' => [5 => 88, 4 => 26, 3 => 8, 2 => 3, 1 => 3],
        'reviews' => [
            ['author' => 'Marta S.',    'rating' => 5, 'date' => '2026-11-18', 'helpful' => 24, 'verified' => true,
             'title' => 'Superou as expectativas',
             'text'  => 'O ecrã é lindíssimo e a bateria dura o dia todo. Chegou bem embalado e com fatura. Recomendo a toda a gente.',
             'reply' => 'Obrigado pela confiança, Marta! Bom uso.'],
            ['author' => 'Carlos N.',   'rating' => 4, 'date' => '2026-11-10', 'helpful' => 11, 'verified' => true,
             'title' => 'Muito bom pelo preço',
             'text'  => 'Desempenho ótimo para o dia a dia e jogos leves. A câmara à noite podia ser um pouco melhor, mas nada grave.',
             'reply' => null],
            ['author' => 'Ana P.',      'rating' => 5, 'date' => '2026-10-29', 'helpful' => 8,  'verified' => true,
             'title' => 'Entrega rápida',
             'text'  => 'Pedi na segunda e recebi na quarta. O telemóvel veio com película e capa, o que ajudou bastante.',
             'reply' => null],
            ['author' => 'Joaquim F.',  'rating' => 3, 'date' => '2026-10-15', 'helpful' => 5,  'verified' => false,
             'title' => 'Bom, mas aquece um pouco',
             'text'  => 'Funciona bem, mas aquece quando jogo durante muito tempo. Para uso normal está ótimo.',
             'reply' => 'Olá Joaquim, recomendamos atualizar o sistema; as últimas versões melhoram a temperatura.'],
            ['author' => 'Beatriz L.',  'rating' => 5, 'date' => '2026-10-02', 'helpful' => 3,  'verified' => true,
             'title' => 'Presente perfeito',
             'text'  => 'Comprei para a minha mãe e ela adorou. O ecrã grande ajuda muito na leitura.',
             'reply' => null],
            ['author' => 'Domingos M.', 'rating' => 2, 'date' => '2026-09-21', 'helpful' => 2,  'verified' => true,
             'title' => 'Esperava mais da bateria',
             'text'  => 'No meu uso a bateria não chega ao fim do dia. O resto é bom, mas esperava mais.',
             'reply' => null],
        ],
        'questions' => [
            ['q' => 'Tem fatura com NIF?',                'a' => 'Sim, emitimos fatura com o NIF que indicares na compra.', 'date' => '14 Nov 2026'],
            ['q' => 'Aceita cartão de memória?',          'a' => 'Sim, até 1TB através da gaveta do segundo SIM.',           'date' => '02 Nov 2026'],
            ['q' => 'Faz entrega fora de Luanda?',        'a' => 'Sim, consulta o prazo no carrinho, conforme a província.', 'date' => '27 Out 2026'],
        ],
    ];

    /* ===== Cálculos ===== */
    $total = array_sum($product['distribution']);
    $weighted = 0;
    foreach ($product['distribution'] as $s => $c) { $weighted += $s * $c; }
    $average  = $total ? $weighted / $total : 0;
    $discount = (!empty($product['old']) && $product['old'] > $product['price'])
        ? round((1 - $product['price'] / $product['old']) * 100) : null;

    /* ===== Produtos relacionados (exemplo) ===== */
    $imgs = $product['images'];
    $relatedData = [
        ['Capa Protetora Anti-choque',              4500,  6000, '800 vendidos',     'Luanda',   null],
        ['Carregador Rápido 33W USB-C',             7900, 11000, '1 mil+ vendidos',  'Luanda',   'Indicado'],
        ['Auscultadores Bluetooth com ANC',        42000, 68000, '450 vendidos',     'Luanda',   null],
        ['Powerbank 20000mAh',                     13500, 19900, '980 vendidos',     'Luanda',   null],
        ['Película de Vidro Temperado (2 un.)',     2500,  3500, '2 mil+ vendidos',  'Benguela', null],
        ['Smartwatch com Monitor Cardíaco',        38000, 52000, '260 vendidos',     'Luanda',   'Oficial'],
    ];
    $related = [];
    foreach ($relatedData as $i => $r) {
        $related[] = ['title' => $r[0], 'price' => $r[1], 'old' => $r[2], 'sold' => $r[3],
                      'city' => $r[4], 'tag' => $r[5], 'image' => $imgs[$i % count($imgs)], 'url' => url('/produto/demo')];
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product['title'] }} — {{ config('app.name') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Troca "style.css" pelo nome do teu ficheiro base (o que tem :root e o reset) --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buttons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sections.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cards.css') }}">
    <link rel="stylesheet" href="{{ asset('css/benefits.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/reviews.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>
<body>
    @include('components._navbar')

    <main class="home container product-page">

        <nav class="breadcrumb" aria-label="Caminho">
            <a href="/">Início</a>
            <i class="bi bi-chevron-right"></i>
            <a href="#">Smartphones e Tablets</a>
            <i class="bi bi-chevron-right"></i>
            <a href="#">Smartphones</a>
            <i class="bi bi-chevron-right"></i>
            <span aria-current="page">{{ $product['title'] }}</span>
        </nav>

        <section class="panel product-top">
            @include('components.products._product-gallery')
            @include('components.products._product-buybox')
        </section>

        <nav class="page-nav" aria-label="Secções do produto">
            <a href="#descricao">Descrição</a>
            <a href="#especificacoes">Especificações</a>
            <a href="#avaliacoes">Avaliações ({{ $total }})</a>
            <a href="#perguntas">Perguntas</a>
        </nav>

        @include('components.products._product-details')
        @include('components.products._product-reviews')
        @include('components.products._product-questions')

        @include('components.products._product-section', [
            'title' => 'Também pode gostar', 'icon' => 'bi-stars',
            'color' => 'var(--color-blue)', 'link' => '#',
            'products' => $related,
        ])

        @include('components.products._benefits')
    </main>

    {{-- Barra de compra fixa (telemóvel) --}}
    <div class="buybar">
        <div class="buybar__price">
            <strong>{{ $fmt($product['price']) }}</strong>
            @if ($discount)<s>{{ $fmt($product['old']) }}</s>@endif
        </div>
        <button type="button" class="btn btn--solid" data-add-cart>Comprar</button>
    </div>

    <div class="toast" role="status" aria-live="polite"></div>

    @include('components._footer')

    <script>
    (function () {
        const $  = (s, r = document) => r.querySelector(s);
        const $$ = (s, r = document) => [...r.querySelectorAll(s)];

        /* ---------- Aviso (toast) ---------- */
        const toast = $('.toast'); let toastTimer;
        function say(msg) {
            toast.textContent = msg;
            toast.classList.add('is-show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2400);
        }

        /* ---------- Galeria ---------- */
        const mainImg = $('#galleryImage'), mainWrap = $('[data-gallery-main]');
        $$('[data-gallery-thumb]').forEach(btn => btn.addEventListener('click', () => {
            mainImg.src = btn.dataset.galleryThumb;
            $$('[data-gallery-thumb]').forEach(b => b.classList.toggle('is-active', b === btn));
        }));
        mainWrap.addEventListener('mousemove', e => {
            const r = mainWrap.getBoundingClientRect();
            mainImg.style.transformOrigin =
                `${(e.clientX - r.left) / r.width * 100}% ${(e.clientY - r.top) / r.height * 100}%`;
        });

        /* ---------- Opções (cor, armazenamento) ---------- */
        $$('[data-option]').forEach(group => group.addEventListener('click', e => {
            const chip = e.target.closest('.chip');
            if (!chip) return;
            $$('.chip', group).forEach(c => {
                c.classList.toggle('is-active', c === chip);
                c.setAttribute('aria-checked', c === chip);
            });
            $('[data-option-value]', group).textContent = chip.dataset.value;
        }));

        /* ---------- Quantidade ---------- */
        const qty = $('#qty'), max = +qty.max || 99;
        const clamp = v => Math.min(max, Math.max(1, +v || 1));
        $$('[data-qty]').forEach(b => b.addEventListener('click', () => { qty.value = clamp(+qty.value + +b.dataset.qty); }));
        qty.addEventListener('change', () => { qty.value = clamp(qty.value); });

        /* ---------- Carrinho (visual; liga ao backend depois) ---------- */
        $$('[data-add-cart]').forEach(b => b.addEventListener('click', () => {
            const badge = $('.navbar__badge');
            if (badge) badge.textContent = (+badge.textContent || 0) + clamp(qty.value);
            say('Adicionado ao carrinho');
        }));

        /* ---------- Lista de desejos ---------- */
        $$('[data-wish]').forEach(btn => btn.addEventListener('click', () => {
            const on = btn.classList.toggle('is-active');
            btn.setAttribute('aria-pressed', on);
            const i = $('i', btn);
            i.classList.toggle('bi-heart', !on);
            i.classList.toggle('bi-heart-fill', on);
            say(on ? 'Guardado na lista de desejos' : 'Removido da lista de desejos');
        }));

        /* ---------- Avaliações: filtro + ordenação ---------- */
        const list = $('[data-review-list]');
        const countEl = $('[data-review-count]');
        const emptyEl = $('[data-review-empty]');
        const clearBtn = $('.dist__clear');
        const sortEl = $('[data-review-sort]');
        let filter = 'all';

        function render() {
            const sort = sortEl.value;
            const items = $$('.review', list).sort((a, b) => {
                if (sort === 'helpful') return b.dataset.helpful - a.dataset.helpful;
                if (sort === 'high')    return b.dataset.rating - a.dataset.rating;
                if (sort === 'low')     return a.dataset.rating - b.dataset.rating;
                return new Date(b.dataset.date) - new Date(a.dataset.date);
            });
            let shown = 0;
            items.forEach(li => {
                list.appendChild(li);
                const ok = filter === 'all' || li.dataset.rating === filter;
                li.hidden = !ok;
                if (ok) shown++;
            });
            countEl.textContent = shown + (shown === 1 ? ' avaliação' : ' avaliações');
            emptyEl.hidden = shown > 0;
            clearBtn.hidden = filter === 'all';
            $$('.dist__row').forEach(r => {
                const on = r.dataset.filter === filter;
                r.classList.toggle('is-active', on);
                r.setAttribute('aria-pressed', on);
            });
        }

        $$('[data-filter]').forEach(b => b.addEventListener('click', () => {
            filter = (b.dataset.filter === filter || b.dataset.filter === 'all') ? 'all' : b.dataset.filter;
            render();
        }));
        sortEl.addEventListener('change', render);

        // Útil
        list.addEventListener('click', e => {
            const btn = e.target.closest('.helpful');
            if (!btn) return;
            const on = btn.getAttribute('aria-pressed') !== 'true';
            const li = btn.closest('.review'), num = $('span', btn);
            const n = (+num.textContent) + (on ? 1 : -1);
            num.textContent = n;
            li.dataset.helpful = n;
            btn.setAttribute('aria-pressed', on);
            btn.classList.toggle('is-active', on);
        });

        // Escrever avaliação
        $('[data-open-review]').addEventListener('click', () => setTimeout(() => $('#escrever textarea').focus(), 400));

        function starsEl(n) {
            const s = document.createElement('span');
            s.className = 'stars';
            for (let i = 1; i <= 5; i++) {
                const ic = document.createElement('i');
                ic.className = 'bi ' + (i <= n ? 'bi-star-fill' : 'bi-star');
                s.appendChild(ic);
            }
            return s;
        }

        const form = $('[data-review-form]'), msg = $('[data-form-msg]');
        form.addEventListener('submit', e => {
            if (form.getAttribute('action') !== '#') return;   // action real: envia normalmente
            e.preventDefault();

            const rating  = form.rating.value;
            const title   = form.title.value.trim();
            const comment = form.comment.value.trim();

            if (!rating)            { msg.textContent = 'Escolhe uma nota de 1 a 5 estrelas.'; return; }
            if (comment.length < 10){ msg.textContent = 'Escreve um comentário com pelo menos 10 caracteres.'; return; }
            msg.textContent = '';

            const li = document.createElement('li');
            li.className = 'review';
            li.dataset.rating = rating;
            li.dataset.date = new Date().toISOString().slice(0, 10);
            li.dataset.helpful = 0;

            const av = document.createElement('span'); av.className = 'review__avatar'; av.textContent = 'T';
            const body = document.createElement('div'); body.className = 'review__body';
            const head = document.createElement('header'); head.className = 'review__head';
            const who = document.createElement('strong'); who.textContent = 'Tu';
            const time = document.createElement('time'); time.textContent = 'agora mesmo';
            head.append(who, time);
            const h3 = document.createElement('h3'); h3.className = 'review__title'; h3.textContent = title || 'Sem título';
            const p = document.createElement('p'); p.className = 'review__text'; p.textContent = comment;
            const help = document.createElement('button');
            help.type = 'button'; help.className = 'helpful'; help.setAttribute('aria-pressed', 'false');
            help.innerHTML = '<i class="bi bi-hand-thumbs-up"></i> Útil (<span>0</span>)';
            body.append(head, starsEl(+rating), h3, p, help);
            li.append(av, body);
            list.prepend(li);

            form.reset();
            filter = 'all'; sortEl.value = 'recent'; render();
            say('Avaliação publicada. Obrigado!');
        });

        /* ---------- Perguntas ---------- */
        const ask = $('[data-ask-form]'), qaList = $('[data-qa-list]');
        ask.addEventListener('submit', e => {
            if (ask.getAttribute('action') !== '#') return;
            e.preventDefault();
            const text = ask.question.value.trim();
            if (text.length < 5) { say('Escreve a tua pergunta.'); return; }

            const li = document.createElement('li'); li.className = 'qa-item';
            const q = document.createElement('p'); q.className = 'qa-item__q';
            q.innerHTML = '<i class="bi bi-chat-left-text"></i>';
            q.append(document.createTextNode(text));
            const a = document.createElement('p'); a.className = 'qa-item__a qa-item__a--pending';
            a.innerHTML = '<i class="bi bi-hourglass-split"></i>';
            a.append(document.createTextNode('A aguardar resposta do vendedor'));
            li.append(q, a);
            qaList.prepend(li);
            ask.reset();
            say('Pergunta enviada');
        });

        render();
    })();
    </script>
</body>
</html>