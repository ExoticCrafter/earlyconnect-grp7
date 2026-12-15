@extends('layouts.app')

@section('title', 'Screening History')

@section('content')
<div style="max-width: 960px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-family: Georgia, serif; font-size: 1.85rem; margin-bottom: 4px;">Screening History</h2>
            <p class="small mb-0" style="color: var(--ec-muted);">Autism Early Screening Support System</p>
        </div>
        <a href="{{ route('screening.index') }}" class="btn btn-sm px-3" style="background-color: var(--ec-green, #c7d5c1); border: 1px solid #b4c5ae;">+ New Screening</a>
    </div>

    <div class="ec-panel p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f2eedc;">
                    <tr>
                        <th>Record ID</th>
                        <th>Child Name</th>
                        <th>Date</th>
                        <th>Score</th>
                        <th>Risk Level</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $item)
                        @php
                            $risk = $item['risk_level'] ?? 'Low';
                            $badge = $risk === 'High' ? 'bg-danger' : ($risk === 'Moderate' ? 'bg-warning text-dark' : 'bg-success');
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $item['id'] }}</td>
                            <td>{{ $item['child_name'] }} ({{ $item['age_months'] }}m)</td>
                            <td class="small" style="color: var(--ec-muted);">{{ $item['date'] }}</td>
                            <td><strong>{{ $item['score'] }}</strong> / 20</td>
                            <td><span class="badge {{ $badge }}">{{ $risk }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('screening.detail', $item['id']) }}" class="btn btn-outline-secondary btn-sm">Details</a>
                                <a href="{{ route('screening.pdf', ['id' => $item['id']]) }}" target="_blank" class="btn btn-outline-primary btn-sm">PDF</a>
                                <form action="{{ route('screening.delete', $item['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4" style="color: var(--ec-muted);">No screening records found yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <p class="small mt-3" style="color: var(--ec-muted);">Screening results only, not a diagnosis.</p>
</div>
@endsection
