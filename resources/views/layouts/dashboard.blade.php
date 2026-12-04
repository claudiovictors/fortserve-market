<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Fortserve Market') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/svg+xml">
    @stack('styles')

    @vite(['resources/js/app.js'])
</head>
<body class="dash-body" x-data="{ sidebar: false, profile: false }">
    <div class="dash-shell">
        @include('components.dashboard.sidebar')

        <div class="dash-main">
            @include('components.dashboard.header')

            <main class="dash-content">
                @if (session('success'))
                    <div class="dash-alert dash-alert--success" role="status">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="dash-alert dash-alert--error" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="dash-alert dash-alert--error" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            <strong>Corrige os seguintes campos:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <div class="dash-overlay" x-show="sidebar" x-cloak @click="sidebar = false"></div>

    @stack('scripts')
</body>
</html>
