<?php

namespace Tests\Feature\Reporting;

use App\Support\DemoData;
use Tests\TestCase;

class FollowUpAppointmentTest extends TestCase
{
    public function test_admin_sees_only_moderate_and_high_risk_follow_ups(): void
    {
        $this->withSession(['role' => 'admin'])
            ->get(route('reporting.follow-ups.index'))
            ->assertOk()
            ->assertSee('Therapist follow-ups')
            ->assertSee('Safwan')
            ->assertSee('Mei Ting')
            ->assertSee('Thisha')
            ->assertSee('Jun Jie')
            ->assertDontSee('Jamal')
            ->assertDontSee('Aiman');
    }

    public function test_admin_can_schedule_a_follow_up_and_session_keeps_the_assignment(): void
    {
        $appointmentDate = now()->addDays(3)->toDateString();

        $this->withSession(['role' => 'admin'])
            ->put(route('reporting.follow-ups.update', 101), [
                'therapistID' => 3,
                'status' => 'scheduled',
                'appointmentDate' => $appointmentDate,
                'appointmentTime' => '14:30',
            ])
            ->assertRedirect(route('reporting.follow-ups.index'))
            ->assertSessionHas('status', 'Follow-up plan saved for Safwan.')
            ->assertSessionHas('demo.follow_ups', function (array $appointments) use ($appointmentDate): bool {
                return $appointments[101]['therapistID'] === 3
                    && $appointments[101]['appointmentDate'] === $appointmentDate
                    && $appointments[101]['appointmentTime'] === '14:30'
                    && $appointments[101]['status'] === 'scheduled';
            });
    }

    public function test_admin_can_open_an_existing_follow_up_with_its_current_assignment(): void
    {
        $this->withSession(['role' => 'admin'])
            ->get(route('reporting.follow-ups.edit', 103))
            ->assertOk()
            ->assertSee('Manage follow-up')
            ->assertSee('Mei Ting')
            ->assertSee('Nur Aina Farah')
            ->assertSee('Scheduled');
    }

    public function test_admin_can_filter_the_follow_up_queue_by_status(): void
    {
        $this->withSession(['role' => 'admin'])
            ->get(route('reporting.follow-ups.index', ['status' => 'scheduled']))
            ->assertOk()
            ->assertSee('Mei Ting')
            ->assertDontSee('Safwan')
            ->assertSee('Scheduled');
    }

    public function test_admin_can_mark_a_scheduled_follow_up_completed(): void
    {
        $appointment = DemoData::followUpAppointments()[103];

        $this->withSession(['role' => 'admin'])
            ->put(route('reporting.follow-ups.update', 103), [
                'therapistID' => $appointment['therapistID'],
                'status' => 'completed',
                'appointmentDate' => $appointment['appointmentDate'],
                'appointmentTime' => $appointment['appointmentTime'],
            ])
            ->assertRedirect(route('reporting.follow-ups.index'))
            ->assertSessionHas('demo.follow_ups', function (array $appointments): bool {
                return $appointments[103]['status'] === 'completed'
                    && $appointments[103]['therapistID'] === 1;
            });
    }

    public function test_admin_can_cancel_a_scheduled_follow_up(): void
    {
        $appointment = DemoData::followUpAppointments()[103];

        $this->withSession(['role' => 'admin'])
            ->put(route('reporting.follow-ups.update', 103), [
                'therapistID' => $appointment['therapistID'],
                'status' => 'cancelled',
                'appointmentDate' => $appointment['appointmentDate'],
                'appointmentTime' => $appointment['appointmentTime'],
            ])
            ->assertRedirect(route('reporting.follow-ups.index'))
            ->assertSessionHas('demo.follow_ups', function (array $appointments): bool {
                return $appointments[103]['status'] === 'cancelled'
                    && $appointments[103]['appointmentDate'] !== null;
            });
    }

    public function test_scheduled_follow_up_requires_a_therapist_and_appointment_details(): void
    {
        $this->withSession(['role' => 'admin'])
            ->get(route('reporting.follow-ups.index'))
            ->assertOk();

        $this->put(route('reporting.follow-ups.update', 101), [
            'therapistID' => '',
            'status' => 'scheduled',
            'appointmentDate' => '',
            'appointmentTime' => '',
        ])
            ->assertSessionHasErrors(['therapistID', 'appointmentDate', 'appointmentTime'])
            ->assertSessionHas('demo.follow_ups', function (array $appointments): bool {
                return $appointments[101]['status'] === 'to_contact'
                    && $appointments[101]['therapistID'] === null;
            });
    }

    public function test_admin_cannot_assign_a_low_risk_screening_for_follow_up(): void
    {
        $this->withSession(['role' => 'admin'])
            ->get(route('reporting.follow-ups.edit', 102))
            ->assertNotFound();
    }

    public function test_parent_cannot_open_admin_follow_up_management(): void
    {
        $this->withSession(['role' => 'parent'])
            ->get(route('reporting.follow-ups.index'))
            ->assertRedirect(route('account.login'));

        $this->withSession(['role' => 'parent'])
            ->put(route('reporting.follow-ups.update', 101), [])
            ->assertRedirect(route('account.login'));
    }

    public function test_guest_is_redirected_from_admin_follow_up_management(): void
    {
        $this->get(route('reporting.follow-ups.index'))
            ->assertRedirect(route('account.login'));
    }

    public function test_full_therapist_caseload_rejects_a_new_assignment(): void
    {
        $appointments = DemoData::followUpAppointments();
        $appointments[101]['therapistID'] = 3;
        $appointments[103]['therapistID'] = 3;
        $appointments[104]['therapistID'] = 3;

        $this->withSession([
            'role' => 'admin',
            'demo.follow_ups' => $appointments,
        ])->put(route('reporting.follow-ups.update', 106), [
            'therapistID' => 3,
            'status' => 'to_contact',
            'appointmentDate' => '',
            'appointmentTime' => '',
        ])
            ->assertSessionHasErrors(['therapistID'])
            ->assertSessionHas('demo.follow_ups', function (array $savedAppointments): bool {
                return $savedAppointments[106]['therapistID'] === null;
            });
    }

    public function test_follow_up_can_be_completed_only_after_it_is_scheduled(): void
    {
        $this->withSession(['role' => 'admin'])
            ->put(route('reporting.follow-ups.update', 101), [
                'therapistID' => 1,
                'status' => 'completed',
                'appointmentDate' => now()->addDays(2)->toDateString(),
                'appointmentTime' => '10:00',
            ])
            ->assertSessionHasErrors(['status'])
            ->assertSessionHas('demo.follow_ups', function (array $appointments): bool {
                return $appointments[101]['status'] === 'to_contact';
            });
    }

    public function test_scheduled_follow_up_cannot_use_a_past_time_today(): void
    {
        $this->travelTo('2027-01-02 12:00:00');
        $this->withSession(['role' => 'admin'])
            ->put(route('reporting.follow-ups.update', 101), [
                'therapistID' => 3,
                'status' => 'scheduled',
                'appointmentDate' => now()->toDateString(),
                'appointmentTime' => '11:00',
            ])
            ->assertSessionHasErrors(['appointmentTime']);

        $this->travelBack();
    }
}
