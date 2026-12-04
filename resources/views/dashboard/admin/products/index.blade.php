@extends('layouts.dashboard')

@section('title', 'Produtos')

@section('content')
    @php
        $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz';
        $status = request('status', '');
    @endphp

    <x-dashboard.page-head title="Produtos" subtitle="Modera e acompanha todos os produtos publicados na plataforma.">
        <x-slot:actions>
            <a href="{{ route('admin.categories.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-tags"></i> Categorias
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="stats-grid stats-grid--3">
        <x-dashboard.stat-card title="Todos" :value="number_format($counts->sum(), 0, ',', '.')" icon="bi-box-seam" tone="blue" hint="Produtos na plataforma" />
        <x-dashboard.stat-card title="Por aprovar" :value="number_format($counts['pending'] ?? 0, 0, ',', '.')" icon="bi-hourglass-split" tone="yellow" hint="Aguardam revisão" />
        <x-dashboard.stat-card title="Activos" :value="number_format($counts['active'] ?? 0, 0, ',', '.')" icon="bi-check2-circle" tone="green" hint="Visíveis na loja" />
    </div>

    <div class="dash-card">
        <div class="dash-card__head">
            <form method="GET" action="{{ route('admin.products.index') }}" class="filter-bar">
                <div class="dash-search filter-search">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar produto...">
                </div>

                <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="">Todos os estados</option>
                    @foreach (['pending' => 'Por aprovar', 'active' => 'Activos', 'rejected' => 'Rejeitados', 'draft' => 'Rascunhos', 'inactive' => 'Inactivos'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit" class="dash-btn dash-btn--outline dash-btn--sm">Filtrar</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Loja</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="cell-title">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="thumb">
                                    <span>
                                        <strong>{{ $product->name }}</strong>
                                        <small>{{ $product->sku ?: 'Sem referência' }} · {{ $product->created_at->format('d/m/Y') }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>
                                @if ($product->store)
                                    <a href="{{ route('admin.stores.show', $product->store) }}" class="link-btn">{{ $product->store->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td class="cell-money">{{ $fmt($product->price) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td><x-dashboard.status-badge :status="$product->status" /></td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.products.show', $product) }}" class="dash-btn dash-btn--outline dash-btn--sm">Ver</a>
                                    @if ($product->status === \App\Models\Product::STATUS_PENDING)
                                        <form method="POST" action="{{ route('admin.products.approve', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="dash-btn dash-btn--primary dash-btn--sm">Aprovar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="dash-table__empty">Nenhum produto encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 0 18px 18px">
            <x-dashboard.pagination :paginator="$products" />
        </div>
    </div>
@endsection
