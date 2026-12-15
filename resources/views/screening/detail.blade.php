@extends('layouts.app')

@section('title', 'Screening Details')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <a href="{{ route('screening.history') }}" class="text-decoration-none small d-inline-block mb-2" style="color: var(--ec-muted);">← Back to Screening History</a>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-family: Georgia, serif; font-size: 1.85rem; margin-bottom: 4px;">Screening Details ({{ $record['id'] }})</h2>
            <p class="small mb-0" style="color: var(--ec-muted);">{{ $record['child_name'] }} • {{ $record['date'] }} • Score: <strong>{{ $record['score'] }}/20</strong> ({{ $record['risk_level'] }})</p>
        </div>
        <a href="{{ route('screening.pdf', ['id' => $record['id']]) }}" target="_blank" class="btn btn-primary btn-sm">Print / Save PDF</a>
    </div>

    <div class="ec-panel p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead style="background-color: #f2eedc;">
                    <tr>
                        <th>#</th>
                        <th>M-CHAT-R Question</th>
                        <th class="text-center">Answer</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($questions as $num => $q)
                        @php
                            $ans = $record['answers'][$num] ?? null;
                            $label = $ans === 'yes' ? 'Ya' : ($ans === 'no' ? 'Tidak' : 'N/A');
                        @endphp
                        <tr>
                            <td>{{ $num }}</td>
                            <td>{{ $q['text'] }}</td>
                            <td class="text-center fw-semibold">{{ $label }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <p class="small mt-3" style="color: var(--ec-muted);">Screening results only, not a diagnosis.</p>
</div>
@endsection
