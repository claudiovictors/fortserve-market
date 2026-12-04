@extends('layouts.dashboard')

@section('title', 'Estado do pedido de loja')

@section('content')
    <x-dashboard.page-head title="Estado do pedido de loja" subtitle="Acompanha a análise da tua candidatura.">
        <x-slot:actions>
            <a href="{{ route('dashboard') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="grid-2--wide grid-2">
        <x-dashboard.card :title="$application->store_name" subtitle="Resumo da candidatura">
            <dl class="detail-list">
                <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$application->status" /></dd></div>
                <div><dt>Submetido</dt><dd>{{ $application->submitted_at?->format('d/m/Y H:i') ?? $application->created_at->format('d/m/Y H:i') }}</dd></div>
                <div><dt>Responsável</dt><dd>{{ $application->owner_name }}</dd></div>
                <div><dt>Documento</dt><dd>{{ strtoupper($application->document_type) }} · {{ $application->document_number }}</dd></div>
                <div><dt>Categoria</dt><dd>{{ $application->category?->name ?? '—' }}</dd></div>
                <div><dt>Província</dt><dd>{{ $application->province }} / {{ $application->municipality }}</dd></div>
                <div><dt>Telefone</dt><dd>{{ $application->business_phone }}</dd></div>
                <div><dt>Email</dt><dd>{{ $application->business_email }}</dd></div>
            </dl>
        </x-dashboard.card>

        <div class="stack">
            <x-dashboard.card title="Progresso">
                <ul class="status-timeline">
                    <li class="is-done">
                        <span class="status-timeline__dot"><i class="bi bi-check2"></i></span>
                        <div>
                            <strong>Pedido submetido</strong>
                            <small>{{ $application->submitted_at?->format('d/m/Y H:i') ?? $application->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </li>
                    <li class="{{ $application->isPending() ? 'is-current' : ($application->isApproved() ? 'is-done' : '') }}">
                        <span class="status-timeline__dot"><i class="bi {{ $application->isRejected() ? 'bi-x' : 'bi-hourglass-split' }}"></i></span>
                        <div>
                            <strong>Análise de documentos</strong>
                            <small>{{ $application->isPending() ? 'A nossa equipa está a avaliar o pedido.' : ($application->reviewed_at?->format('d/m/Y H:i') ?? 'Concluída') }}</small>
                        </div>
                    </li>
                    <li class="{{ $application->isApproved() ? 'is-done' : '' }}">
                        <span class="status-timeline__dot"><i class="bi bi-shop"></i></span>
                        <div>
                            <strong>Loja activa</strong>
                            <small>{{ $application->isApproved() ? 'Já podes publicar produtos.' : 'Disponível após aprovação.' }}</small>
                        </div>
                    </li>
                </ul>
            </x-dashboard.card>

            @if ($application->isRejected())
                <x-dashboard.card title="Pedido rejeitado">
                    <div class="dash-alert dash-alert--error" style="margin-bottom:14px">
                        <i class="bi bi-x-circle-fill"></i>
                        <div><strong>Motivo:</strong> {{ $application->rejection_reason }}</div>
                    </div>
                    <p class="cell-muted" style="margin-bottom:14px">
                        Corrige a informação indicada e submete o pedido novamente. Os dados anteriores já estão preenchidos.
                    </p>
                    <a href="{{ route('store-application.create') }}" class="dash-btn dash-btn--primary">
                        <i class="bi bi-arrow-repeat"></i> Corrigir e reenviar
                    </a>
                </x-dashboard.card>
            @else
                <x-dashboard.card title="O que acontece agora?">
                    <ul class="empty-list">
                        <li>A equipa Fortserve verifica os documentos e os dados da loja.</li>
                        <li>Recebes uma notificação assim que houver uma decisão.</li>
                        <li>Se aprovado, a tua conta passa a vendedor e a loja fica activa.</li>
                    </ul>
                </x-dashboard.card>
            @endif
        </div>
    </div>
@endsection
