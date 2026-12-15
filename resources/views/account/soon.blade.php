@extends('account._base')

@section('title', $page)

@section('content')
<h1 style="font-size:2rem" class="mb-1">{{ $page }}</h1>
<div class="ec-panel text-center p-5 mt-4" style="max-width:600px">
    <h2 class="h4">Coming soon</h2>
    <p style="font-size:.85rem;color:var(--ec-muted)">This page belongs to another module and is not connected yet.</p>
    <a href="{{ route('account.dashboard') }}" class="btn btn-ec">Back to Dashboard</a>
</div>
@endsection
