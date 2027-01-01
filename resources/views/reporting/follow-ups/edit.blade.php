@extends('layouts.app')

@section('title', 'Manage Follow-up')

@section('content')
<div style="max-width:900px; margin:0 auto;">
    <div class="mb-4">
        <a href="{{ route('reporting.follow-ups.index') }}" class="btn btn-ec-outline mb-3">Back to follow-ups</a>
        <p class="mb-1" style="color:#6B756E; font-size:.82rem;">NGO Admin / Follow-up management / {{ $record['child'] }}</p>
        <h1 class="mb-1">Manage follow-up</h1>
        <p class="mb-0" style="color:#6B756E;">Assign a therapist and record an appointment for this screening follow-up.</p>
    </div>

    <section class="ec-panel p-3 p-md-4 mb-4" aria-labelledby="child-screening-heading">
        <h2 id="child-screening-heading" class="h4 mb-3">Child and screening record</h2>
        <dl class="row mb-0">
            <dt class="col-sm-4">Child</dt>
            <dd class="col-sm-8">{{ $record['child'] }}</dd>
            <dt class="col-sm-4">Family</dt>
            <dd class="col-sm-8">{{ $record['family'] }}</dd>
            <dt class="col-sm-4">Screening date</dt>
            <dd class="col-sm-8">{{ $record['date'] }}</dd>
            <dt class="col-sm-4">Screening result</dt>
            <dd class="col-sm-8">{{ $record['riskLevel'] }} risk (score {{ $record['totalScore'] }} / 20)</dd>
        </dl>
        <p class="mb-0 mt-2" style="font-size:.85rem; color:#6B756E;">A screening result is not a diagnosis. Use it to help plan appropriate follow-up.</p>
    </section>

    <section class="ec-panel p-3 p-md-4">
        <h2 class="h4 mb-3">Follow-up plan</h2>
        <form method="POST" action="{{ route('reporting.follow-ups.update', $record['screeningID']) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label" for="therapistID">Assigned therapist</label>
                <select class="form-select @error('therapistID') is-invalid @enderror" id="therapistID" name="therapistID">
                    <option value="">Not assigned</option>
                    @foreach ($therapists as $therapist)
                        @php
                            $selectedTherapist = (int) old('therapistID', $appointment['therapistID'] ?? 0);
                            $isAtCapacity = $therapist['activeCaseload'] >= $therapist['maxActiveCases']
                                && $selectedTherapist !== $therapist['therapistID'];
                        @endphp
                        <option value="{{ $therapist['therapistID'] }}"
                            @selected($selectedTherapist === $therapist['therapistID'])
                            @disabled($isAtCapacity)>
                            {{ $therapist['name'] }} — {{ $therapist['specialty'] }}
                            ({{ $therapist['activeCaseload'] }} / {{ $therapist['maxActiveCases'] }} active)
                            {{ $isAtCapacity ? '— At capacity' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('therapistID')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Capacity counts follow-ups that are awaiting contact or scheduled.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="status">Follow-up status</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $appointment['status']) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">A follow-up can be marked completed only after it has been scheduled.</div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" for="appointmentDate">Appointment date</label>
                    <input class="form-control @error('appointmentDate') is-invalid @enderror" type="date"
                        id="appointmentDate" name="appointmentDate"
                        value="{{ old('appointmentDate', $appointment['appointmentDate']) }}">
                    @error('appointmentDate')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="appointmentTime">Appointment time</label>
                    <input class="form-control @error('appointmentTime') is-invalid @enderror" type="time"
                        id="appointmentTime" name="appointmentTime"
                        value="{{ old('appointmentTime', $appointment['appointmentTime']) }}">
                    @error('appointmentTime')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-ec">Save follow-up plan</button>
                <a href="{{ route('reporting.follow-ups.index') }}" class="btn btn-ec-outline">Cancel</a>
            </div>
        </form>
    </section>
</div>

@push('scripts')
<script>
    (() => {
        const status = document.getElementById('status');
        const date = document.getElementById('appointmentDate');
        const time = document.getElementById('appointmentTime');

        const updateAppointmentRequirements = () => {
            const requiresAppointment = ['scheduled', 'completed'].includes(status.value);
            date.required = requiresAppointment;
            time.required = requiresAppointment;
            date.min = status.value === 'scheduled' ? '{{ now()->toDateString() }}' : '';
        };

        status.addEventListener('change', updateAppointmentRequirements);
        updateAppointmentRequirements();
    })();
</script>
@endpush
@endsection
