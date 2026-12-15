{{-- Frame for Login and Register (split screen like SDD 6.2.1.1 - 6.2.1.3). --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EarlyConnect') - EarlyConnect</title>
    @include('layouts.partials.styles')
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">
        <div class="col-lg-6 d-none d-lg-block" style="position:relative">
            <div style="position:absolute;inset:0">@include('account._scene')</div>
        </div>
        <div class="col-12 col-lg-6 d-flex align-items-center justify-content-center py-5">
            <div style="width:100%;max-width:400px;padding:0 1.25rem">
                @if (session('status'))
                    <div class="ec-alert ok mb-4">{{ session('status') }}</div>
                @endif
                @if (session('error'))
                    <div class="ec-alert err mb-4">{{ session('error') }}</div>
                @endif

                <a href="{{ url('/') }}" class="ec-logo mb-5">@include('layouts.partials.leaf') EarlyConnect</a>

                @yield('content')

                <p class="text-center mt-5 mb-0" style="font-size:.7rem;color:var(--ec-muted)">A little space for your everyday.</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
