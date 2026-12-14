@extends('account._base')

@section('title', 'Dashboard')

@section('content')
<h1 class="h4 mb-1">Welcome, {{ $parent['fullName'] }}</h1>
<p class="text-muted">This screening tool does not give a diagnosis.</p>

<div class="row g-3">
    <div class="col-12 col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6">My children</h2>
                <p class="mb-2">{{ $childCount }} child profile(s)</p>
                <a href="{{ route('account.children.index') }}" class="btn btn-primary btn-sm">View children</a>
                <a href="{{ route('account.children.create') }}" class="btn btn-outline-primary btn-sm">Add child</a>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6">My profile</h2>
                <p class="mb-2">{{ $parent['email'] }}</p>
                <a href="{{ route('account.profile.edit') }}" class="btn btn-primary btn-sm">Edit profile</a>
            </div>
        </div>
    </div>

    {{-- Links to the other modules. They turn into real links when those modules add their routes. --}}
    @foreach ([
        ['screening.index', 'Screening', 'Start or continue an M-CHAT-R screening'],
        ['reporting.reminders', 'Reminders', 'Reminder settings'],
        ['board.index', 'Communication Board', 'Set up the symbol board'],
    ] as [$routeName, $label, $text])
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6">{{ $label }}</h2>
                    <p class="mb-2 text-muted">{{ $text }}</p>
                    @if (Route::has($routeName))
                        <a href="{{ route($routeName) }}" class="btn btn-outline-primary btn-sm">Open</a>
                    @else
                        <button type="button" class="btn btn-outline-secondary btn-sm" disabled>Coming soon</button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
