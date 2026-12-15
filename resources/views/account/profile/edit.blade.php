@extends('account._base')

@section('title', 'My Profile')

@section('content')
<h1 style="font-size:2rem" class="mb-1">My Profile</h1>
<p class="mb-4" style="color:var(--ec-muted);font-size:.85rem">Keep your contact details up to date.</p>

<div class="ec-panel p-4" style="max-width:520px">
    <h2 class="h5 mb-3">Parent information</h2>

    <form method="POST" action="{{ route('account.profile.update') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="fullName" class="form-label">Full Name</label>
            <input type="text" id="fullName" name="fullName" value="{{ old('fullName', $parent['fullName']) }}"
                   class="form-control @error('fullName') is-invalid @enderror">
            @error('fullName') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email (cannot be changed)</label>
            <input type="email" id="email" value="{{ $parent['email'] }}" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label for="phoneNumber" class="form-label">Mobile Phone Number</label>
            <input type="text" id="phoneNumber" name="phoneNumber" value="{{ old('phoneNumber', $parent['phoneNumber']) }}"
                   class="form-control @error('phoneNumber') is-invalid @enderror">
            @error('phoneNumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <hr style="border-color:var(--ec-line)">
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('account.dashboard') }}" class="btn btn-ec-outline">Cancel</a>
            <button type="submit" class="btn btn-ec">Save Changes</button>
        </div>
    </form>
</div>
@endsection
