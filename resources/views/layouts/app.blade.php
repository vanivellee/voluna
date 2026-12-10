<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - Voluna</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600&family=Merriweather+Sans:wght@400;600;700&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/voluna.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="v-navbar">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="{{ route('home') }}" class="v-brand">
                <span class="v-brand-mark">V</span>
                VOLUNA
            </a>

            <div class="d-flex align-items-center gap-4">
                <a href="{{ route('home') }}" class="v-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('activities.index') }}" class="v-nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}">Daftar Kegiatan</a>
                <a href="{{ route('login') }}" class="btn btn-v-outline-dark">Login Admin</a>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-white border-top py-4" style="border-color: var(--v-border) !important;">
        <div class="container text-center" style="font-family: var(--font-ui); font-size: .85rem; font-weight: 600;">
            &copy; {{ date('Y') }} Voluna
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>