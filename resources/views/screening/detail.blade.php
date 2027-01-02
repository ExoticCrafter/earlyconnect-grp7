@extends('layouts.app')

@section('title', 'Screening Details')

@push('styles')
    <style>
        .screening-detail {
            max-width: 900px;
            margin-inline: auto;
        }

        .screening-detail__table {
            min-width: 680px;
        }
    </style>
@endpush

@section('content')
@php
    $risk = $record['risk_level'] ?? 'Low';
    $riskClass = match ($risk) {
        'High' => 'ec-risk-badge--high',
        'Moderate' => 'ec-risk-badge--moderate',
        default => 'ec-risk-badge--low',
    };
@endphp
<div class="screening-detail">
    <a href="{{ route('screening.history') }}" class="text-decoration-none small d-inline-block mb-2" style="color: var(--ec-muted);">← Back to Screening History</a>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Screening Details</h1>
            <p class="small mb-0" style="color: var(--ec-muted);">{{ $record['child_name'] }} · {{ $record['date'] }} · Record {{ $record['id'] }} · Score: <strong>{{ $record['score'] }}/20</strong> <span class="ec-risk-badge {{ $riskClass }}">{{ $risk }} risk</span></p>
        </div>
        <a href="{{ route('screening.pdf', ['id' => $record['id']]) }}" target="_blank" rel="noopener" class="btn btn-ec-outline align-self-sm-start">Print / Save PDF</a>
    </div>

    <section class="ec-panel p-3 p-md-4" aria-labelledby="screening-answers-heading">
        <h2 id="screening-answers-heading" class="h5 mb-3">M-CHAT-R answers</h2>
        <div class="table-responsive">
            <table class="table ec-screening-table screening-detail__table align-middle mb-0">
                <caption class="visually-hidden">M-CHAT-R answers for {{ $record['child_name'] }}</caption>
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">M-CHAT-R question</th>
                        <th scope="col" class="text-center">Answer</th>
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
    </section>
    <p class="small mt-3" style="color: var(--ec-muted);">Screening results only, not a diagnosis.</p>
</div>
@endsection
