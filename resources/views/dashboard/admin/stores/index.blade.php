@extends('layouts.dashboard')

@section('title', 'Lojas')

@section('content')
    <x-dashboard.page-head title="Lojas" subtitle="Todas as lojas da plataforma e respectivo estado.">
        <x-slot:actions>
            <a href="{{ route('admin.store-applications.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-clipboard-check"></i> Pedidos de loja
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="dash-card">
        <div class="dash-card__head">
            <form method="GET" action="{{ route('admin.stores.index') }}" class="table-actions">
                <input class="form-input" type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar loja" style="width:240px">
                <select class="form-select" name="status" style="width:160px">
                    <option value="">Todos os estados</option>
                    @foreach (['pending' => 'Em análise', 'approved' => 'Aprovada', 'rejected' => 'Rejeitada', 'suspended' => 'Suspensa'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="dash-btn dash-btn--dark" type="submit"><i class="bi bi-search"></i> Filtrar</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Loja</th>
                        <th>Vendedor</th>
                        <th>Categoria</th>
                        <th>Produtos</th>
                        <th>Estado</th>
                        <th>Oficial</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stores as $store)
                        <tr>
                            <td>
                                <div class="cell-title">
                                    <img src="{{ $store->logo_url }}" alt="" class="thumb">
                                    <span>
                                        <strong>{{ $store->name }}</strong>
                                        <small>{{ $store->province }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>{{ $store->seller?->name }}</td>
                            <td class="cell-muted">{{ $store->category?->name ?? '—' }}</td>
                            <td>{{ $store->products_count }}</td>
                            <td><x-dashboard.status-badge :status="$store->status" /></td>
                            <td>
                                @if ($store->is_official)
                                    <i class="bi bi-patch-check-fill" style="color:var(--dash-blue)" title="Loja oficial"></i>
                                @else
                                    <span class="cell-muted">—</span>
                                @endif
                            </td>
                            <td><a href="{{ route('admin.stores.show', $store) }}" class="dash-btn dash-btn--outline dash-btn--sm">Gerir</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="dash-table__empty">Nenhuma loja encontrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-dashboard.pagination :paginator="$stores" />
    </div>
@endsection
