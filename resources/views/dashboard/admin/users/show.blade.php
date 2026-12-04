@extends('layouts.dashboard')

@section('title', 'Perfil do utilizador')

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head :title="$user->name" :subtitle="$user->email">
        <x-slot:actions>
            <a href="{{ route('admin.users.index') }}" class="dash-btn dash-btn--outline"><i class="bi bi-arrow-left"></i> Voltar</a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="grid-2--wide grid-2" style="margin-bottom:18px">
        <x-dashboard.card title="Dados da conta">
            <dl class="detail-list">
                <div><dt>Papel</dt><dd><x-dashboard.status-badge :status="$user->role" /></dd></div>
                <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$user->status" :label="$user->status === 'active' ? 'Activo' : 'Suspenso'" /></dd></div>
                <div><dt>Telefone</dt><dd>{{ $user->phone ?? '—' }}</dd></div>
                <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                <div><dt>Registado em</dt><dd>{{ $user->created_at->format('d/m/Y H:i') }}</dd></div>
                <div><dt>Último acesso</dt><dd>{{ $user->last_login_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
                <div><dt>Encomendas</dt><dd>{{ $user->orders->count() }}</dd></div>
                <div><dt>Avaliações</dt><dd>{{ $user->reviews->count() }}</dd></div>
            </dl>
        </x-dashboard.card>

        <div class="stack">
            <x-dashboard.card title="Alterar papel">
                <form method="POST" action="{{ route('admin.users.role', $user) }}">
                    @csrf
                    @method('PATCH')
                    <div class="form-field">
                        <label class="form-label">Papel do utilizador</label>
                        <select class="form-select" name="role" @disabled($user->id === auth()->id())>
                            <option value="customer" @selected($user->role === 'customer')>Cliente</option>
                            <option value="seller" @selected($user->role === 'seller')>Vendedor</option>
                            <option value="admin" @selected($user->role === 'admin')>Administrador</option>
                            <option value="superadmin" @selected($user->role === 'superadmin')>Super Administrador</option>
                        </select>
                        <p class="form-hint">Não podes alterar o teu próprio papel.</p>
                    </div>
                    <div class="form-actions">
                        <button class="dash-btn dash-btn--dark" type="submit" @disabled($user->id === auth()->id())>Guardar papel</button>
                    </div>
                </form>
            </x-dashboard.card>

            <x-dashboard.card title="Estado da conta">
                <p class="cell-muted" style="margin-bottom:12px">
                    Suspender a conta impede o acesso à dashboard e à loja pública.
                </p>
                <form method="POST" action="{{ route('admin.users.status', $user) }}">
                    @csrf
                    @method('PATCH')
                    <button class="dash-btn {{ $user->status === 'active' ? 'dash-btn--danger' : 'dash-btn--primary' }}" type="submit" @disabled($user->id === auth()->id())>
                        <i class="bi {{ $user->status === 'active' ? 'bi-person-x' : 'bi-person-check' }}"></i>
                        {{ $user->status === 'active' ? 'Suspender conta' : 'Reactivar conta' }}
                    </button>
                </form>
            </x-dashboard.card>
        </div>
    </div>

    <div class="grid-2">
        <x-dashboard.card title="Loja" subtitle="Loja associada ao utilizador">
            @if ($user->store)
                <div class="cell-title" style="margin-bottom:12px">
                    <img src="{{ $user->store->logo_url }}" alt="" class="thumb thumb--lg">
                    <span>
                        <strong>{{ $user->store->name }}</strong>
                        <small>{{ $user->store->province }}</small>
                    </span>
                </div>
                <dl class="detail-list">
                    <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$user->store->status" /></dd></div>
                    <div><dt>Produtos</dt><dd>{{ $user->store->products()->count() }}</dd></div>
                    <div><dt>Aprovada em</dt><dd>{{ $user->store->approved_at?->format('d/m/Y') ?? '—' }}</dd></div>
                </dl>
                <a href="{{ route('admin.stores.show', $user->store) }}" class="dash-btn dash-btn--outline dash-btn--sm" style="margin-top:12px">Ver loja</a>
            @else
                <div class="empty-state">
                    <span class="empty-state__icon"><i class="bi bi-shop"></i></span>
                    <h3>Sem loja</h3>
                    <p>Este utilizador ainda não tem uma loja aprovada.</p>
                </div>
            @endif
        </x-dashboard.card>

        <x-dashboard.card title="Encomendas recentes" subtitle="Últimas compras deste cliente">
            <div class="table-wrap">
                <table class="dash-table" style="min-width:420px">
                    <thead><tr><th>Nº</th><th>Total</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse ($user->orders->take(6) as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td class="cell-money">{{ $fmt($order->total) }}</td>
                                <td><x-dashboard.status-badge :status="$order->status" :label="$order->status_label" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="dash-table__empty">Sem encomendas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-dashboard.card>
    </div>
@endsection
