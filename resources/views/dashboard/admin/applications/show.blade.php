@extends('layouts.dashboard')

@section('title', 'Pedido de loja')

@section('content')
    <x-dashboard.page-head :title="'Pedido · ' . $application->store_name" :subtitle="'Submetido em ' . ($application->submitted_at?->format('d/m/Y H:i') ?? $application->created_at->format('d/m/Y H:i'))">
        <x-slot:actions>
            <a href="{{ route('admin.store-applications.index') }}" class="dash-btn dash-btn--outline"><i class="bi bi-arrow-left"></i> Voltar</a>
            <x-dashboard.status-badge :status="$application->status" />
        </x-slot:actions>
    </x-dashboard.page-head>

    @if ($application->isRejected() && $application->rejection_reason)
        <div class="dash-alert dash-alert--error">
            <i class="bi bi-x-circle-fill"></i>
            <div><strong>Pedido rejeitado.</strong> Motivo: {{ $application->rejection_reason }}</div>
        </div>
    @endif

    <div class="grid-2--wide grid-2">
        <div class="stack">
            <x-dashboard.card title="Dados do responsável">
                <dl class="detail-list">
                    <div><dt>Tipo de candidato</dt><dd>{{ $application->applicant_type === 'owner' ? 'Proprietário' : 'Representante' }}</dd></div>
                    <div><dt>Nome completo</dt><dd>{{ $application->owner_name }}</dd></div>
                    <div><dt>Tipo de documento</dt><dd>{{ strtoupper($application->document_type) }}</dd></div>
                    <div><dt>Número do documento</dt><dd>{{ $application->document_number }}</dd></div>
                    <div><dt>Conta de utilizador</dt><dd><a href="{{ route('admin.users.show', $application->user) }}">{{ $application->user?->name }} ({{ $application->user?->email }})</a></dd></div>
                </dl>

                <div class="upload-grid" style="margin-top:16px">
                    <div class="doc-card">
                        <span class="doc-card__icon"><i class="bi bi-person-badge"></i></span>
                        <div>
                            <strong>Fotografia do responsável</strong>
                            <small>Documento privado</small>
                        </div>
                        <a href="{{ route('admin.store-applications.document', [$application, 'photo']) }}" target="_blank">Abrir</a>
                    </div>

                    <div class="doc-card">
                        <span class="doc-card__icon"><i class="bi bi-file-earmark-lock"></i></span>
                        <div>
                            <strong>Cópia do documento</strong>
                            <small>Documento privado</small>
                        </div>
                        <a href="{{ route('admin.store-applications.document', [$application, 'document']) }}" target="_blank">Abrir</a>
                    </div>
                </div>
            </x-dashboard.card>

            <x-dashboard.card title="Dados da loja">
                <div class="cell-title" style="margin-bottom:14px">
                    @if ($application->logo_path)
                        <img src="{{ asset($application->logo_path) }}" alt="" class="thumb thumb--lg">
                    @else
                        <span class="thumb thumb--lg thumb--placeholder"><i class="bi bi-shop"></i></span>
                    @endif
                    <span>
                        <strong>{{ $application->store_name }}</strong>
                        <small>{{ $application->category?->name }}</small>
                    </span>
                </div>

                <dl class="detail-list">
                    <div><dt>Descrição</dt><dd style="max-width:60%">{{ $application->store_description }}</dd></div>
                    <div><dt>Telefone</dt><dd>{{ $application->business_phone }}</dd></div>
                    <div><dt>Email comercial</dt><dd>{{ $application->business_email }}</dd></div>
                    <div><dt>Província</dt><dd>{{ $application->province }}</dd></div>
                    <div><dt>Município</dt><dd>{{ $application->municipality }}</dd></div>
                    <div><dt>Endereço</dt><dd>{{ $application->store_address }}</dd></div>
                    <div><dt>Termos aceites</dt><dd>{{ $application->terms_accepted ? 'Sim, em ' . $application->terms_accepted_at?->format('d/m/Y H:i') : 'Não' }}</dd></div>
                </dl>

                @if ($application->banner_path)
                    <div style="margin-top:14px">
                        <img src="{{ asset($application->banner_path) }}" alt="Banner" style="width:100%;max-height:190px;object-fit:cover;border-radius:10px;border:1px solid var(--dash-border)">
                    </div>
                @endif
            </x-dashboard.card>
        </div>

        <div class="stack">
            @if ($application->isPending())
                <x-dashboard.card title="Decisão">
                    <div class="stack" style="gap:14px">
                        <form method="POST" action="{{ route('admin.store-applications.approve', $application) }}">
                            @csrf
                            @method('PATCH')
                            <p class="cell-muted" style="margin-bottom:10px">Aprovar activa a loja e promove o utilizador a vendedor.</p>
                            <button class="dash-btn dash-btn--primary dash-btn--block" type="submit" onclick="return confirm('Aprovar esta loja?')">
                                <i class="bi bi-check2-circle"></i> Aprovar loja
                            </button>
                        </form>

                        <hr style="border:0;border-top:1px solid var(--dash-border);margin:2px 0">

                        <form method="POST" action="{{ route('admin.store-applications.reject', $application) }}">
                            @csrf
                            @method('PATCH')
                            <div class="form-field">
                                <label class="form-label">Motivo da rejeição <span>*</span></label>
                                <textarea class="form-textarea" name="rejection_reason" rows="4" required placeholder="Explica o que falta ou está incorrecto. O utilizador poderá corrigir e reenviar."></textarea>
                            </div>
                            <button class="dash-btn dash-btn--danger dash-btn--block" type="submit" style="margin-top:10px">
                                <i class="bi bi-x-circle"></i> Rejeitar pedido
                            </button>
                        </form>
                    </div>
                </x-dashboard.card>
            @else
                <x-dashboard.card title="Decisão registada">
                    <dl class="detail-list">
                        <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$application->status" /></dd></div>
                        <div><dt>Analisado por</dt><dd>{{ $application->reviewer?->name ?? '—' }}</dd></div>
                        <div><dt>Data</dt><dd>{{ $application->reviewed_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
                        @if ($application->rejection_reason)
                            <div><dt>Motivo</dt><dd>{{ $application->rejection_reason }}</dd></div>
                        @endif
                    </dl>

                    @if ($application->store)
                        <a href="{{ route('admin.stores.show', $application->store) }}" class="dash-btn dash-btn--outline dash-btn--sm" style="margin-top:12px">Ver loja</a>
                    @endif
                </x-dashboard.card>
            @endif

            <x-dashboard.card title="Histórico do utilizador">
                <dl class="detail-list">
                    <div><dt>Pedidos submetidos</dt><dd>{{ $application->user?->storeApplications()->count() ?? 0 }}</dd></div>
                    <div><dt>Conta criada em</dt><dd>{{ $application->user?->created_at?->format('d/m/Y') }}</dd></div>
                    <div><dt>Papel actual</dt><dd><x-dashboard.status-badge :status="$application->user?->role ?? 'customer'" /></dd></div>
                </dl>
            </x-dashboard.card>
        </div>
    </div>
@endsection
