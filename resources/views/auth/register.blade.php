@extends('layouts.guest')

@section('title', 'Criar conta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
@endpush

@section('content')
    <section class="auth-page" aria-label="Criar conta">
        <div class="auth-page__header">
            <a href="{{ route('home.index') }}" aria-label="Página inicial">
                <img src="{{ asset('assets/images/favicon.png') }}" alt="{{ config('app.name', 'Logo') }}" class="auth-page__logo">
            </a>
        </div>

        <div class="auth-card">
            <h1 class="auth-card__title">Criar conta</h1>
            <p class="auth-card__subtitle">
                Apenas o seu e-mail e uma senha são necessários para começar a comprar.
            </p>

            <form method="POST" action="{{ route('register.index') }}" data-auth-form novalidate>
                @csrf

                <div class="auth-field">
                    <label for="register-name" class="auth-sr-only">Nome completo</label>
                    <input
                        id="register-name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Nome completo"
                        class="auth-input @error('name') is-invalid @enderror"
                    >
                    @error('name')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="register-email" class="auth-sr-only">Endereço de e-mail</label>
                    <input
                        id="register-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="Endereço de e-mail"
                        class="auth-input @error('email') is-invalid @enderror"
                    >
                    @error('email')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="register-password" class="auth-sr-only">Senha</label>
                    <div class="auth-password-wrap">
                        <input
                            id="register-password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Senha"
                            class="auth-input @error('password') is-invalid @enderror"
                        >
                        <button
                            type="button"
                            class="auth-password-toggle"
                            data-toggle-password="register-password"
                            aria-label="Mostrar ou ocultar senha"
                        >
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="register-password-confirmation" class="auth-sr-only">Confirmar senha</label>
                    <div class="auth-password-wrap">
                        <input
                            id="register-password-confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Confirmar senha"
                            class="auth-input"
                        >
                        <button
                            type="button"
                            class="auth-password-toggle"
                            data-toggle-password="register-password-confirmation"
                            aria-label="Mostrar ou ocultar confirmação de senha"
                        >
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-auth-primary" data-auth-submit>
                    Continuar
                </button>
            </form>

            @if (Route::has('login.index'))
                <p class="auth-switch">
                    Já tem uma conta?
                    <a href="{{ route('login.index') }}" class="auth-link">Entrar</a>
                </p>
            @endif

            <div class="auth-divider">
                <span>OU</span>
            </div>

            <div class="auth-social-list">
                {{-- Google SVG --}}
                <a href="{{ url('auth/google') }}" class="btn-auth-social">
                    <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.54-1.14 2.85-2.4 3.72v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.22z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                    </svg>
                    <span>Continuar com o Google</span>
                </a>

                {{-- Telefone SVG --}}
                <a href="{{ url('auth/phone') }}" class="btn-auth-social">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0B2545" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                        <line x1="12" y1="18" x2="12.01" y2="18"></line>
                    </svg>
                    <span>Continuar com o telefone</span>
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/auth.js') }}"></script>
@endpush