<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Voluna</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600&family=Merriweather+Sans:wght@400;600;700&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/voluna.css') }}" rel="stylesheet">
</head>
<body>
    <div class="v-login-wrapper">
        <div class="v-login-card">
            <h1>VOLUNA</h1>
            <p class="v-login-subtitle">Masuk ke Dashboard Admin</p>

            @if ($errors->any())
                <div class="v-alert v-alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="v-label">Email</label>
                    <div class="v-search">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="form-control v-input" placeholder="admin@voluna.com" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="v-label">Password</label>
                    <input type="password" name="password" class="form-control v-input" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-v-primary w-100">Masuk</button>
            </form>

            <a href="{{ route('home') }}" class="v-login-back">&larr; Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>