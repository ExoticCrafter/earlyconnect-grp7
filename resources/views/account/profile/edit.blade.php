@extends('account._base')

@section('title', 'My Profile')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h1 class="h4 mb-3">My profile</h1>

        <form method="POST" action="{{ route('account.profile.update') }}" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="fullName" class="form-label">Full name</label>
                <input type="text" id="fullName" name="fullName"
                       value="{{ old('fullName', $parent['fullName']) }}"
                       class="form-control @error('fullName') is-invalid @enderror">
                @error('fullName') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email (cannot be changed)</label>
                <input type="email" id="email" value="{{ $parent['email'] }}" class="form-control" readonly>
            </div>

            <div class="mb-3">
                <label for="phoneNumber" class="form-label">Mobile phone number</label>
                <input type="text" id="phoneNumber" name="phoneNumber"
                       value="{{ old('phoneNumber', $parent['phoneNumber']) }}"
                       class="form-control @error('phoneNumber') is-invalid @enderror">
                @error('phoneNumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="{{ route('account.children.index') }}" class="btn btn-link">Back</a>
        </form>
    </div>
</div>
@endsection
