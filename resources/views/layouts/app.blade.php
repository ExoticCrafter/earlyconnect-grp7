{{-- Shared layout for all modules (top bar + sidebar, like the SDD section 6 screens).

     How to use in a view:
         @extends('layouts.app')
         @section('title', 'Page name')
         @push('styles') <style> ...page-only CSS... </style> @endpush   (optional)
         @section('content') ...your page... @endsection
         @push('scripts') <script> ... </script> @endpush              (optional)

     Do not add your own <html>, <body>, top bar or sidebar. See docs/shared-layout.md.
     Full-screen pages (Board Child Mode) use layouts/child.blade.php, not this file. --}}
@php
    $role = session('role');
    $isAdmin = $role === 'admin';
    $userName = $isAdmin ? 'NGO Administrator' : session('demo.parent.fullName', 'Parent account');
    $userRole = $isAdmin ? 'Admin' : 'Parent';

    // [label, route name, active pattern, icon path]
    $parentNav = [
        ['Dashboard',           'account.dashboard',      'account.dashboard',     'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        ['Child Profiles',      'account.children.index', 'account.children.*',    'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0'],
        ['M-CHAT-R Screening',  'screening.index',        'screening.index',       'M9 4h6v3H9zM6 6h12v15H6zM9 12h6M9 16h4'],
        ['Screening History',   'screening.history',      'screening.history',     'M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5M12 7v5l3 3'],
        ['Reminders',           'reporting.reminders',    'reporting.reminders*',  'M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21h4'],
        ['Communication Board', 'board.index',            'board.*',               'M4 5h16v11H8l-4 4zM8 9h8M8 12h5'],
    ];
    $adminNav = [
        ['NGO Dashboard',       'reporting.dashboard',    'reporting.dashboard',   'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        ['Screening Records',   'reporting.records',      'reporting.records',     'M9 4h6v3H9zM6 6h12v15H6zM9 12h6M9 16h4'],
        ['Therapist Follow-ups', 'reporting.follow-ups.index', 'reporting.follow-ups.*', 'M8 3v3m8-3v3M4 9h16M5 5h14v15H5zM8 13h3m-3 3h7'],
    ];
    $nav = $isAdmin ? $adminNav : $parentNav;
    $home = $isAdmin ? (Route::has('reporting.dashboard') ? route('reporting.dashboard') : url('/')) : route('account.dashboard');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EarlyConnect') - EarlyConnect</title>
    @include('layouts.partials.styles')
    <style>
        .ec-top{background:var(--ec-card);border-bottom:1px solid var(--ec-line);height:56px;position:sticky;top:0;z-index:10}
        .ec-side{width:230px;flex:0 0 230px;background:#f1efe3;border-right:1px solid var(--ec-line);position:sticky;top:56px;align-self:flex-start;height:calc(100vh - 56px);overflow-y:auto;display:flex;flex-direction:column;padding:1rem .75rem}
        .ec-link{display:flex;align-items:center;gap:.65rem;padding:.6rem .8rem;border-radius:10px;font-size:.8rem;text-decoration:none;color:var(--ec-ink);margin-bottom:.25rem;background:none;border:0;width:100%;text-align:left;font-family:inherit}
        .ec-link:hover{background:#e8e6d8}
        .ec-link.active{background:var(--ec-green);font-weight:700}
        .ec-link svg{width:16px;height:16px;flex:0 0 16px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
        .ec-avatar{width:32px;height:32px;border-radius:50%;background:#e9c9c4;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem}
        .ec-panel{background:var(--ec-card);border:1px solid var(--ec-line);border-radius:20px;box-shadow:0 4px 14px rgba(74,93,74,.07)}
        .ec-main{flex:1 1 auto;min-width:0;padding:2rem 2.5rem;position:relative;z-index:1}
        .ec-deco{position:fixed;left:230px;width:calc(100% - 230px);bottom:0;height:240px;z-index:0;pointer-events:none}
        .ec-sun{position:fixed;top:78px;right:48px;z-index:0;pointer-events:none}
        @media (max-width:767px){.ec-side{display:none}.ec-main{padding:1.25rem}.ec-deco{left:0;width:100%}}
    </style>
    @stack('styles')
</head>
<body>
<header class="ec-top d-flex align-items-center justify-content-between px-4">
    <a href="{{ $home }}" class="ec-logo">@include('layouts.partials.leaf') EarlyConnect</a>
    <span class="d-flex align-items-center gap-2">
        <span class="ec-avatar">{{ strtoupper(substr($userName, 0, 1)) }}</span>
        <span style="line-height:1.1"><span style="font-size:.75rem;font-weight:700">{{ $userName }}</span><br>
            <span style="font-size:.65rem;color:var(--ec-muted)">{{ $userRole }}</span></span>
    </span>
</header>

@include('layouts.partials.deco')
<div class="d-flex">
    <nav class="ec-side">
        @foreach ($nav as [$label, $routeName, $pattern, $icon])
            {{-- If a module has not added its route yet, the link goes to the "Coming soon" page. --}}
            <a href="{{ Route::has($routeName) ? route($routeName) : route('account.soon', \Illuminate\Support\Str::slug($label)) }}"
               class="ec-link {{ request()->routeIs($pattern) ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>{{ $label }}
            </a>
        @endforeach

        <div class="mt-auto pt-3" style="border-top:1px solid var(--ec-line)">
            @unless ($isAdmin)
                <a href="{{ route('account.profile.edit') }}" class="ec-link {{ request()->routeIs('account.profile.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1"/></svg>Settings
                </a>
            @endunless
            <form method="POST" action="{{ route('account.logout') }}">
                @csrf
                <button type="submit" class="ec-link">
                    <svg viewBox="0 0 24 24"><path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/></svg>Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="ec-main">
        @if (session('status'))
            <div class="ec-alert ok mb-4" style="text-transform:none">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="ec-alert err mb-4">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
