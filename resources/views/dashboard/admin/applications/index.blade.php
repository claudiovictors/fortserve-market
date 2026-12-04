@extends('layouts.dashboard')

@section('title', 'Pedidos de loja')

@section('content')
    <x-dashboard.page-head title="Pedidos de abertura de loja" subtitle="Analisa candidaturas, documentos e decide aprovar ou rejeitar." />

    <div class="stats-grid stats-grid--3" style="margin-bottom:18px">
        <x-dashboard.stat-card title="Em análise" :value="$counts['pending'] ?? 0" icon="bi-hourglass-split" tone="yellow" hint="A aguardar decisão" />
        <x-dashboard.stat-card title="Aprovados" :value="$counts['approved'] ?? 0" icon="bi-check-circle" tone="green" hint="Lojas activas" />
        <x-dashboard.stat-card title="Rejeitados" :value="$counts['rejected'] ?? 0" icon="bi-x-circle" tone="red" hint="Candidaturas recusadas" />
    </div>

    <div class="dash-card">
        <div class="dash-card__head">
            <form method="GET" action="{{ route('admin.store-applications.index') }}" class="table-actions">
                <input class="form-input" type="search" name="q" value="{{ request('q') }}" placeholder="Loja ou responsável" style="width:240px">
                <select class="form-select" name="status" style="width:160px">
                    <option value="">Todos os estados</option>
                    <option value="pending" @selected(request('status') === 'pending')>Em análise</option>
                    <option value="approved" @selected(request('status') === 'approved')>Aprovado</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Rejeitado</option>
                </select>
                <button class="dash-btn dash-btn--dark" type="submit"><i class="bi bi-search"></i> Filtrar</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Loja</th>
                        <th>Responsável</th>
                        <th>Categoria</th>
                        <th>Província</th>
                        <th>Estado</th>
                        <th>Submetido</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td>
                                <div class="cell-title">
                                    <span class="thumb thumb--placeholder"><i class="bi bi-shop"></i></span>
                                    <span>
                                        <strong>{{ $application->store_name }}</strong>
                                        <small>{{ $application->business_email }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>{{ $application->owner_name }}</td>
                            <td class="cell-muted">{{ $application->category?->name ?? '—' }}</td>
                            <td class="cell-muted">{{ $application->province }}</td>
                            <td><x-dashboard.status-badge :status="$application->status" /></td>
                            <td class="cell-muted cell-nowrap">{{ $application->submitted_at?->format('d/m/Y') ?? $application->created_at->format('d/m/Y') }}</td>
                            <td><a href="{{ route('admin.store-applications.show', $application) }}" class="dash-btn dash-btn--outline dash-btn--sm">Analisar</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="dash-table__empty">Nenhum pedido encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-dashboard.pagination :paginator="$applications" />
    </div>
@endsection
