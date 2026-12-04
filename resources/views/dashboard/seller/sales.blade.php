@extends('layouts.dashboard')

@section('title', 'Vendas')

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head title="Vendas" subtitle="Histórico de vendas e receita da tua loja.">
        <x-slot:actions>
            <a href="{{ route('seller.orders.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-bag-check"></i> Encomendas
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="stats-grid stats-grid--3">
        <x-dashboard.stat-card title="Receita" :value="$fmt($stats['revenue'])" icon="bi-cash-stack" tone="green" hint="Encomendas não canceladas" />
        <x-dashboard.stat-card title="Unidades vendidas" :value="number_format($stats['units'], 0, ',', '.')" icon="bi-box-seam" tone="blue" hint="Total de artigos" />
        <x-dashboard.stat-card title="Encomendas" :value="number_format($stats['orders'], 0, ',', '.')" icon="bi-bag-check" tone="orange" hint="Encomendas com vendas" />
    </div>

    <div class="dash-card">
        <div class="dash-card__head">
            <form method="GET" action="{{ route('seller.sales.index') }}" class="filter-bar">
                <div class="form-field">
                    <label class="form-label" for="from">De</label>
                    <input class="form-input" id="from" type="date" name="from" value="{{ request('from') }}">
                </div>

                <div class="form-field">
                    <label class="form-label" for="to">Até</label>
                    <input class="form-input" id="to" type="date" name="to" value="{{ request('to') }}">
                </div>

                <button type="submit" class="dash-btn dash-btn--outline dash-btn--sm" style="align-self:end">Filtrar</button>

                @if (request()->filled('from') || request()->filled('to'))
                    <a href="{{ route('seller.sales.index') }}" class="link-btn" style="align-self:end;margin-bottom:9px">Limpar</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Encomenda</th>
                        <th>Produto</th>
                        <th>Data</th>
                        <th>Preço</th>
                        <th>Qtd.</th>
                        <th>Subtotal</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                @if ($item->order)
                                    <a href="{{ route('seller.orders.show', $item->order) }}" class="link-btn">{{ $item->order->order_number }}</a>
                                    <div class="cell-muted">{{ $item->order->customer_name }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <div class="cell-title">
                                    <img src="{{ $item->product?->image_url ?? asset('assets/products/img-1.webp') }}"
                                         alt="{{ $item->product_name }}" class="thumb">
                                    <span>
                                        <a href="{{ $item->product ? route('products.show', $item->product) : '#' }}" class="dash-review__title">{{ $item->product_name }}</a>
                                        <small>{{ $item->sku ?: 'Sem referência' }}</small>
                                    </span>
                                </div>
                            </td>
                            <td class="cell-nowrap">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td class="cell-money">{{ $fmt($item->unit_price) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="cell-money">{{ $fmt($item->subtotal) }}</td>
                            <td>
                                @if ($item->order)
                                    <x-dashboard.status-badge :status="$item->order->status" :label="$item->order->status_label" />
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="dash-table__empty">Ainda não há vendas registadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 0 18px 18px">
            <x-dashboard.pagination :paginator="$items" />
        </div>
    </div>
@endsection
