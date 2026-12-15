@extends('account._base')

@section('title', 'Register')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h1 class="h4 mb-3">Create a parent account</h1>

        <form method="POST" action="{{ route('account.register.store') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="fullName" class="form-label">Full name</label>
                <input type="text" id="fullName" name="fullName" value="{{ old('fullName') }}"
                       class="form-control @error('fullName') is-invalid @enderror">
                @error('fullName') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="phoneNumber" class="form-label">Mobile phone number</label>
                <input type="text" id="phoneNumber" name="phoneNumber" value="{{ old('phoneNumber') }}"
                       placeholder="0123456789" class="form-control @error('phoneNumber') is-invalid @enderror">
                @error('phoneNumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror">
                <div class="form-text">At least 8 characters, with a letter and a number.</div>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" id="consentGiven" name="consentGiven" value="1"
                       class="form-check-input @error('consentGiven') is-invalid @enderror"
                       {{ old('consentGiven') ? 'checked' : '' }}>
                <label for="consentGiven" class="form-check-label">
                    I accept the privacy notice (PDPA) for the use of my family's data.
                </label>
                @error('consentGiven') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Register</button>
            <a href="{{ route('account.login') }}" class="btn btn-link">I already have an account</a>
        </form>
    </div>
</div>
@endsection
