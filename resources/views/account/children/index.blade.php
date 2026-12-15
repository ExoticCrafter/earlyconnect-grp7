@extends('layouts.app')

@section('title', 'My Children')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4" style="max-width:900px">
    <div>
        <h1 style="font-size:2rem" class="mb-1">My Children</h1>
        <p class="mb-0" style="color:var(--ec-muted);font-size:.85rem">Manage your children's profiles in one place.</p>
    </div>
    @if (count($children) > 0)
        <a href="{{ route('account.children.create') }}" class="btn btn-ec">+ Add Child Profile</a>
    @endif
</div>

@if (count($children) === 0)
    {{-- Empty state (SDD 6.2.1.4) --}}
    <div class="ec-panel text-center p-5" style="max-width:900px">
        <svg width="150" height="90" viewBox="0 0 150 90" aria-hidden="true" class="mb-3">
            <rect width="150" height="90" rx="6" fill="#efeadb"/>
            <circle cx="50" cy="38" r="10" fill="#8a5a44"/><rect x="38" y="48" width="24" height="30" rx="10" fill="#b9d7c8"/>
            <circle cx="100" cy="36" r="10" fill="#a9684a"/><rect x="88" y="46" width="24" height="32" rx="10" fill="#cfe0ea"/>
            <circle cx="75" cy="55" r="8" fill="#c58b6a"/><rect x="66" y="63" width="18" height="18" rx="7" fill="#f0e2c0"/>
        </svg>
        <h2 class="h4">No Child Profiles Yet</h2>
        <p class="mx-auto" style="max-width:340px;font-size:.8rem;color:var(--ec-muted)">You haven't added any child profiles yet. Add your child's information to get started with EarlyConnect.</p>
        <a href="{{ route('account.children.create') }}" class="btn btn-ec mt-2">+ Add Child Profile</a>
    </div>
@else
    <p style="font-size:.75rem;font-weight:700">{{ count($children) }} child {{ count($children) === 1 ? 'profile' : 'profiles' }}</p>
    <div class="row g-3" style="max-width:900px">
        @foreach ($children as $child)
            <div class="col-12 col-md-6">
                <div class="ec-panel p-4">
                    <div class="d-flex align-items-center gap-3 pb-3 mb-3" style="border-bottom:1px solid var(--ec-line)">
                        <span class="ec-avatar" style="width:42px;height:42px;border-radius:10px;background:{{ $child['gender'] === 'Female' ? '#f3dcdc' : '#dbe6f0' }}">{{ strtoupper(substr($child['fullName'], 0, 1)) }}</span>
                        <span class="fw-bold">{{ $child['fullName'] }}</span>
                    </div>
                    <div class="row mb-3" style="font-size:.85rem">
                        <div class="col-5"><div style="font-size:.65rem;color:var(--ec-muted)">Gender</div>{{ $child['gender'] }}</div>
                        <div class="col-7"><div style="font-size:.65rem;color:var(--ec-muted)">Date of Birth</div>{{ \Carbon\Carbon::parse($child['dateOfBirth'])->format('j F Y') }}</div>
                    </div>
                    @if (!empty($child['myKidNumber']))
                        <div class="mb-3" style="font-size:.85rem"><div style="font-size:.65rem;color:var(--ec-muted)">MyKid No.</div>{{ $child['myKidNumber'] }}</div>
                    @endif
                    <div class="d-flex gap-2">
                        <a href="{{ route('account.children.edit', $child['childID']) }}" class="btn btn-ec-outline btn-sm flex-fill">Edit</a>
                        <form method="POST" action="{{ route('account.children.destroy', $child['childID']) }}" class="flex-fill"
                              onsubmit="return confirm('Delete {{ addslashes($child['fullName']) }}\'s profile? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ec-outline btn-sm w-100" style="color:#a2362c">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
