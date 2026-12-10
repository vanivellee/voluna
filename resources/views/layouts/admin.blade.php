<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Voluna</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600&family=Merriweather+Sans:wght@400;600;700&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/voluna.css') }}" rel="stylesheet">
</head>
<body>
    <aside class="v-sidebar">
        <a href="{{ route('admin.activities.index') }}" class="v-sidebar-brand">VOLUNA Admin</a>

        <nav>
            <a href="{{ route('admin.activities.index') }}" class="v-side-link {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i> Kelola Kegiatan
            </a>
            <a href="{{ route('home') }}" target="_blank" class="v-side-link">
                <i class="bi bi-globe"></i> Lihat Website
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="v-side-link mb-0">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </aside>

    <div class="v-admin-main">
        <header class="v-admin-header">
            <h1>@yield('page_title', 'Dashboard')</h1>
            <span class="v-greeting">Halo, {{ auth()->user()->name }}</span>
        </header>

        <main class="v-admin-content">
            @if (session('success'))
                <div class="v-alert v-alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>