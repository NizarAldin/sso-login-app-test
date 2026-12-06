<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ url('/') }}">{{ config('app.name') }}</a>
            @auth
                @php
                    $isAdmin = auth()->user()->isAdmin();
                    $belumDibaca = $isAdmin ? auth()->user()->unreadNotifications()->count() : 0;
                @endphp
                <div class="d-flex align-items-center gap-2 text-white">
                    {{-- Tugas 4: tombol "Tandai semua dibaca" + badge, hanya untuk admin --}}
                    @if ($isAdmin)
                        <form action="{{ route('notifikasi.baca') }}" method="POST" class="m-0">
                            @csrf
                            <button class="btn btn-sm btn-warning d-flex align-items-center gap-2" @disabled($belumDibaca === 0)>
                                Tandai semua dibaca
                                <span class="badge rounded-pill {{ $belumDibaca > 0 ? 'bg-danger' : 'bg-secondary' }}">{{ $belumDibaca }}</span>
                            </button>
                        </form>
                    @endif

                    @if (auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" class="rounded-circle" width="32"
                             height="32" alt="avatar" referrerpolicy="no-referrer">
                    @endif
                    <span class="small">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="ms-2 m-0">
                        @csrf
                        <button class="btn btn-sm btn-light">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
