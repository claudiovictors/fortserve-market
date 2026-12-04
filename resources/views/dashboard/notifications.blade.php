@extends('layouts.dashboard')

@section('title', 'Notificações')

@section('content')
    <x-dashboard.page-head title="Notificações" subtitle="Actualizações sobre encomendas, loja e produtos.">
        <x-slot:actions>
            @if (auth()->user()->unreadNotifications()->exists())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="dash-btn dash-btn--outline">
                        <i class="bi bi-check2-all"></i> Marcar todas como lidas
                    </button>
                </form>
            @endif
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="dash-card">
        @forelse ($notifications as $notification)
            <div class="notification-row {{ $notification->read_at ? '' : 'is-unread' }}">
                <span class="dash-notification__icon">
                    <i class="bi {{ $notification->data['icon'] ?? 'bi-bell' }}"></i>
                </span>

                <div class="notification-row__body">
                    <strong>{{ $notification->data['title'] ?? 'Notificação' }}</strong>
                    <p>{{ $notification->data['message'] ?? '' }}</p>
                    <time>{{ $notification->created_at->diffForHumans() }}</time>
                </div>

                @if (! $notification->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        <button type="submit" class="dash-btn dash-btn--outline dash-btn--sm">
                            <i class="bi bi-check2"></i> Abrir
                        </button>
                    </form>
                @elseif (! empty($notification->data['url']))
                    <a href="{{ $notification->data['url'] }}" class="dash-btn dash-btn--outline dash-btn--sm">
                        Abrir
                    </a>
                @endif
            </div>
        @empty
            <div class="empty-state">
                <span class="empty-state__icon"><i class="bi bi-bell"></i></span>
                <h3>Sem notificações</h3>
                <p>Quando houver novidades, aparecem aqui.</p>
            </div>
        @endforelse
    </div>

    <x-dashboard.pagination :paginator="$notifications" />
@endsection
