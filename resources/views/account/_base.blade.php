{{-- Temporary page frame for P001 until the PM fills layouts/app.blade.php.
     When that layout is ready, change "@extends('account._base')" in each view to "@extends('layouts.app')". --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EarlyConnect') - EarlyConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">EarlyConnect</a>
        <ul class="navbar-nav ms-auto align-items-center">
            @if (session('role') === 'parent')
                <li class="nav-item"><a class="nav-link" href="{{ route('account.dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('account.children.index') }}">My Children</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('account.profile.edit') }}">My Profile</a></li>
            @endif
            @if (session('role'))
                <li class="nav-item">
                    <form method="POST" action="{{ route('account.logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light ms-2">Log out</button>
                    </form>
                </li>
            @else
                <li class="nav-item"><a class="nav-link" href="{{ route('account.login') }}">Log in</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('account.register') }}">Register</a></li>
            @endif
        </ul>
    </div>
</nav>

<main class="container" style="max-width: 720px;">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
