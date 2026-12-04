@extends('layouts.dashboard')

@section('title', 'Clientes')

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head title="Clientes" subtitle="Clientes que já compraram na tua loja.">
        <x-slot:actions>
            <a href="{{ route('seller.sales.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-graph-up"></i> Ver vendas
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="dash-card">
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Contacto</th>
                        <th>Encomendas</th>
                        <th>Total gasto</th>
                        <th>Última compra</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>
                                <div class="cell-title">
                                    <span class="avatar-initials">{{ mb_strtoupper(mb_substr($customer->name ?? 'C', 0, 1)) }}</span>
                                    <span>
                                        <strong>{{ $customer->name }}</strong>
                                        <small>Cliente #{{ $customer->id }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="cell-title">
                                    <strong>{{ $customer->email }}</strong>
                                    <small>{{ $customer->phone ?: 'Sem telefone' }}</small>
                                </div>
                            </td>
                            <td>{{ $customer->orders_count }}</td>
                            <td class="cell-money">{{ $fmt($customer->total_spent) }}</td>
                            <td class="cell-nowrap">
                                {{ $customer->last_order_at ? \Illuminate\Support\Carbon::parse($customer->last_order_at)->format('d/m/Y H:i') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="dash-table__empty">Ainda não tens clientes com compras.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 0 18px 18px">
            <x-dashboard.pagination :paginator="$customers" />
        </div>
    </div>
@endsection
