@extends('layouts.dashboard')

@section('title', $store->name)

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head :title="$store->name" :subtitle="$store->province . ' · ' . ($store->category?->name ?? 'Sem categoria')">
        <x-slot:actions>
            <a href="{{ route('admin.stores.index') }}" class="dash-btn dash-btn--outline"><i class="bi bi-arrow-left"></i> Voltar</a>
            <a href="{{ route('stores.show', $store) }}" class="dash-btn dash-btn--outline" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Ver loja pública</a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="store-banner">
        @if ($store->banner_url)
            <img src="{{ $store->banner_url }}" alt="">
        @endif
        <div class="store-banner__overlay">
            <div>
                <h2>{{ $store->name }}</h2>
                <p>{{ $store->address }}</p>
            </div>
        </div>
    </div>

    <div class="grid-2--wide grid-2" style="margin-bottom:18px">
        <div class="stack">
            <x-dashboard.card title="Informação da loja">
                <div class="cell-title" style="margin-bottom:14px">
                    <img src="{{ $store->logo_url }}" alt="" class="thumb thumb--lg">
                    <span>
                        <strong>{{ $store->name }}</strong>
                        <small>{{ $store->email }} · {{ $store->phone }}</small>
                    </span>
                </div>

                <dl class="detail-list">
                    <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$store->status" /></dd></div>
                    <div><dt>Vendedor</dt><dd><a href="{{ route('admin.users.show', $store->seller) }}">{{ $store->seller?->name }}</a></dd></div>
                    <div><dt>Email do vendedor</dt><dd>{{ $store->seller?->email }}</dd></div>
                    <div><dt>Província / Município</dt><dd>{{ $store->province }} / {{ $store->municipality }}</dd></div>
                    <div><dt>Endereço</dt><dd>{{ $store->address }}</dd></div>
                    <div><dt>Aprovada em</dt><dd>{{ $store->approved_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
                    <div><dt>Loja oficial</dt><dd>{{ $store->is_official ? 'Sim' : 'Não' }}</dd></div>
                    <div><dt>Produtos</dt><dd>{{ $store->products()->count() }}</dd></div>
                </dl>
            </x-dashboard.card>

            <x-dashboard.card title="Produtos da loja" subtitle="Últimos produtos submetidos">
                <div class="table-wrap">
                    <table class="dash-table" style="min-width:560px">
                        <thead><tr><th>Produto</th><th>Preço</th><th>Stock</th><th>Estado</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <div class="cell-title">
                                            <img src="{{ $product->image_url }}" alt="" class="thumb">
                                            <span><strong>{{ $product->name }}</strong><small>{{ $product->category?->name }}</small></span>
                                        </div>
                                    </td>
                                    <td class="cell-money">{{ $fmt($product->price) }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td><x-dashboard.status-badge :status="$product->status" /></td>
                                    <td><a href="{{ route('admin.products.show', $product) }}" class="dash-btn dash-btn--outline dash-btn--sm">Ver</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="dash-table__empty">Sem produtos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-dashboard.pagination :paginator="$products" />
            </x-dashboard.card>
        </div>

        <div class="stack">
            <x-dashboard.card title="Acções da loja">
                <div class="stack" style="gap:12px">
                    <form method="POST" action="{{ route('admin.stores.official', $store) }}">
                        @csrf
                        @method('PATCH')
                        <button class="dash-btn dash-btn--outline dash-btn--block" type="submit">
                            <i class="bi bi-patch-check"></i>
                            {{ $store->is_official ? 'Remover selo oficial' : 'Marcar como loja oficial' }}
                        </button>
                    </form>

                    @if ($store->status === 'suspended')
                        <form method="POST" action="{{ route('admin.stores.reactivate', $store) }}">
                            @csrf
                            @method('PATCH')
                            <button class="dash-btn dash-btn--primary dash-btn--block" type="submit">
                                <i class="bi bi-arrow-clockwise"></i> Reactivar loja
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.stores.suspend', $store) }}">
                            @csrf
                            @method('PATCH')
                            <div class="form-field">
                                <label class="form-label">Motivo da suspensão <span>*</span></label>
                                <textarea class="form-textarea" name="reason" rows="3" required placeholder="Explica ao vendedor porque a loja está a ser suspensa."></textarea>
                            </div>
                            <button class="dash-btn dash-btn--danger dash-btn--block" type="submit" style="margin-top:10px" onclick="return confirm('Suspender esta loja?')">
                                <i class="bi bi-pause-circle"></i> Suspender loja
                            </button>
                        </form>
                    @endif
                </div>
            </x-dashboard.card>

            <x-dashboard.card title="Pedido de abertura" subtitle="Documentos e dados do candidato">
                @if ($store->application)
                    <dl class="detail-list">
                        <div><dt>Responsável</dt><dd>{{ $store->application->owner_name }}</dd></div>
                        <div><dt>Documento</dt><dd>{{ strtoupper($store->application->document_type) }} · {{ $store->application->document_number }}</dd></div>
                        <div><dt>Submetido em</dt><dd>{{ $store->application->submitted_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
                    </dl>
                    <a href="{{ route('admin.store-applications.show', $store->application) }}" class="dash-btn dash-btn--outline dash-btn--sm" style="margin-top:12px">
                        Ver pedido e documentos
                    </a>
                @else
                    <p class="cell-muted">Sem pedido associado.</p>
                @endif
            </x-dashboard.card>
        </div>
    </div>
@endsection
