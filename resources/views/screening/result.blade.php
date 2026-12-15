@extends('layouts.app')

@section('title', $isCompleteStep ? 'Screening Complete' : 'Screening Results')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <a href="{{ route('screening.index') }}" class="text-decoration-none small d-inline-block mb-2" style="color: var(--ec-muted);">← Back to My Children</a>

    @if($isCompleteStep)
        <div class="mb-4">
            <h2 style="font-family: Georgia, serif; font-size: 1.85rem; margin-bottom: 4px;">M-CHAT-R Screening</h2>
            <p class="small mb-0" style="color: var(--ec-muted);">Autism Early Screening Support System</p>
        </div>

        <div class="ec-panel p-5 text-center">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                 style="width: 52px; height: 52px; background-color: var(--ec-green, #dbe6d7); color: #2f4b33; font-size: 1.3rem;">✓</div>
            <div class="text-uppercase small fw-semibold mb-1" style="color: var(--ec-muted); font-size: 0.72rem;">QUESTIONNAIRE SUBMITTED</div>
            <h3 style="font-family: Georgia, serif; font-size: 1.7rem;">Screening complete</h3>
            <p class="small mb-3" style="color: var(--ec-muted);">
                Thank you for taking the time to understand your child's development.<br>
                You have completed all 20 questions in the M-CHAT-R screening.
            </p>
            <div class="mb-4">
                <span class="d-inline-block px-3 py-1 small rounded-pill" style="background-color: #e4ede0; border: 1px solid #c7d8c2;">
                    20 of 20 questions completed
                </span>
            </div>

            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="{{ route('screening.index') }}" class="btn btn-outline-secondary">Back to My Children</a>
                <a href="{{ route('screening.result') }}" class="btn text-white px-4" style="background-color: #2f4533;">View screening results</a>
            </div>
            <p class="small mb-0" style="color: var(--ec-muted);">Screening results only, not a diagnosis.</p>
        </div>
    @else
        @php $score = (int) $result['score']; @endphp
        <div class="mb-4">
            <h2 style="font-family: Georgia, serif; font-size: 1.85rem; margin-bottom: 4px;">Screening results</h2>
            <p class="small mb-0" style="color: var(--ec-muted);">M-CHAT-R • {{ $result['child_name'] }} ({{ $result['age_months'] }} months)</p>
        </div>

        <div class="ec-panel p-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4" style="border-bottom: 1px solid var(--ec-line);">
                <div>
                    <div class="fw-semibold">Screening complete</div>
                    <div class="small" style="color: var(--ec-muted);">Thank you. All 20 questions have been answered.</div>
                </div>
                <a href="{{ route('screening.detail', $result['id']) }}" class="btn btn-sm btn-outline-secondary">Review answers</a>
            </div>

            <div class="p-4 rounded-4 mb-4" style="background-color: #e9ebd5; border: 1px solid #d5d9be;">
                <div class="row align-items-center g-3">
                    <div class="col-md-3 text-center">
                        <div class="text-uppercase small fw-semibold" style="color: var(--ec-muted); font-size: 0.7rem;">M-CHAT-R SCORE</div>
                        <div style="font-family: Georgia, serif; font-size: 2.6rem; line-height: 1;">
                            {{ $score }} <span class="fs-6" style="color: var(--ec-muted);">/ 20</span>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <h4 style="font-family: Georgia, serif;">{{ $result['risk_level'] }} risk</h4>
                        <p class="small mb-3" style="color: var(--ec-muted);">{{ $result['recommendation'] }}</p>
                        <div class="row g-2 small text-center fw-semibold">
                            <div class="col-4"><div class="p-2 rounded-3" style="background: #dce9d9; border: {{ $score <= 2 ? '2px solid #4c7a52' : '1px solid #c4d6c0' }};">0–2 Low</div></div>
                            <div class="col-4"><div class="p-2 rounded-3" style="background: #f3e4c3; border: {{ ($score >= 3 && $score <= 7) ? '2px solid #b58938' : '1px solid #e0cfa8' }};">3–7 Moderate</div></div>
                            <div class="col-4"><div class="p-2 rounded-3" style="background: #ecd1cf; border: {{ $score >= 8 ? '2px solid #a84a44' : '1px solid #d9b6b3' }};">8–20 High</div></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-3 rounded-3 mb-4 small" style="background-color: #eeede7; color: var(--ec-muted);">
                Screening results only, not a diagnosis. Please bring this summary to your child's next healthcare appointment.
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex gap-2">
                    <a href="{{ route('screening.pdf', ['id' => $result['id']]) }}" target="_blank" class="btn btn-outline-primary btn-sm">Download summary</a>
                    <a href="{{ route('screening.index') }}" class="btn btn-outline-secondary btn-sm">Follow-up Screening</a>
                </div>
                <a href="{{ route('account.dashboard') }}" class="text-decoration-none small fw-semibold" style="color: var(--ec-ink);">Back to dashboard</a>
            </div>
        </div>
    @endif
</div>
@endsection
