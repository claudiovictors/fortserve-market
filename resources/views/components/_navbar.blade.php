{{-- Ícones: Bootstrap Icons (CDN) — coloca este link no <head> do layout --}}
{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> --}}

@php
    $categories = [
        ['label' => 'Loja Alimentar', 'icon' => 'bi-basket',  'color' => 'var(--color-green)',  'url' => url('/produtos?categoria=alimentar')],
        ['label' => 'Construção',     'icon' => 'bi-hammer',  'color' => 'var(--color-yellow)', 'url' => url('/produtos?categoria=construcao')],
        ['label' => 'Informática',    'icon' => 'bi-laptop',  'color' => 'var(--color-blue)',   'url' => url('/produtos?categoria=informatica')],
        ['label' => 'Marketplace',    'icon' => 'bi-shop',    'color' => 'var(--color-orange)', 'url' => url('/produtos')],
    ];

    $account = [
        ['label' => 'Lista de Desejos',    'icon' => 'bi-heart',    'url' => '#'],
        ['label' => 'Carrinho de Compras', 'icon' => 'bi-cart3',    'url' => url('/carrinho')],
        ['label' => 'Minha Conta',         'icon' => 'bi-person',   'url' => '#'],
    ];
@endphp

<header class="navbar">
    {{-- Linha superior --}}
    <div class="navbar__top container">
        <button class="navbar__burger navbar__burger--mobile" type="button"
                data-menu-open aria-label="Abrir menu" aria-controls="drawer">
            <i class="bi bi-list"></i>
        </button>

        <a href="/" class="navbar__logo" aria-label="Página inicial">
            {{-- Troca pelo teu logo --}}
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" height="48">
        </a>

        <form class="navbar__search" action="{{ url('/produtos') }}" method="GET" role="search">
            <input type="search" name="q" placeholder="O que procuras?" aria-label="Pesquisar">
            <button type="submit" aria-label="Pesquisar"><i class="bi bi-search"></i></button>
        </form>

        <nav class="navbar__actions" aria-label="Ações">
            <a href="#" class="navbar__action">
                <i class="bi bi-geo-alt"></i>
                <span>Meu local</span>
            </a>
            <a href="#" class="navbar__action">
                <i class="bi bi-person"></i>
                <span>Entrar</span>
                <i class="bi bi-chevron-down navbar__caret"></i>
            </a>
            <a href="#" class="navbar__action navbar__action--icon" aria-label="Lista de desejos">
                <i class="bi bi-heart"></i>
            </a>
            <a href="{{ url('/carrinho') }}" class="navbar__action navbar__action--icon" aria-label="Carrinho">
                <i class="bi bi-cart3"></i>
                <span class="navbar__badge">0</span>
            </a>
        </nav>
    </div>

    {{-- Linha de categorias (desktop) --}}
    <div class="navbar__bottom">
        <div class="container navbar__bottom-inner">
            <button class="navbar__burger" type="button"
                    data-menu-open aria-label="Abrir menu" aria-controls="drawer">
                <i class="bi bi-list"></i>
                <span>Todos os Produtos</span>
            </button>

            <ul class="navbar__links">
                @foreach ($categories as $item)
                    <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</header>

{{-- Overlay + menu lateral --}}
<div class="drawer-overlay" data-menu-close hidden></div>

<aside class="drawer" id="drawer" aria-label="Menu" aria-hidden="true">
    <button class="drawer__close" type="button" data-menu-close aria-label="Fechar menu">
        <i class="bi bi-x-lg"></i>
    </button>

    <h2 class="drawer__title">Todos os Produtos</h2>
    <ul class="drawer__list">
        @foreach ($categories as $item)
            <li>
                <a href="{{ $item['url'] }}">
                    <i class="bi {{ $item['icon'] }} drawer__icon" style="--icon-color: {{ $item['color'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                    <i class="bi bi-chevron-right drawer__chevron"></i>
                </a>
            </li>
        @endforeach
    </ul>

    <hr class="drawer__divider">

    <h2 class="drawer__title drawer__title--accent">Minha Conta</h2>
    <ul class="drawer__list">
        @foreach ($account as $item)
            <li>
                <a href="{{ $item['url'] }}">
                    <i class="bi {{ $item['icon'] }} drawer__icon"></i>
                    <span>{{ $item['label'] }}</span>
                    <i class="bi bi-chevron-right drawer__chevron"></i>
                </a>
            </li>
        @endforeach
    </ul>
</aside>

<script>
    (function () {
        const drawer  = document.getElementById('drawer');
        const overlay = document.querySelector('.drawer-overlay');

        function openMenu() {
            overlay.hidden = false;
            requestAnimationFrame(() => {
                overlay.classList.add('is-open');
                drawer.classList.add('is-open');
            });
            drawer.setAttribute('aria-hidden', 'false');
            document.body.classList.add('no-scroll');
            drawer.querySelector('.drawer__close').focus();
        }

        function closeMenu() {
            overlay.classList.remove('is-open');
            drawer.classList.remove('is-open');
            drawer.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('no-scroll');
            setTimeout(() => { overlay.hidden = true; }, 300);
        }

        document.querySelectorAll('[data-menu-open]').forEach(b => b.addEventListener('click', openMenu));
        document.querySelectorAll('[data-menu-close]').forEach(b => b.addEventListener('click', closeMenu));
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });
    })();
</script>