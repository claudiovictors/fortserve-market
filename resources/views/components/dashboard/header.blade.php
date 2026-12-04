@php
    $user = auth()->user();
    $unreadCount = $user->unreadNotifications()->count();
    $latestNotifications = $user->unreadNotifications()->limit(5)->get();

    $roleLabel = $user->isAdmin() ? 'Super Administrador' : ($user->isSeller() ? 'Vendedor' : 'Cliente');
@endphp

<header class="dash-header">
    <div class="dash-header__left">
        <button type="button" class="dash-header__menu" @click="sidebar = !sidebar" aria-label="Abrir menu">
            <i class="bi bi-list"></i>
        </button>

        <form method="GET" action="{{ route('products.index') }}" class="dash-search" role="search">
            <i class="bi bi-search"></i>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar produtos, lojas…" aria-label="Pesquisar">
        </form>
    </div>

    <div class="dash-header__right">
        <div class="dash-dropdown" x-data="{ open: false }" @click.outside="open = false">
            <button type="button" class="dash-icon-btn" @click="open = !open" :aria-expanded="open" aria-label="Notificações">
                <i class="bi bi-bell"></i>
                @if ($unreadCount)
                    <span class="dash-icon-btn__badge">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                @endif
            </button>

            <div class="dash-popover dash-popover--notifications" x-show="open" x-cloak x-transition>
                <div class="dash-popover__head">
                    <strong>Notificações</strong>
                    @if ($unreadCount)
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            <button type="submit" class="link-btn">Marcar todas como lidas</button>
                        </form>
                    @endif
                </div>

                <ul class="dash-notifications">
                    @forelse ($latestNotifications as $notification)
                        <li>
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit" class="dash-notification">
                                    <span class="dash-notification__icon"><i class="bi {{ $notification->data['icon'] ?? 'bi-bell' }}"></i></span>
                                    <span>
                                        <strong>{{ $notification->data['title'] ?? 'Notificação' }}</strong>
                                        <small>{{ \Illuminate\Support\Str::limit($notification->data['message'] ?? '', 70) }}</small>
                                        <time>{{ $notification->created_at->diffForHumans() }}</time>
                                    </span>
                                </button>
                            </form>
                        </li>
                    @empty
                        <li class="dash-notifications__empty">Sem notificações por ler.</li>
                    @endforelse
                </ul>

                <a href="{{ route('notifications.index') }}" class="dash-popover__footer">Ver todas</a>
            </div>
        </div>

        <div class="dash-dropdown" x-data="{ open: false }" @click.outside="open = false">
            <button type="button" class="dash-profile-btn" @click="open = !open" :aria-expanded="open">
                <span class="dash-avatar">
                    @if ($user->avatar)
                        <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}">
                    @else
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    @endif
                </span>
                <span class="dash-profile-btn__meta">
                    <strong>{{ $user->name }}</strong>
                    <small>{{ $roleLabel }}</small>
                </span>
                <i class="bi bi-chevron-down"></i>
            </button>

            <div class="dash-popover dash-popover--profile" x-show="open" x-cloak x-transition>
                <a href="{{ route($user->dashboardRoute()) }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                <a href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Perfil</a>
                <a href="{{ route('settings.index') }}"><i class="bi bi-gear"></i> Definições</a>
                <a href="{{ route('home.index') }}"><i class="bi bi-shop"></i> Loja pública</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"><i class="bi bi-box-arrow-right"></i> Terminar sessão</button>
                </form>
            </div>
        </div>
    </div>
</header>
