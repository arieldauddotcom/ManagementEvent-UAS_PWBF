<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Manajemen Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-select::picker-icon {
            display: none;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">Manajemen Event</a>

        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('event.index') }}">Event</a>
            </li>

            @auth
                @if (auth()->user()->isAdmin())
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.kategori.index') }}">Kelola Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.event.index') }}">Kelola Event</a></li>
                
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('registrasi.riwayat') }}">Riwayat Saya</a></li>
                @endif

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profil.edit') }}">Profil</a>
                </li>
            @endauth
        </ul>

        <div class="d-flex align-items-center gap-3">
            @auth
                <a href="{{ route('profil.edit') }}" class="text-white text-decoration-none">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </a>
                <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a href="/login" class="btn btn-outline-light btn-sm">Login</a>
                <a href="/register" class="btn btn-primary btn-sm">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container">
    @if (session('sukses'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('isi')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>