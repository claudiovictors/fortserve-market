@extends('layouts.dashboard')

@section('title', 'Produtos')

@section('content')
    @php
        $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz';
        $status = request('status', '');
        $total = (int) $counts->sum();
        $tabs = [
            '' => 'Todos',
            'active' => 'Activos',
            'pending' => 'Por aprovar',
            'rejected' => 'Rejeitados',
            'inactive' => 'Inactivos',
        ];
    @endphp

    <x-dashboard.page-head title="Produtos" subtitle="Gere o catálogo da tua loja.">
        <x-slot:actions>
            <a href="{{ route('seller.products.create') }}" class="dash-btn dash-btn--primary">
                <i class="bi bi-plus-lg"></i> Adicionar produto
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="dash-tabs">
        @foreach ($tabs as $value => $label)
            <a href="{{ route('seller.products.index', $value ? ['status' => $value] : []) }}"
               class="dash-tab {{ $status === $value ? 'is-active' : '' }}">
                {{ $label }}
                <span>{{ $value === '' ? $total : (int) ($counts[$value] ?? 0) }}</span>
            </a>
        @endforeach
    </div>

    <div class="dash-card">
        <div class="dash-card__head">
            <form method="GET" action="{{ route('seller.products.index') }}" class="filter-bar">
                @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif

                <div class="dash-search filter-search">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar produto...">
                </div>

                <button type="submit" class="dash-btn dash-btn--outline dash-btn--sm">Pesquisar</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Stock</th>
                        <th>Vendidos</th>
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
                                        <small>{{ $product->sku ?: 'Sem referência' }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td class="cell-money">{{ $fmt($product->price) }}</td>
                            <td>
                                {{ $product->stock }}
                                @if ($product->stock <= $product->low_stock_threshold)
                                    <span class="status status--warning" style="margin-left:4px">Baixo</span>
                                @endif
                            </td>
                            <td>{{ $product->sold_count }}</td>
                            <td>
                                <x-dashboard.status-badge :status="$product->status" />
                                @if ($product->status === \App\Models\Product::STATUS_REJECTED && $product->rejection_reason)
                                    <div class="cell-muted" title="{{ $product->rejection_reason }}">
                                        {{ \Illuminate\Support\Str::limit($product->rejection_reason, 42) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('seller.products.edit', $product) }}" class="dash-btn dash-btn--outline dash-btn--sm">Editar</a>
                                    <form method="POST" action="{{ route('seller.products.destroy', $product) }}"
                                          onsubmit="return confirm('Eliminar este produto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dash-btn dash-btn--danger dash-btn--sm">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="dash-table__empty">
                                Ainda não tens produtos.
                                <a href="{{ route('seller.products.create') }}">Adicionar o primeiro</a>
                            </td>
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
