@extends('layouts.dashboard')

@section('title', 'Definições da conta')

@section('content')
    <x-dashboard.page-head title="Definições da conta" subtitle="Actualiza os teus dados pessoais e a segurança da conta." />

    @session('status')
        <div class="dash-alert dash-alert--success">
            <i class="bi bi-check-circle-fill"></i>
            <span>Dados actualizados com sucesso.</span>
        </div>
    @endsession

    <div class="grid-2--wide grid-2">
        <div class="stack">
            <x-dashboard.card title="Dados pessoais" subtitle="Informação usada nas tuas encomendas.">
                <dl class="detail-list">
                    <div><dt>Nome</dt><dd>{{ $user->name }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                    <div><dt>Telefone</dt><dd>{{ $user->phone ?: '—' }}</dd></div>
                </dl>

                <div class="form-actions">
                    <a href="{{ route('profile.edit') }}" class="dash-btn dash-btn--outline">
                        <i class="bi bi-person"></i> Editar perfil
                    </a>
                </div>
            </x-dashboard.card>

            <x-dashboard.card title="Palavra-passe" subtitle="Usa uma palavra-passe forte e única.">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-field">
                        <label class="form-label" for="current_password">Palavra-passe actual <span>*</span></label>
                        <input class="form-input" id="current_password" type="password" name="current_password" autocomplete="current-password" required>
                        @error('current_password', 'updatePassword')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="password">Nova palavra-passe <span>*</span></label>
                        <input class="form-input" id="password" type="password" name="password" autocomplete="new-password" required>
                        @error('password', 'updatePassword')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="password_confirmation">Confirmar nova palavra-passe <span>*</span></label>
                        <input class="form-input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="dash-btn dash-btn--dark">Actualizar palavra-passe</button>
                    </div>
                </form>
            </x-dashboard.card>
        </div>

        <div class="stack">
            <x-dashboard.card title="Resumo da conta">
                <dl class="detail-list">
                    <div><dt>Papel</dt><dd><x-dashboard.status-badge :status="$user->role" /></dd></div>
                    <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$user->status" :label="$user->status === 'active' ? 'Activo' : 'Suspenso'" /></dd></div>
                    <div><dt>Registado em</dt><dd>{{ $user->created_at->format('d/m/Y') }}</dd></div>
                    <div><dt>Último acesso</dt><dd>{{ $user->last_login_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
                </dl>
            </x-dashboard.card>

            <x-dashboard.card title="Eliminar conta" subtitle="Esta acção é permanente.">
                <p class="cell-muted" style="margin-bottom:12px">
                    Ao eliminar a conta, perdes o acesso ao histórico de compras, favoritos e loja.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Tens a certeza que queres eliminar a tua conta?')">
                    @csrf
                    @method('DELETE')

                    <div class="form-field">
                        <label class="form-label" for="delete_password">Confirma com a palavra-passe <span>*</span></label>
                        <input class="form-input" id="delete_password" type="password" name="password" required>
                        @error('password', 'userDeletion')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="dash-btn dash-btn--danger">
                        <i class="bi bi-trash3"></i> Eliminar a minha conta
                    </button>
                </form>
            </x-dashboard.card>
        </div>
    </div>
@endsection
