@extends('layouts.app')

@section('title', $child !== null ? 'Edit Child Profile' : 'Add Child Profile')

@section('content')
@php($editing = $child !== null)
<a href="{{ route('account.children.index') }}" class="d-inline-block mb-3 text-decoration-none" style="font-size:.75rem">&larr; Back to My Children</a>
<h1 style="font-size:2rem" class="mb-1">{{ $editing ? 'Edit Child Profile' : 'Add Child Profile' }}</h1>
<p class="mb-4" style="color:var(--ec-muted);font-size:.85rem">{{ $editing ? 'Update your child\'s details.' : 'Tell us a little about your child.' }}</p>

<div class="ec-panel p-4" style="max-width:520px">
    <h2 class="h5 mb-0">Child information</h2>
    <p style="font-size:.7rem;color:var(--ec-muted)">All fields are required except MyKid number.</p>

    <form method="POST"
          action="{{ $editing ? route('account.children.update', $child['childID']) : route('account.children.store') }}" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="mb-3">
            <label for="fullName" class="form-label">Child's Name</label>
            <input type="text" id="fullName" name="fullName" placeholder="Enter your child's full name"
                   value="{{ old('fullName', $child['fullName'] ?? '') }}"
                   class="form-control @error('fullName') is-invalid @enderror">
            @error('fullName') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="dateOfBirth" class="form-label">Date of Birth</label>
            <input type="date" id="dateOfBirth" name="dateOfBirth"
                   value="{{ old('dateOfBirth', $child['dateOfBirth'] ?? '') }}"
                   class="form-control @error('dateOfBirth') is-invalid @enderror">
            @error('dateOfBirth') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                <option value="">Select gender</option>
                @foreach (['Male', 'Female'] as $option)
                    <option value="{{ $option }}" @selected(old('gender', $child['gender'] ?? '') === $option)>{{ $option }}</option>
                @endforeach
            </select>
            @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="myKidNumber" class="form-label">MyKid / IC Number <span class="fw-normal" style="color:var(--ec-muted)">(optional)</span></label>
            <input type="text" id="myKidNumber" name="myKidNumber" placeholder="e.g. 230312-01-1234"
                   value="{{ old('myKidNumber', $child['myKidNumber'] ?? '') }}"
                   class="form-control @error('myKidNumber') is-invalid @enderror">
            @error('myKidNumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <hr style="border-color:var(--ec-line)">
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('account.children.index') }}" class="btn btn-ec-outline">Cancel</a>
            <button type="submit" class="btn btn-ec">Save Child Profile</button>
        </div>
    </form>
</div>
@endsection
