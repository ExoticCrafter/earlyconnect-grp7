@extends('account._auth')

@section('title', 'Log in')

@section('content')
<h1 class="mb-1" style="font-size:2rem">Welcome Back!</h1>
<p class="mb-4" style="color:var(--ec-muted);font-size:.85rem">We're happy to see you again.</p>

{{-- Prototype: the fields are only for show. Either button just stores a role in the session. --}}
<form method="POST" action="{{ route('account.login.parent') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="text" id="email" name="email" class="form-control" placeholder="you@example.com" value="test@example.com">
    </div>
    <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" value="password">
    </div>

    <button type="submit" class="btn btn-ec w-100 mb-2">Login as Parent</button>
    <button type="submit" formaction="{{ route('account.login.admin') }}" class="btn btn-ec-outline w-100">Login as NGO Admin</button>
</form>

<p class="text-center mt-3 mb-1" style="font-size:.72rem;color:var(--ec-muted)">Prototype only: no password is checked.</p>
<p class="text-center mt-3 mb-0" style="font-size:.8rem">New to EarlyConnect?
    <a href="{{ route('account.register') }}" class="fw-bold">Create Account</a></p>
@endsection
