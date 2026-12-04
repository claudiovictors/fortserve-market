<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Início') — {{ config('app.name') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/svg+xml">
    @stack('styles')

    <script defer src="{{ asset('assets/js/alpine.min.js') }}"></script>
</head>
<body class="@yield('body-class')">
    @include('components._navbar')

    @if (session('success') || session('error'))
        <div class="container" style="margin-top:16px">
            <div style="padding:12px 16px;border-radius:10px;font-size:.9rem;font-weight:600;
                {{ session('success') ? 'background:#E8F6EE;color:#1E7A45;border:1px solid #C9EBD7' : 'background:#FDECEC;color:#A83232;border:1px solid #F6CFCF' }}">
                {{ session('success') ?? session('error') }}
            </div>
        </div>
    @endif

    @yield('content')

    @include('components._footer')

    <script>
        // Lista de desejos — funciona em qualquer página pública
        document.addEventListener('click', async function (event) {
            const btn = event.target.closest('[data-wish-url]');
            if (!btn) return;

            event.preventDefault();

            try {
                const response = await fetch(btn.dataset.wishUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) throw new Error('Falha ao actualizar favoritos');

                const data = await response.json();
                const on = data.favorited;

                btn.classList.toggle('is-active', on);
                btn.setAttribute('aria-pressed', on ? 'true' : 'false');

                const icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.toggle('bi-heart', !on);
                    icon.classList.toggle('bi-heart-fill', on);
                }
            } catch (error) {
                window.location.href = '{{ route('login') }}';
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
