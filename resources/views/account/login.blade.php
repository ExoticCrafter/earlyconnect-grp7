@extends('account._base')

@section('title', 'Log in')

@section('content')
<div class="card shadow-sm">
    <div class="card-body text-center">
        <h1 class="h4 mb-2">Log in</h1>
        <p class="text-muted">Prototype only: choose a role to continue. No password is needed.</p>

        <div class="d-grid gap-2 col-8 mx-auto my-4">
            <form method="POST" action="{{ route('account.login.parent') }}">
                @csrf
                <button type="submit" class="btn btn-primary w-100">Enter as Parent</button>
            </form>
            <form method="POST" action="{{ route('account.login.admin') }}">
                @csrf
                <button type="submit" class="btn btn-outline-primary w-100">Enter as Admin</button>
            </form>
        </div>

        <p class="mb-0">New parent? <a href="{{ route('account.register') }}">Create an account</a></p>
    </div>
</div>
@endsection
