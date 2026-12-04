@php
    $user = auth()->user();

    $groups = [];

    if ($user->isAdmin()) {
        $groups = [
            'Plataforma' => [
                ['label' => 'Visão geral', 'icon' => 'bi-grid-1x2', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
                ['label' => 'Utilizadores', 'icon' => 'bi-people', 'route' => 'admin.users.index', 'match' => 'admin.users.*'],
                ['label' => 'Lojas', 'icon' => 'bi-shop', 'route' => 'admin.stores.index', 'match' => 'admin.stores.*'],
                ['label' => 'Pedidos de loja', 'icon' => 'bi-clipboard-check', 'route' => 'admin.store-applications.index', 'match' => 'admin.store-applications.*'],
            ],
            'Catálogo' => [
                ['label' => 'Produtos', 'icon' => 'bi-box-seam', 'route' => 'admin.products.index', 'match' => 'admin.products.*'],
                ['label' => 'Categorias', 'icon' => 'bi-tags', 'route' => 'admin.categories.index', 'match' => 'admin.categories.*'],
            ],
            'Operações' => [
                ['label' => 'Encomendas', 'icon' => 'bi-bag-check', 'route' => 'admin.orders.index', 'match' => 'admin.orders.*'],
                ['label' => 'Avaliações', 'icon' => 'bi-star', 'route' => 'admin.reviews.index', 'match' => 'admin.reviews.*'],
                ['label' => 'Relatórios', 'icon' => 'bi-graph-up-arrow', 'route' => 'admin.reports.index', 'match' => 'admin.reports.*'],
            ],
        ];
    } elseif ($user->isSeller()) {
        $groups = [
            'Negócio' => [
                ['label' => 'Visão geral', 'icon' => 'bi-grid-1x2', 'route' => 'seller.dashboard', 'match' => 'seller.dashboard'],
                ['label' => 'Minha loja', 'icon' => 'bi-shop', 'route' => 'seller.store.edit', 'match' => 'seller.store.*'],
                ['label' => 'Produtos', 'icon' => 'bi-box-seam', 'route' => 'seller.products.index', 'match' => 'seller.products.*'],
                ['label' => 'Adicionar produto', 'icon' => 'bi-plus-square', 'route' => 'seller.products.create', 'match' => 'seller.products.create'],
            ],
            'Vendas' => [
                ['label' => 'Encomendas', 'icon' => 'bi-bag-check', 'route' => 'seller.orders.index', 'match' => 'seller.orders.*'],
                ['label' => 'Vendas', 'icon' => 'bi-cash-stack', 'route' => 'seller.sales.index', 'match' => 'seller.sales.*'],
                ['label' => 'Clientes', 'icon' => 'bi-people', 'route' => 'seller.customers.index', 'match' => 'seller.customers.*'],
                ['label' => 'Avaliações', 'icon' => 'bi-star', 'route' => 'seller.reviews.index', 'match' => 'seller.reviews.*'],
            ],
        ];
    } else {
        $groups = [
            'A minha conta' => [
                ['label' => 'Visão geral', 'icon' => 'bi-grid-1x2', 'route' => 'dashboard', 'match' => 'dashboard'],
                ['label' => 'Minhas compras', 'icon' => 'bi-bag', 'route' => 'orders.index', 'match' => 'orders.*'],
                ['label' => 'Favoritos', 'icon' => 'bi-heart', 'route' => 'favorites.index', 'match' => 'favorites.*'],
                ['label' => 'Avaliações', 'icon' => 'bi-star', 'route' => 'reviews.index', 'match' => 'reviews.*'],
            ],
            'Vender' => [
                ['label' => 'Minha loja', 'icon' => 'bi-shop', 'route' => $user->latestStoreApplication ? 'store-application.status' : 'store-application.create', 'match' => 'store-application.*'],
            ],
        ];
    }
@endphp

<aside class="dash-sidebar" id="dashSidebar" :class="sidebar ? 'is-open' : ''">
    <div class="dash-sidebar__brand">
        <a href="{{ route('home.index') }}" class="dash-sidebar__logo">
            <img src="{{ asset('assets/images/logo-white.png') }}" alt="Fortserve Market" height="34">
        </a>
        <button type="button" class="dash-sidebar__close" @click="sidebar = false" aria-label="Fechar menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="dash-sidebar__user">
        <span class="dash-avatar dash-avatar--sm">
            @if ($user->avatar)
                <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}">
            @else
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            @endif
        </span>
        <div>
            <strong>{{ $user->name }}</strong>
            <small>
                {{ $user->isAdmin() ? 'Super Administrador' : ($user->isSeller() ? 'Vendedor' : 'Cliente') }}
            </small>
        </div>
    </div>

    <nav class="dash-nav" aria-label="Menu da dashboard">
        @foreach ($groups as $group => $items)
            <p class="dash-nav__label">{{ $group }}</p>
            <ul class="dash-nav__list">
                @foreach ($items as $item)
                    <li>
                        <a href="{{ route($item['route']) }}"
                           class="dash-nav__link {{ request()->routeIs($item['match']) ? 'is-active' : '' }}">
                            <i class="bi {{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endforeach

        <p class="dash-nav__label">Conta</p>
        <ul class="dash-nav__list">
            <li>
                <a href="{{ route('profile.edit') }}" class="dash-nav__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                    <i class="bi bi-person"></i>
                    <span>Perfil</span>
                </a>
            </li>
            <li>
                <a href="{{ route('notifications.index') }}" class="dash-nav__link {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}">
                    <i class="bi bi-bell"></i>
                    <span>Notificações</span>
                </a>
            </li>
            <li>
                <a href="{{ route('settings.index') }}" class="dash-nav__link {{ request()->routeIs('settings.*') ? 'is-active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Definições</span>
                </a>
            </li>
            <li>
                <a href="{{ route('home.index') }}" class="dash-nav__link">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Ver loja pública</span>
                </a>
            </li>
        </ul>
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="dash-sidebar__logout">
        @csrf
        <button type="submit">
            <i class="bi bi-box-arrow-right"></i>
            Terminar sessão
        </button>
    </form>
</aside>
