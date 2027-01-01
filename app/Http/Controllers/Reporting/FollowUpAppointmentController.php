<?php

namespace App\Http\Controllers\Reporting;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FollowUpAppointmentController extends Controller
{
    private const STATUSES = [
        'to_contact' => 'To contact',
        'scheduled' => 'Scheduled',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    public function index(Request $request): View
    {
        $appointments = $this->appointmentsFor($request);
        $therapists = $this->therapistsWithWorkload($appointments);
        $therapistNames = collect($therapists)->mapWithKeys(
            fn (array $therapist): array => [$therapist['therapistID'] => $therapist['name']]
        );
        $records = collect(DemoData::screeningRecords())
            ->filter(fn (array $record): bool => in_array($record['riskLevel'], ['Moderate', 'High'], true))
            ->map(function (array $record) use ($appointments, $therapistNames): array {
                $screeningID = (int) $record['screeningID'];
                $followUp = $appointments[$screeningID];
                $therapistID = $followUp['therapistID'];

                return array_merge($record, [
                    'followUp' => $followUp,
                    'therapistName' => $therapistID === null ? null : $therapistNames->get($therapistID),
                ]);
            });

        $selectedStatus = $request->query('status', 'all');
        if ($selectedStatus !== 'all' && ! array_key_exists($selectedStatus, self::STATUSES)) {
            $selectedStatus = 'all';
        }

        $statusCounts = array_fill_keys(array_keys(self::STATUSES), 0);
        foreach ($records as $record) {
            $statusCounts[$record['followUp']['status']]++;
        }

        if ($selectedStatus !== 'all') {
            $records = $records->filter(
                fn (array $record): bool => $record['followUp']['status'] === $selectedStatus
            );
        }

        return view('reporting.follow-ups.index', [
            'records' => $records->values(),
            'therapists' => $therapists,
            'selectedStatus' => $selectedStatus,
            'statuses' => self::STATUSES,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function edit(Request $request, int $screeningID): View
    {
        $record = $this->recordFor($screeningID);
        $appointments = $this->appointmentsFor($request);

        return view('reporting.follow-ups.edit', [
            'record' => $record,
            'appointment' => $appointments[$screeningID],
            'therapists' => $this->therapistsWithWorkload($appointments),
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, int $screeningID): RedirectResponse
    {
        $record = $this->recordFor($screeningID);
        $appointments = $this->appointmentsFor($request);
        $currentAppointment = $appointments[$screeningID];
        $therapists = DemoData::therapists();
        $therapistIDs = array_column($therapists, 'therapistID');
        $status = $request->input('status');
        $needsAppointment = in_array($status, ['scheduled', 'completed'], true);

        $therapistRules = ['nullable', 'integer', Rule::in($therapistIDs)];
        $dateRules = ['nullable', 'date_format:Y-m-d'];
        $timeRules = ['nullable', 'date_format:H:i'];

        if ($needsAppointment) {
            $therapistRules = ['required', 'integer', Rule::in($therapistIDs)];
            $dateRules = ['required', 'date_format:Y-m-d'];
            $timeRules = ['required', 'date_format:H:i'];
        }

        if ($status === 'scheduled') {
            $dateRules[] = 'after_or_equal:today';
        }

        $validated = $request->validate([
            'therapistID' => $therapistRules,
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'appointmentDate' => $dateRules,
            'appointmentTime' => $timeRules,
        ]);

        if ($validated['status'] === 'completed' && $currentAppointment['status'] !== 'scheduled') {
            return back()
                ->withErrors(['status' => 'Only a scheduled appointment can be marked completed.'])
                ->withInput();
        }

        if ($validated['status'] === 'scheduled') {
            $scheduledAt = Carbon::parse($validated['appointmentDate'].' '.$validated['appointmentTime']);
            if ($scheduledAt->lessThanOrEqualTo(now())) {
                return back()
                    ->withErrors(['appointmentTime' => 'Choose a future appointment time.'])
                    ->withInput();
            }
        }

        $therapistID = isset($validated['therapistID']) ? (int) $validated['therapistID'] : null;
        if (
            $therapistID !== null
            && in_array($validated['status'], ['to_contact', 'scheduled'], true)
        ) {
            $therapist = collect($therapists)->firstWhere('therapistID', $therapistID);
            $activeCaseload = collect($appointments)
                ->filter(fn (array $appointment): bool => (int) ($appointment['therapistID'] ?? 0) === $therapistID
                    && in_array($appointment['status'], ['to_contact', 'scheduled'], true))
                ->count();

            if (
                $currentAppointment['therapistID'] === $therapistID
                && in_array($currentAppointment['status'], ['to_contact', 'scheduled'], true)
            ) {
                $activeCaseload--;
            }

            if ($activeCaseload >= $therapist['maxActiveCases']) {
                return back()
                    ->withErrors(['therapistID' => 'This therapist has reached their active caseload limit. Choose someone else.'])
                    ->withInput();
            }
        }

        $appointments[$screeningID] = [
            'therapistID' => $therapistID,
            'appointmentDate' => $validated['status'] === 'to_contact'
                ? null
                : ($validated['appointmentDate'] ?? null),
            'appointmentTime' => $validated['status'] === 'to_contact'
                ? null
                : ($validated['appointmentTime'] ?? null),
            'status' => $validated['status'],
        ];
        $request->session()->put('demo.follow_ups', $appointments);

        return redirect()
            ->route('reporting.follow-ups.index')
            ->with('status', 'Follow-up plan saved for '.$record['child'].'.');
    }

    /**
     * @return array<string, mixed>
     */
    private function recordFor(int $screeningID): array
    {
        $record = collect(DemoData::screeningRecords())->first(
            fn (array $record): bool => (int) $record['screeningID'] === $screeningID
                && in_array($record['riskLevel'], ['Moderate', 'High'], true)
        );
        abort_if($record === null, 404);

        return $record;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function appointmentsFor(Request $request): array
    {
        $appointments = $request->session()->get('demo.follow_ups', DemoData::followUpAppointments());
        $appointments = array_replace(DemoData::followUpAppointments(), $appointments);
        $request->session()->put('demo.follow_ups', $appointments);

        return $appointments;
    }

    /**
     * @param  array<int, array<string, mixed>>  $appointments
     * @return array<int, array<string, mixed>>
     */
    private function therapistsWithWorkload(array $appointments): array
    {
        $activeAssignments = collect($appointments)
            ->filter(fn (array $appointment): bool => ! empty($appointment['therapistID'])
                && in_array($appointment['status'], ['to_contact', 'scheduled'], true))
            ->countBy('therapistID');

        return array_map(
            fn (array $therapist): array => array_merge($therapist, [
                'activeCaseload' => $activeAssignments->get($therapist['therapistID'], 0),
            ]),
            DemoData::therapists()
        );
    }
}
