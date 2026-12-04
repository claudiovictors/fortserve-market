@php
    use App\Models\Category;
    use App\Services\CartService;

    $navCategories = Category::active()->orderBy('sort_order')->take(6)->get();

    $navLinks = $navCategories->map(fn (Category $category) => [
        'label' => $category->name,
        'icon' => $category->icon ?: 'bi-grid',
        'color' => 'var(--color-blue)',
        'url' => route('products.index', ['categoria' => $category->slug]),
    ])->all();

    if (empty($navLinks)) {
        $navLinks = [
            ['label' => 'Loja Alimentar', 'icon' => 'bi-basket',  'color' => 'var(--color-green)',  'url' => route('products.index')],
            ['label' => 'Construção',     'icon' => 'bi-hammer',  'color' => 'var(--color-yellow)', 'url' => route('products.index')],
            ['label' => 'Informática',    'icon' => 'bi-laptop',  'color' => 'var(--color-blue)',   'url' => route('products.index')],
            ['label' => 'Marketplace',    'icon' => 'bi-shop',    'color' => 'var(--color-orange)', 'url' => route('products.index')],
        ];
    }

    $mainLinks = [
        ['label' => 'Início',            'icon' => 'bi-house',        'url' => route('home.index')],
        ['label' => 'Explorar produtos', 'icon' => 'bi-grid',         'url' => route('products.index')],
        ['label' => 'Categorias',        'icon' => 'bi-collection',   'url' => route('home.index') . '#categorias'],
        ['label' => 'Sobre nós',         'icon' => 'bi-info-circle',  'url' => route('home.index') . '#sobre'],
        ['label' => 'Como funciona',     'icon' => 'bi-question-circle', 'url' => route('home.index') . '#como-funciona'],
    ];

    $cartCount = app(CartService::class)->count();

    $user = auth()->user();
    $hasApprovedStore = $user?->isSeller() && $user->hasApprovedStore();

    $account = auth()->check()
        ? array_values(array_filter([
            ['label' => 'Meu perfil',         'icon' => 'bi-person-circle', 'url' => route('profile.edit')],
            ['label' => 'Dashboard',          'icon' => 'bi-grid-1x2',      'url' => route('dashboard')],
            ['label' => 'Minhas compras',     'icon' => 'bi-bag',           'url' => route('orders.index')],
            $hasApprovedStore ? ['label' => 'Minha loja', 'icon' => 'bi-shop', 'url' => route('seller.store.edit')] : null,
            $user->isAdmin() ? ['label' => 'Painel administrativo', 'icon' => 'bi-shield-lock', 'url' => route('admin.dashboard')] : null,
            ['label' => 'Lista de Desejos',   'icon' => 'bi-heart',         'url' => route('favorites.index')],
            ['label' => 'Carrinho de Compras','icon' => 'bi-cart3',         'url' => route('cart.index')],
        ]))
        : [
            ['label' => 'Entrar',              'icon' => 'bi-box-arrow-in-right', 'url' => route('login')],
            ['label' => 'Criar conta',         'icon' => 'bi-person-plus',       'url' => route('register')],
            ['label' => 'Carrinho de Compras', 'icon' => 'bi-cart3',              'url' => route('cart.index')],
        ];
@endphp

<header class="app-header">
    <div class="container app-header__inner">
        <button class="app-header__burger" type="button" data-menu-open aria-label="Abrir menu" aria-controls="drawer">
            <i class="bi bi-list"></i>
        </button>

        <a href="{{ route('home.index') }}" class="app-header__logo" aria-label="Página inicial">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Fortserve Market" height="44">
        </a>

        <nav class="app-header__nav" aria-label="Navegação principal">
            @foreach ($mainLinks as $link)
                @php
                    $isCurrent = $loop->first && request()->routeIs('home.index');
                @endphp
                <a href="{{ $link['url'] }}" @if ($isCurrent) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <form class="app-header__search" action="{{ route('products.index') }}" method="GET" role="search">
            <label class="visually-hidden" for="header-search">Pesquisar produtos</label>
            <input id="header-search" type="search" name="q" value="{{ request('q') }}"
                   placeholder="Pesquisar no Fortserve" autocomplete="off">
            <button type="submit" aria-label="Pesquisar"><i class="bi bi-search"></i></button>
        </form>

        <div class="app-header__actions">
            <a href="{{ route('products.index') }}"
               class="app-header__action app-header__locate"
               aria-label="Explorar" data-tooltip="Explorar">
                <i class="bi bi-geo-alt"></i>
            </a>

            @auth
                <div class="navbar__account" x-data="{ open: false }"
                     @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button" class="navbar__account-trigger"
                            @click="open = !open" :aria-expanded="open.toString()"
                            aria-haspopup="menu" aria-controls="navbar-user-menu"
                            aria-label="Menu da conta de {{ $user->name }}">
                        <i class="bi bi-person"></i>
                        <span class="navbar__account-name" title="{{ $user->name }}">{{ $user->name }}</span>
                        <i class="bi bi-chevron-down navbar__caret" :class="{ 'is-open': open }"></i>
                    </button>

                    <div id="navbar-user-menu" class="navbar__menu" role="menu"
                         x-show="open" x-cloak x-transition.opacity.duration.150ms
                         @click="open = false">
                        <a href="{{ route('profile.edit') }}" role="menuitem">
                            <i class="bi bi-person-circle"></i><span>Meu perfil</span>
                        </a>
                        <a href="{{ route('dashboard') }}" role="menuitem">
                            <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
                        </a>
                        <a href="{{ route('orders.index') }}" role="menuitem">
                            <i class="bi bi-bag"></i><span>Minhas compras</span>
                        </a>

                        @if ($hasApprovedStore)
                            <a href="{{ route('seller.store.edit') }}" role="menuitem">
                                <i class="bi bi-shop"></i><span>Minha loja</span>
                            </a>
                        @endif

                        @if ($user->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" role="menuitem">
                                <i class="bi bi-shield-lock"></i><span>Painel administrativo</span>
                            </a>
                        @endif

                        <div class="navbar__menu-divider" role="separator"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" role="menuitem" class="navbar__menu-logout">
                                <i class="bi bi-box-arrow-right"></i><span>Terminar sessão</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="app-header__action app-header__login">
                    <i class="bi bi-person"></i>
                    <span>Entrar</span>
                </a>

                <a href="{{ route('register') }}" class="app-header__register">Criar conta</a>
            @endauth

            <a href="{{ route('cart.index') }}" class="app-header__action app-header__cart" aria-label="Carrinho">
                <i class="bi bi-cart3"></i>
                <span class="navbar__badge">{{ $cartCount }}</span>
            </a>
        </div>
    </div>
</header>

{{-- Overlay + menu lateral --}}
<div class="drawer-overlay" data-menu-close hidden></div>

<aside class="drawer" id="drawer" aria-label="Menu" aria-hidden="true">
    <button class="drawer__close" type="button" data-menu-close aria-label="Fechar menu">
        <i class="bi bi-x-lg"></i>
    </button>

    <h2 class="drawer__title">Navegação</h2>
    <ul class="drawer__list">
        @foreach ($mainLinks as $link)
            <li>
                <a href="{{ $link['url'] }}">
                    <i class="bi {{ $link['icon'] }} drawer__icon"></i>
                    <span>{{ $link['label'] }}</span>
                    <i class="bi bi-chevron-right drawer__chevron"></i>
                </a>
            </li>
        @endforeach
    </ul>

    <hr class="drawer__divider">

    <h2 class="drawer__title">Categorias</h2>
    <ul class="drawer__list">
        @foreach ($navLinks as $item)
            <li>
                <a href="{{ $item['url'] }}">
                    <i class="bi {{ $item['icon'] }} drawer__icon" style="--icon-color: {{ $item['color'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                    <i class="bi bi-chevron-right drawer__chevron"></i>
                </a>
            </li>
        @endforeach
        <li>
            <a href="{{ route('products.index') }}">
                <i class="bi bi-grid drawer__icon"></i>
                <span>Todas as categorias</span>
                <i class="bi bi-chevron-right drawer__chevron"></i>
            </a>
        </li>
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

    @auth
        <form method="POST" action="{{ route('logout') }}" style="margin-top:14px">
            @csrf
            <button type="submit" class="btn btn--outline" style="width:100%">
                <i class="bi bi-box-arrow-right"></i> Terminar sessão
            </button>
        </form>
    @endauth
</aside>

<script>
    (function () {
        const drawer  = document.getElementById('drawer');
        const overlay = document.querySelector('.drawer-overlay');

        if (!drawer || !overlay) return;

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
