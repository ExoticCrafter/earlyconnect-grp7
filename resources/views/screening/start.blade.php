@extends('layouts.app')

@section('title', 'M-CHAT-R Screening')

@push('styles')
<style>
    .scr-child-card {
        background-color: #f2eedc;
        border: 1px solid #e2dec8;
        border-radius: 14px;
        padding: 20px 22px;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .scr-child-card.eligible:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(44, 66, 48, 0.08);
        border-color: #9ab396;
    }
    .scr-btn-sage {
        background-color: var(--ec-green, #c7d5c1);
        color: var(--ec-ink, #253326);
        border: 1px solid #b4c5ae;
        border-radius: 10px;
        padding: 9px 26px;
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
    }
    .scr-btn-sage:hover {
        filter: brightness(0.96);
        color: var(--ec-ink, #253326);
    }
</style>
@endpush

@section('content')
<div style="max-width: 960px; margin: 0 auto;">
    @if($draft)
        <div class="d-flex justify-content-between align-items-center p-3 mb-4 rounded-3"
             style="background-color: #e4eff5; border: 1px solid #9ec4db; color: #2f4352;">
            <div class="small">
                <strong>Saved Draft Available:</strong> Saved on {{ $draft['saved_at'] }} ({{ count($draft['answers'] ?? []) }}/20 questions answered).
            </div>
            <a href="{{ route('screening.form', ['child_id' => $draft['child_id'], 'q' => $draft['current_question'] ?? 1]) }}" class="scr-btn-sage py-1 px-3 small">
                Resume Draft
            </a>
        </div>
    @endif

    @if(!$selectedChild)
        <div class="mb-4">
            <h2 style="font-family: Georgia, serif; font-size: 1.85rem; margin-bottom: 4px;">My Children</h2>
            <p class="small mb-0" style="color: var(--ec-muted);">Autism Early Screening Support System</p>
        </div>

        <h6 class="text-center fw-normal mb-4" style="color: var(--ec-ink);">Select a Child to begin screening</h6>

        <div class="row g-4 justify-content-center">
            @foreach($children as $child)
                <div class="col-md-5">
                    @if($child['eligible'])
                        <a href="{{ route('screening.index', ['child_id' => $child['id']]) }}" class="text-decoration-none text-dark d-block">
                    @endif
                        <div class="scr-child-card {{ $child['eligible'] ? 'eligible' : 'opacity-75' }}">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #e5dec5; border: 1px solid #d5ceb2;">👤</div>
                                <div>
                                    <div class="fw-semibold">{{ $child['name'] }}</div>
                                    <div class="small" style="color: var(--ec-muted);">Age: {{ $child['age_months'] }} months</div>
                                </div>
                            </div>

                            <div class="row small mb-3">
                                <div class="col-5">
                                    <div style="color: var(--ec-muted); font-size: 0.74rem;">Gender</div>
                                    <div class="fw-medium">{{ $child['gender'] }}</div>
                                </div>
                                <div class="col-7">
                                    <div style="color: var(--ec-muted); font-size: 0.74rem;">Date of Birth</div>
                                    <div class="fw-medium">{{ $child['dob'] }}</div>
                                </div>
                            </div>

                            <div class="text-center small fw-semibold">
                                @if($child['eligible'])
                                    <span style="color: #4b8b3b;">● Eligible</span>
                                @else
                                    <span style="color: #c94a4a;">● Not Eligible</span>
                                @endif
                            </div>
                        </div>
                    @if($child['eligible'])
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <a href="{{ route('screening.index') }}" class="text-decoration-none small d-inline-block mb-2" style="color: var(--ec-muted);">← Back to My Children</a>
        <div class="mb-4">
            <h2 style="font-family: Georgia, serif; font-size: 1.85rem; margin-bottom: 4px;">M-CHAT-R Screening</h2>
            <p class="small mb-0" style="color: var(--ec-muted);">Autism Early Screening Support System</p>
        </div>

        <div class="ec-panel p-4 p-md-5">
            <h5 class="text-center mb-4" style="font-family: Georgia, serif;">Child Information</h5>

            <div style="max-width: 520px; margin: 0 auto;">
                <div class="scr-child-card mb-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #e5dec5; border: 1px solid #d5ceb2;">👤</div>
                        <div>
                            <div class="fw-semibold">{{ $selectedChild['name'] }}</div>
                            <div class="small" style="color: var(--ec-muted);">Age: {{ $selectedChild['age_months'] }} months</div>
                        </div>
                    </div>
                    <div class="row small">
                        <div class="col-5">
                            <div style="color: var(--ec-muted); font-size: 0.74rem;">Gender</div>
                            <div class="fw-medium">{{ $selectedChild['gender'] }}</div>
                        </div>
                        <div class="col-7">
                            <div style="color: var(--ec-muted); font-size: 0.74rem;">Date of Birth</div>
                            <div class="fw-medium">{{ $selectedChild['dob'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-4 mb-4" style="background-color: #e4eff5; border: 1px solid #9ec4db; color: #364957;">
                    <div class="text-center fw-semibold mb-2">🌱 IMPORTANT INFORMATION</div>
                    <ul class="small mb-0" style="line-height: 1.75;">
                        <li>Screening results only, not a diagnosis.</li>
                        <li>This screening is for children aged 16 - 30 months.</li>
                        <li>Please answer based on your child's usual behaviour.</li>
                        <li>Complete all 20 questions.</li>
                        <li>Takes approximately 5 - 10 minutes.</li>
                    </ul>
                </div>

                <div class="text-center">
                    <a href="{{ route('screening.form', ['child_id' => $selectedChild['id']]) }}" class="scr-btn-sage px-5">
                        Start Screening
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
