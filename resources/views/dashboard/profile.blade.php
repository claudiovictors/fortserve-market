@extends('layouts.dashboard')

@section('title', 'Perfil')

@section('content')
    <x-dashboard.page-head title="Perfil" subtitle="Actualiza a informação pessoal associada à tua conta.">
        <x-slot:actions>
            <a href="{{ route('settings.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-gear"></i> Definições
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    @session('status')
        <div class="dash-alert dash-alert--success">
            <i class="bi bi-check-circle-fill"></i>
            <span>Perfil actualizado com sucesso.</span>
        </div>
    @endsession

    <div class="grid-2--wide grid-2">
        <x-dashboard.card title="Dados pessoais" subtitle="Informação usada nas tuas encomendas e comunicações.">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-grid">
                    <div class="form-field form-field--full">
                        <label class="form-label" for="name">Nome completo <span>*</span></label>
                        <input class="form-input" id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="255">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="email">Email <span>*</span></label>
                        <input class="form-input" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255">
                        @error('email')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="phone">Telefone</label>
                        <input class="form-input" id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+244 9XX XXX XXX" maxlength="30">
                        @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="dash-btn dash-btn--primary">
                        <i class="bi bi-check2"></i> Guardar alterações
                    </button>
                </div>
            </form>
        </x-dashboard.card>

        <div class="stack">
            <x-dashboard.card title="Resumo da conta">
                <dl class="detail-list">
                    <div><dt>Papel</dt><dd><x-dashboard.status-badge :status="$user->role" /></dd></div>
                    <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$user->status" :label="$user->status === 'active' ? 'Activo' : 'Suspenso'" /></dd></div>
                    <div><dt>Registado em</dt><dd>{{ $user->created_at->format('d/m/Y') }}</dd></div>
                    <div><dt>Último acesso</dt><dd>{{ $user->last_login_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
                </dl>
            </x-dashboard.card>

            <x-dashboard.card title="Segurança" subtitle="Palavra-passe e sessão">
                <p class="cell-muted">
                    Altera a tua palavra-passe periodicamente e termina sessão em dispositivos partilhados.
                </p>
                <div class="form-actions">
                    <a href="{{ route('settings.index') }}" class="dash-btn dash-btn--outline dash-btn--block">
                        <i class="bi bi-shield-lock"></i> Gerir segurança
                    </a>
                </div>
            </x-dashboard.card>
        </div>
    </div>
@endsection
