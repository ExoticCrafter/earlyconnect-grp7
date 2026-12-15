@extends('account._base')

@section('title', 'Dashboard')

@section('content')
<h1 style="font-size:2rem" class="mb-1">Welcome, {{ $parent['fullName'] }}</h1>
<p class="mb-4" style="color:var(--ec-muted);font-size:.85rem">This screening tool does not give a diagnosis.</p>

<div class="row g-3" style="max-width:900px">
    <div class="col-12 col-md-6">
        <div class="ec-panel p-4 h-100">
            <h2 class="h5">My children</h2>
            <p class="mb-3" style="font-size:.85rem">{{ $childCount }} child profile(s)</p>
            <a href="{{ route('account.children.index') }}" class="btn btn-ec btn-sm">View children</a>
            <a href="{{ route('account.children.create') }}" class="btn btn-ec-outline btn-sm">Add child</a>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="ec-panel p-4 h-100">
            <h2 class="h5">My profile</h2>
            <p class="mb-3" style="font-size:.85rem">{{ $parent['email'] }}</p>
            <a href="{{ route('account.profile.edit') }}" class="btn btn-ec btn-sm">Edit profile</a>
        </div>
    </div>

    {{-- Links to the other modules. They turn into real links when those modules add their routes. --}}
    @foreach ([
        ['screening.index', 'Screening', 'Start or continue an M-CHAT-R screening'],
        ['reporting.reminders', 'Reminders', 'Reminder settings'],
        ['board.index', 'Communication Board', 'Set up the symbol board'],
    ] as [$routeName, $label, $text])
        <div class="col-12 col-md-4">
            <div class="ec-panel p-4 h-100">
                <h2 class="h6">{{ $label }}</h2>
                <p class="mb-3" style="font-size:.8rem;color:var(--ec-muted)">{{ $text }}</p>
                <a href="{{ Route::has($routeName) ? route($routeName) : route('account.soon', \Illuminate\Support\Str::slug($label)) }}"
                   class="btn btn-ec-outline btn-sm">Open</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
