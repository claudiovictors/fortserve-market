@extends('layouts.dashboard')

@section('title', 'Utilizadores')

@section('content')
    <x-dashboard.page-head title="Utilizadores" subtitle="Gere clientes, vendedores e administradores da plataforma." />

    <div class="dash-card">
        <div class="dash-card__head">
            <form method="GET" action="{{ route('admin.users.index') }}" class="table-actions">
                <input class="form-input" type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome ou email" style="width:240px">
                <select class="form-select" name="role" style="width:160px">
                    <option value="">Todos os papéis</option>
                    <option value="customer" @selected(request('role') === 'customer')>Cliente</option>
                    <option value="seller" @selected(request('role') === 'seller')>Vendedor</option>
                    <option value="admin" @selected(request('role') === 'admin')>Administrador</option>
                    <option value="superadmin" @selected(request('role') === 'superadmin')>Super Administrador</option>
                </select>
                <select class="form-select" name="status" style="width:150px">
                    <option value="">Todos os estados</option>
                    <option value="active" @selected(request('status') === 'active')>Activo</option>
                    <option value="suspended" @selected(request('status') === 'suspended')>Suspenso</option>
                </select>
                <button class="dash-btn dash-btn--dark" type="submit"><i class="bi bi-search"></i> Filtrar</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Utilizador</th>
                        <th>Papel</th>
                        <th>Estado</th>
                        <th>Encomendas</th>
                        <th>Pedidos de loja</th>
                        <th>Registo</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="cell-title">
                                    <span class="dash-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                    <span>
                                        <strong>{{ $user->name }}</strong>
                                        <small>{{ $user->email }}</small>
                                    </span>
                                </div>
                            </td>
                            <td><x-dashboard.status-badge :status="$user->role" /></td>
                            <td><x-dashboard.status-badge :status="$user->status" :label="$user->status === 'active' ? 'Activo' : 'Suspenso'" /></td>
                            <td>{{ $user->orders_count }}</td>
                            <td>{{ $user->store_applications_count }}</td>
                            <td class="cell-muted cell-nowrap">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td><a href="{{ route('admin.users.show', $user) }}" class="dash-btn dash-btn--outline dash-btn--sm">Ver perfil</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="dash-table__empty">Nenhum utilizador encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-dashboard.pagination :paginator="$users" />
    </div>
@endsection
