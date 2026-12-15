{{-- Temporary app frame for P001 (top bar + sidebar like SDD 6.2.1.4 - 6.2.1.6) until the PM fills layouts/app.blade.php.
     When that layout is ready, change "@extends('account._base')" in each view to "@extends('layouts.app')". --}}
@php
    $parentName = session('demo.parent.fullName', 'Parent account');
    $nav = [
        ['Dashboard',            'account.dashboard',        'account.dashboard'],
        ['Child Profiles',       'account.children.index',   'account.children.*'],
        ['M-CHAT-R Screening',   'screening.index',          'screening.*'],
        ['Screening History',    'screening.history',        'screening.history'],
        ['Reminders',            'reporting.reminders',      'reporting.reminders*'],
        ['Communication Board',  'board.index',              'board.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EarlyConnect') - EarlyConnect</title>
    @include('account._styles')
    <style>
        .ec-top{background:var(--ec-card);border-bottom:1px solid var(--ec-line);height:56px}
        .ec-side{width:230px;background:#f1efe3;border-right:1px solid var(--ec-line);min-height:calc(100vh - 56px);display:flex;flex-direction:column;padding:1rem .75rem}
        .ec-link{display:block;padding:.6rem .8rem;border-radius:10px;font-size:.8rem;text-decoration:none;color:var(--ec-ink);margin-bottom:.25rem;background:none;border:0;width:100%;text-align:left}
        .ec-link:hover{background:#e8e6d8}
        .ec-link.active{background:var(--ec-green);font-weight:700}
        .ec-link.off{color:#a3ab9f;cursor:default}
        .ec-link.off:hover{background:none}
        .ec-avatar{width:32px;height:32px;border-radius:50%;background:#e9c9c4;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem}
        .ec-panel{background:var(--ec-card);border:1px solid var(--ec-line);border-radius:20px;box-shadow:0 4px 14px rgba(74,93,74,.07)}
        .ec-tree{position:fixed;left:0;bottom:0;width:130px;opacity:.9;pointer-events:none;z-index:0}
        main{position:relative;z-index:1}
        @media (max-width:767px){.ec-side{display:none}}
    </style>
</head>
<body>
<header class="ec-top d-flex align-items-center justify-content-between px-4">
    <a href="{{ route('account.dashboard') }}" class="ec-logo">@include('account._leaf') EarlyConnect</a>
    <a href="{{ route('account.profile.edit') }}" class="d-flex align-items-center gap-2 text-decoration-none">
        <span class="ec-avatar">{{ strtoupper(substr($parentName, 0, 1)) }}</span>
        <span style="line-height:1.1"><span style="font-size:.75rem;font-weight:700">{{ $parentName }}</span><br>
            <span style="font-size:.65rem;color:var(--ec-muted)">Parent</span></span>
    </a>
</header>

<div class="d-flex">
    <nav class="ec-side">
        @foreach ($nav as [$label, $routeName, $pattern])
            {{-- If the other module has not added its route yet, go to the placeholder page. --}}
            <a href="{{ Route::has($routeName) ? route($routeName) : route('account.soon', \Illuminate\Support\Str::slug($label)) }}"
               class="ec-link {{ request()->routeIs($pattern) ? 'active' : '' }}">{{ $label }}</a>
        @endforeach

        <div class="mt-auto pt-4" style="border-top:1px solid var(--ec-line)">
            <a href="{{ route('account.profile.edit') }}" class="ec-link {{ request()->routeIs('account.profile.*') ? 'active' : '' }}">Settings</a>
            <form method="POST" action="{{ route('account.logout') }}">
                @csrf
                <button type="submit" class="ec-link">Logout</button>
            </form>
        </div>
    </nav>

    <main class="flex-grow-1 p-4 p-md-5">
        @if (session('status'))
            <div class="ec-alert ok mb-4" style="text-transform:none">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="ec-alert err mb-4">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
