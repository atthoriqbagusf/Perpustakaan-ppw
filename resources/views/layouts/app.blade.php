<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', config('app.name'))</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand fw-semibold" href="{{ url('/') }}">{{ config('app.name') }}</a>
                    @auth
                <div class="d-flex align-items-center gap-2 text-white">
                    @if (auth()->user()->avatar)
                    <img src="{{ auth()->user()->avatar }}" class="rounded-circle" width="32"
                    height="32" alt="avatar" referrerpolicy="no-referrer">
                    @endif
                    <span class="small">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="ms-2">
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
