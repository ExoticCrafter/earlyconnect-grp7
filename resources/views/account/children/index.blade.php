@extends('account._base')

@section('title', 'My Children')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">My children</h1>
    <a href="{{ route('account.children.create') }}" class="btn btn-primary">Add child</a>
</div>

@if (count($children) === 0)
    <div class="alert alert-info">You have not added a child yet.</div>
@else
    <div class="list-group shadow-sm">
        @foreach ($children as $child)
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $child['fullName'] }}</strong><br>
                    <small class="text-muted">{{ $child['gender'] }} &middot; born {{ $child['dateOfBirth'] }}</small>
                </div>
                <a href="{{ route('account.children.edit', $child['childID']) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            </div>
        @endforeach
    </div>
@endif
@endsection
