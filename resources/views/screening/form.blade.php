@extends('layouts.app')

@section('title', 'M-CHAT-R Questionnaire')

@push('styles')
<style>
    .q-pill {
        width: 32px;
        height: 32px;
        border-radius: 7px;
        border: 1px solid #cfd3c8;
        background: #ffffff;
        color: #4a524a;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .q-pill.answered {
        background-color: var(--ec-green, #d7e2d3);
        border-color: #9eb59a;
        font-weight: 600;
    }
    .q-pill.active {
        background-color: #2c4230 !important;
        border-color: #2c4230 !important;
        color: #ffffff !important;
        font-weight: 600;
    }
    .scr-btn-sage {
        background-color: var(--ec-green, #c7d5c1);
        color: var(--ec-ink, #253326);
        border: 1px solid #b4c5ae;
        border-radius: 10px;
        padding: 8px 24px;
        font-size: 0.88rem;
        font-weight: 500;
    }
    .scr-btn-outline {
        background-color: #f4f5ef;
        color: #3d463e;
        border: 1px solid #c9cec3;
        border-radius: 10px;
        padding: 8px 20px;
        font-size: 0.88rem;
        font-weight: 500;
    }
</style>
@endpush

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <a href="{{ route('screening.index') }}" class="text-decoration-none small d-inline-block mb-2" style="color: var(--ec-muted);">← Back to My Children</a>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-family: Georgia, serif; font-size: 1.85rem; margin-bottom: 4px;">M-CHAT-R Screening</h2>
            <p class="small mb-0" style="color: var(--ec-muted);">Child: <strong>{{ $child['name'] }}</strong> ({{ $child['age_months'] }} months)</p>
        </div>
        <span class="badge bg-light text-dark border" id="answeredCounter">0 / 20 Answered</span>
    </div>

    <form method="POST" action="{{ route('screening.submit') }}">
        @csrf
        <input type="hidden" name="child_id" value="{{ $child['id'] }}">
        <input type="hidden" name="current_question" id="currentQuestionInput" value="{{ $startQuestion }}">

        <div class="ec-panel p-4">
            <div class="p-3 rounded-3 mb-4" style="background: #fafaf7; border: 1px solid var(--ec-line);">
                <div class="small fw-semibold mb-2">Progress Tracking:</div>
                <div class="d-flex flex-wrap gap-2 justify-content-between">
                    @for($i = 1; $i <= count($questions); $i++)
                        <button type="button" class="q-pill" id="pill-{{ $i }}" onclick="goToQuestion({{ $i }})">{{ $i }}</button>
                    @endfor
                </div>
            </div>

            @foreach($questions as $num => $q)
                @php $selected = old("answers.$num", $savedAnswers[$num] ?? ''); @endphp
                <div class="p-4 rounded-4 mb-4" id="question-step-{{ $num }}"
                     style="display: none; max-width: 720px; margin: 0 auto; background-color: #e9ebd5; border: 1px solid #d5d9be;">
                    <div class="small fw-semibold mb-2" style="color: #545b4f;">Soalan {{ $num }}</div>
                    <p class="fw-medium mb-2">{{ $q['text'] }}</p>
                    <p class="small mb-3" style="color: #4d544b;">{{ $q['example'] }}</p>
                    <hr style="border-color: #b59a7a;">
                    <div class="ps-2">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="answers[{{ $num }}]" id="q{{ $num }}_yes" value="yes" {{ $selected === 'yes' ? 'checked' : '' }} onchange="updateProgress()">
                            <label class="form-check-label" for="q{{ $num }}_yes">Ya</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="answers[{{ $num }}]" id="q{{ $num }}_no" value="no" {{ $selected === 'no' ? 'checked' : '' }} onchange="updateProgress()">
                            <label class="form-check-label" for="q{{ $num }}_no">Tidak</label>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="d-flex justify-content-between align-items-center" style="max-width: 720px; margin: 0 auto;">
                <button type="button" id="prevBtn" class="scr-btn-outline" onclick="prevQuestion()">Previous</button>
                <div class="d-flex gap-2">
                    <button type="submit" formaction="{{ route('screening.draft') }}" class="scr-btn-outline">Save Draft</button>
                    <button type="button" id="nextBtn" class="scr-btn-sage" onclick="nextQuestion()">Next</button>
                    <button type="submit" id="submitBtn" style="display: none; background-color: #4f7a56; color: #fff; border: 1px solid #3f6645; border-radius: 10px; padding: 8px 24px; font-size: 0.88rem; font-weight: 600;">
                        Submit Screening
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let currentQ = {{ $startQuestion }};
    const totalQ = {{ count($questions) }};

    function goToQuestion(num) {
        currentQ = num;
        document.getElementById('currentQuestionInput').value = currentQ;
        for (let i = 1; i <= totalQ; i++) {
            document.getElementById('question-step-' + i).style.display = (i === currentQ) ? 'block' : 'none';
        }
        document.getElementById('prevBtn').style.visibility = (currentQ === 1) ? 'hidden' : 'visible';
        document.getElementById('nextBtn').style.display = (currentQ === totalQ) ? 'none' : 'inline-block';
        document.getElementById('submitBtn').style.display = (currentQ === totalQ) ? 'inline-block' : 'none';
        updateProgress();
    }
    function nextQuestion() { if (currentQ < totalQ) goToQuestion(currentQ + 1); }
    function prevQuestion() { if (currentQ > 1) goToQuestion(currentQ - 1); }

    function updateProgress() {
        let answered = 0;
        for (let i = 1; i <= totalQ; i++) {
            const pill = document.getElementById('pill-' + i);
            const checked = document.querySelector('input[name="answers[' + i + ']"]:checked');
            pill.classList.remove('active', 'answered');
            if (checked) { answered++; pill.classList.add('answered'); }
            if (i === currentQ) pill.classList.add('active');
        }
        document.getElementById('answeredCounter').textContent = answered + ' / ' + totalQ + ' Answered';
    }
    document.addEventListener('DOMContentLoaded', () => goToQuestion(currentQ));
</script>
@endpush
