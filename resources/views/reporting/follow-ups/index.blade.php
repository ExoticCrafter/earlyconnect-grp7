@extends('layouts.app')

@section('title', 'Therapist Follow-ups')

@section('content')
<div style="max-width:1180px; margin:0 auto;">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <p class="mb-1" style="color:#6B756E; font-size:.82rem;">NGO Admin / Follow-up management</p>
            <h1 class="mb-1">Therapist follow-ups</h1>
            <p class="mb-0" style="color:#6B756E;">Assign a therapist and keep the next step visible for each child.</p>
        </div>
        <a href="{{ route('reporting.records') }}" class="btn btn-ec-outline">Back to screening records</a>
    </div>

    <div class="alert alert-info" role="note">
        Screening results support follow-up planning; they are not a medical diagnosis. This prototype saves appointment details in your session only.
    </div>

    @php
        $summaryCards = [
            ['To contact', $statusCounts['to_contact'], 'Children needing an initial contact or appointment plan'],
            ['Scheduled', $statusCounts['scheduled'], 'Follow-up appointments on the calendar'],
            ['Completed', $statusCounts['completed'], 'Follow-ups marked as completed'],
        ];
    @endphp
    <div class="row g-3 mb-4">
        @foreach ($summaryCards as [$label, $count, $description])
            <div class="col-md-4">
                <section class="ec-panel h-100 p-3" aria-label="{{ $label }} follow-ups">
                    <p class="mb-1" style="font-size:.85rem; font-weight:700;">{{ $label }}</p>
                    <p class="mb-1" style="font-size:2rem; font-weight:700;">{{ $count }}</p>
                    <p class="mb-0" style="font-size:.82rem; color:#6B756E;">{{ $description }}</p>
                </section>
            </div>
        @endforeach
    </div>

    <section class="ec-panel p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <div>
                <h2 class="h4 mb-1">Moderate- and high-risk screening records</h2>
                <p class="mb-0" style="font-size:.85rem; color:#6B756E;">Risk level is a screening result, not a diagnosis.</p>
            </div>
            <form method="GET" action="{{ route('reporting.follow-ups.index') }}" class="d-flex align-items-end gap-2">
                <div>
                    <label class="form-label" for="status-filter">Show</label>
                    <select class="form-select" id="status-filter" name="status">
                        <option value="all" @selected($selectedStatus === 'all')>All statuses</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-ec" type="submit">Apply</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Child / family</th>
                        <th scope="col">Screening result</th>
                        <th scope="col">Therapist</th>
                        <th scope="col">Appointment</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Action</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        @php
                            $statusStyles = [
                                'to_contact' => 'background:#FBE2A8; color:#704A00;',
                                'scheduled' => 'background:#D9E5D6; color:#233329;',
                                'completed' => 'background:#E2E6EC; color:#354052;',
                                'cancelled' => 'background:#FADBD8; color:#922B21;',
                            ];
                            $status = $record['followUp']['status'];
                        @endphp
                        <tr>
                            <td>
                                <span class="d-block fw-bold">{{ $record['child'] }}</span>
                                <span style="font-size:.82rem; color:#6B756E;">{{ $record['family'] }}</span>
                            </td>
                            <td>
                                <span class="d-block fw-bold">{{ $record['riskLevel'] }} risk</span>
                                <span style="font-size:.82rem; color:#6B756E;">Score {{ $record['totalScore'] }} / 20</span>
                            </td>
                            <td>{{ $record['therapistName'] ?? 'Not assigned' }}</td>
                            <td>
                                @if ($record['followUp']['appointmentDate'])
                                    <span class="d-block">{{ \Illuminate\Support\Carbon::parse($record['followUp']['appointmentDate'])->format('M j, Y') }}</span>
                                    <span style="font-size:.82rem; color:#6B756E;">{{ \Illuminate\Support\Carbon::createFromFormat('H:i', $record['followUp']['appointmentTime'])->format('g:i A') }}</span>
                                @else
                                    <span style="color:#6B756E;">Not scheduled</span>
                                @endif
                            </td>
                            <td>
                                <span style="{{ $statusStyles[$status] }} padding:.3rem .65rem; border-radius:999px; font-size:.8rem; font-weight:700; display:inline-block;">
                                    {{ $statuses[$status] }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-ec-outline" href="{{ route('reporting.follow-ups.edit', $record['screeningID']) }}">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center" style="color:#6B756E;">
                                No follow-ups match this status. Choose another status filter to see more records.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
