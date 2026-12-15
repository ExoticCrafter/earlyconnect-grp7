@extends('account._auth')

@section('title', 'Register')

@section('content')
<h1 class="mb-1" style="font-size:2rem">Create</h1>
<p class="mb-4" style="color:var(--ec-muted);font-size:.85rem">Join us on this journey</p>

<form method="POST" action="{{ route('account.register.store') }}" novalidate>
    @csrf

    <div class="mb-3">
        <input type="text" name="fullName" value="{{ old('fullName') }}" placeholder="Full Name"
               class="form-control @error('fullName') is-invalid @enderror" aria-label="Full name">
        @error('fullName') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
               class="form-control @error('email') is-invalid @enderror" aria-label="Email">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <input type="text" name="phoneNumber" value="{{ old('phoneNumber') }}" placeholder="Mobile Phone Number (e.g. 0123456789)"
               class="form-control @error('phoneNumber') is-invalid @enderror" aria-label="Mobile phone number">
        @error('phoneNumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <input type="password" name="password" placeholder="Password"
               class="form-control @error('password') is-invalid @enderror" aria-label="Password">
        <div class="form-text" style="font-size:.7rem">At least 8 characters, with a letter and a number.</div>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <input type="password" name="password_confirmation" placeholder="Confirm Password" class="form-control" aria-label="Confirm password">
    </div>

    <div class="form-check mb-4">
        <input type="checkbox" id="consentGiven" name="consentGiven" value="1"
               class="form-check-input @error('consentGiven') is-invalid @enderror" {{ old('consentGiven') ? 'checked' : '' }}>
        <label for="consentGiven" class="form-check-label" style="font-size:.75rem">
            I accept the privacy notice (PDPA) for the use of my family's data.
        </label>
        @error('consentGiven') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-ec w-100">Sign Up</button>
</form>

<p class="text-center mt-4 mb-0" style="font-size:.8rem">Already have an account?
    <a href="{{ route('account.login') }}" class="fw-bold">Log in</a></p>
@endsection
