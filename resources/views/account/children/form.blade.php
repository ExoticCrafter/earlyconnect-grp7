@extends('account._base')

@section('title', $child !== null ? 'Edit child' : 'Add child')

@section('content')
@php($editing = $child !== null)
<div class="card shadow-sm">
    <div class="card-body">
        <h1 class="h4 mb-3">{{ $editing ? 'Edit child profile' : 'Add a child' }}</h1>

        <form method="POST"
              action="{{ $editing ? route('account.children.update', $child['childID']) : route('account.children.store') }}"
              novalidate>
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="mb-3">
                <label for="fullName" class="form-label">Child's full name</label>
                <input type="text" id="fullName" name="fullName"
                       value="{{ old('fullName', $child['fullName'] ?? '') }}"
                       class="form-control @error('fullName') is-invalid @enderror">
                @error('fullName') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="gender" class="form-label">Gender</label>
                <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                    <option value="">Choose...</option>
                    @foreach (['Male', 'Female'] as $option)
                        <option value="{{ $option }}" @selected(old('gender', $child['gender'] ?? '') === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="dateOfBirth" class="form-label">Date of birth</label>
                <input type="date" id="dateOfBirth" name="dateOfBirth"
                       value="{{ old('dateOfBirth', $child['dateOfBirth'] ?? '') }}"
                       class="form-control @error('dateOfBirth') is-invalid @enderror">
                @error('dateOfBirth') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Add child' }}</button>
            <a href="{{ route('account.children.index') }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
</div>
@endsection
