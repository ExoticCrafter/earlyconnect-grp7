@extends('layouts.app')

@section('title', 'My Reminders')

@push('styles')
<style>
    .reminder-page-heading{margin-bottom:1.25rem}
    .reminder-page-heading p{max-width:42rem}
    .reminder-overview{padding:1.35rem;margin-bottom:1.5rem}
    .reminder-overview-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem}
    .reminder-overview-kicker{display:block;color:var(--ec-muted);font-size:.68rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;margin-bottom:.3rem}
    .reminder-overview-title{font-size:1.25rem;margin:0}
    .reminder-overview-description{color:var(--ec-muted);font-size:.82rem;margin:.35rem 0 0}
    .reminder-overview-stats{display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:.45rem}
    .reminder-overview-stat{display:inline-flex;align-items:center;gap:.35rem;padding:.38rem .65rem;border:1px solid var(--ec-line);border-radius:999px;background:#fffef9;color:var(--ec-ink);font-size:.72rem;font-weight:700;white-space:nowrap}
    .reminder-upcoming-list{display:grid;gap:.6rem;list-style:none;margin:1rem 0 0;padding:0}
    .reminder-upcoming-link{display:grid;grid-template-columns:52px minmax(0,1fr) auto;align-items:center;gap:.85rem;padding:.7rem .8rem;border:1px solid var(--ec-line);border-radius:14px;background:#fffef9;text-decoration:none;transition:transform .15s ease,box-shadow .15s ease,border-color .15s ease}
    .reminder-upcoming-link:hover,.reminder-upcoming-link:focus-visible{transform:translateY(-1px);border-color:#9ab99a;box-shadow:0 5px 14px rgba(74,93,74,.1)}
    .reminder-upcoming-link:focus-visible{outline:3px solid #9ab99a;outline-offset:2px}
    .reminder-date-tile{display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:52px;border-radius:11px;background:#edf2e8;color:var(--ec-ink)}
    .reminder-date-month{font-size:.62rem;font-weight:800;line-height:1;text-transform:uppercase;letter-spacing:.04em}
    .reminder-date-day{font-size:1.2rem;font-weight:800;line-height:1.2}
    .reminder-upcoming-content{min-width:0}
    .reminder-upcoming-type{display:block;overflow:hidden;color:var(--ec-ink);font-size:.88rem;font-weight:800;text-overflow:ellipsis;white-space:nowrap}
    .reminder-upcoming-meta{display:flex;align-items:center;flex-wrap:wrap;gap:.25rem .55rem;margin-top:.18rem;color:var(--ec-muted);font-size:.73rem}
    .reminder-upcoming-meta span+span:before{content:"·";margin-right:.55rem;color:#a6afa2}
    .reminder-due-today{display:inline-flex;align-items:center;border-radius:999px;padding:.2rem .48rem;background:#fff0d0;color:#72531e;font-size:.64rem;font-weight:800;white-space:nowrap}
    .reminder-upcoming-actions{display:flex;align-items:center;gap:.5rem}
    .reminder-manage-link{display:inline-flex;align-items:center;gap:.3rem;color:var(--ec-ink);font-size:.75rem;font-weight:800;white-space:nowrap}
    .reminder-overview-footnote{margin:.75rem 0 0;color:var(--ec-muted);font-size:.72rem}
    .reminder-overview-empty{margin-top:1rem;padding:1rem;border:1px dashed var(--ec-line);border-radius:14px;background:#faf9f5}
    .reminder-overview-empty strong{display:block;font-size:.84rem}
    .reminder-overview-empty p{margin:.2rem 0 0;color:var(--ec-muted);font-size:.78rem}
    .reminder-child-header{display:flex;align-items:center;flex-wrap:wrap;gap:.75rem}
    .reminder-child-summary{display:flex;align-items:center;justify-content:flex-end;gap:.4rem;margin-left:auto;white-space:nowrap}
    .reminder-status-pill{border-radius:999px;font-size:.72rem;font-weight:700;padding:.35rem .65rem}
    .reminder-status-on{background:#e2eee0;border:1px solid #9ab99a;color:#315b32}
    .reminder-status-off{background:#eff0ed;border:1px solid #c9cdc6;color:#525c52}
    .reminder-category-icon{width:42px;height:42px;flex:0 0 42px;display:inline-flex;align-items:center;justify-content:center;border-radius:12px;background:#edf2e8;color:var(--ec-ink)}
    .reminder-category-icon svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
    .reminder-child-choice{height:100%;text-decoration:none;transition:transform .15s ease,box-shadow .15s ease}
    .reminder-child-choice:hover,.reminder-child-choice:focus-visible{transform:translateY(-2px);box-shadow:0 8px 20px rgba(74,93,74,.12);border-color:#9ab99a}
    .reminder-child-choice:focus-visible{outline:3px solid #9ab99a;outline-offset:3px}
    @media (max-width:575.98px){
        .reminder-overview{padding:1rem}
        .reminder-overview-heading{flex-direction:column}
        .reminder-overview-stats{justify-content:flex-start}
        .reminder-upcoming-link{grid-template-columns:46px minmax(0,1fr);gap:.65rem;padding:.65rem}
        .reminder-date-tile{min-height:46px}
        .reminder-upcoming-actions{grid-column:2;justify-self:start;margin-top:-.15rem}
    }
</style>
@endpush

@section('content')
<div style="max-width:900px;margin:0 auto">
    <header class="reminder-page-heading">
        <h1 style="font-size:2rem" class="mb-1">My Reminders</h1>
        <p class="mb-0" style="color:var(--ec-muted);font-size:.85rem">
            {{ $selectedChild ? 'Review upcoming reminders for all children, then manage '.$selectedChild['fullName'].' below.' : 'See what is coming up, then choose a child to manage their reminder settings.' }}
        </p>
    </header>

    @if (count($children) === 0)
        <div class="ec-panel p-5 text-center">
            <h2 class="h4">No Child Profiles Yet</h2>
            <p style="color:var(--ec-muted)">Add a child profile before setting reminders.</p>
            <a href="{{ route('account.children.create') }}" class="btn btn-ec">Add Child Profile</a>
        </div>
    @else
        <section class="ec-panel reminder-overview" aria-labelledby="upcoming-reminders-heading">
            <div class="reminder-overview-heading">
                <div>
                    <span class="reminder-overview-kicker">Across all children</span>
                    <h2 id="upcoming-reminders-heading" class="reminder-overview-title">Upcoming reminders</h2>
                    <p class="reminder-overview-description">Your next enabled reminders, in date and time order.</p>
                </div>
                <div class="reminder-overview-stats" aria-label="Upcoming reminder summary">
                    <span class="reminder-overview-stat">{{ $upcomingReminderCount }} enabled</span>
                    @if ($todayReminderCount > 0)
                        <span class="reminder-overview-stat">{{ $todayReminderCount }} due today</span>
                    @endif
                </div>
            </div>

            @if ($upcomingReminders->isNotEmpty())
                <ul class="reminder-upcoming-list">
                    @foreach ($upcomingReminders as $reminder)
                        @php($reminderDate = \Illuminate\Support\Carbon::parse($reminder['dueDate']))
                        @php($isDueToday = $reminder['dueDate'] === $todayDate)
                        <li>
                            <a href="{{ route('reporting.reminders', ['child_id' => $reminder['childID']]) }}"
                               class="reminder-upcoming-link"
                               aria-label="Manage {{ $reminder['reminderType'] }} reminder for {{ $reminder['childName'] }}, {{ $isDueToday ? 'due today' : $reminderDate->format('F j, Y') }}, at {{ $reminder['reminderTime'] }}">
                                <span class="reminder-date-tile" aria-hidden="true">
                                    <span class="reminder-date-month">{{ $reminderDate->format('M') }}</span>
                                    <span class="reminder-date-day">{{ $reminderDate->format('j') }}</span>
                                </span>
                                <span class="reminder-upcoming-content">
                                    <span class="reminder-upcoming-type">{{ $reminder['reminderType'] }}</span>
                                    <span class="reminder-upcoming-meta">
                                        <span>{{ $reminder['childName'] }}</span>
                                        <span>{{ $reminder['reminderTime'] }}</span>
                                        <span>{{ $reminder['method'] === 'email' ? 'Email' : 'In-app' }}</span>
                                    </span>
                                </span>
                                <span class="reminder-upcoming-actions">
                                    @if ($isDueToday)
                                        <span class="reminder-due-today">Due today</span>
                                    @endif
                                    <span class="reminder-manage-link">Manage <span aria-hidden="true">&rarr;</span></span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if ($upcomingReminderCount > $upcomingReminders->count())
                    <p class="reminder-overview-footnote">
                        Showing the next {{ $upcomingReminders->count() }} of {{ $upcomingReminderCount }} upcoming reminders.
                    </p>
                @endif
            @else
                <div class="reminder-overview-empty">
                    <strong>No upcoming reminders</strong>
                    <p>Enable a reminder for any child below and it will appear here.</p>
                </div>
            @endif
        </section>

        @if (!$selectedChild)
            <h2 class="h5 mb-3">Choose a child</h2>
            <div class="row g-3">
                @foreach ($children as $child)
                    @php($childReminders = $remindersByChild->get($child['childID'], collect()))
                    @php($enabledReminderCount = $childReminders->filter(fn (array $reminder): bool => $reminder['isEnabled'])->count())
                    @php($disabledReminderCount = $childReminders->count() - $enabledReminderCount)
                    <div class="col-12 col-md-6">
                        <a href="{{ route('reporting.reminders', ['child_id' => $child['childID']]) }}"
                           class="ec-panel reminder-child-choice p-4 d-flex align-items-center gap-3">
                            <span class="ec-avatar" style="width:42px;height:42px;border-radius:10px;background:{{ $child['gender'] === 'Female' ? '#f3dcdc' : '#dbe6f0' }}">
                                {{ strtoupper(substr($child['fullName'], 0, 1)) }}
                            </span>
                            <span class="flex-grow-1">
                                <span class="d-block" style="font-size:.65rem;color:var(--ec-muted)">Child</span>
                                <span class="d-block fw-bold">{{ $child['fullName'] }}</span>
                            </span>
                            <span class="reminder-child-summary" role="group"
                                  aria-label="{{ $enabledReminderCount }} reminder categories on, {{ $disabledReminderCount }} off">
                                <span class="reminder-status-pill reminder-status-on">{{ $enabledReminderCount }} ON</span>
                                <span class="reminder-status-pill reminder-status-off">{{ $disabledReminderCount }} OFF</span>
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            @php($enabledReminderCount = $selectedChildReminders->filter(fn (array $reminder): bool => $reminder['isEnabled'])->count())
            @php($disabledReminderCount = $selectedChildReminders->count() - $enabledReminderCount)

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <a href="{{ route('reporting.reminders') }}" class="btn btn-ec-outline">&larr; All children</a>
            <div class="reminder-child-summary" role="group"
                 aria-label="{{ $enabledReminderCount }} reminder categories on, {{ $disabledReminderCount }} off">
                <span class="reminder-status-pill reminder-status-on">{{ $enabledReminderCount }} ON</span>
                <span class="reminder-status-pill reminder-status-off">{{ $disabledReminderCount }} OFF</span>
            </div>
        </div>

        <section class="ec-panel p-4">
            <div class="reminder-child-header pb-3 mb-3" style="border-bottom:1px solid var(--ec-line)">
                <span class="ec-avatar" style="width:42px;height:42px;border-radius:10px;background:{{ $selectedChild['gender'] === 'Female' ? '#f3dcdc' : '#dbe6f0' }}">
                    {{ strtoupper(substr($selectedChild['fullName'], 0, 1)) }}
                </span>
                <div class="flex-grow-1">
                    <div style="font-size:.65rem;color:var(--ec-muted)">Child</div>
                    <h2 class="h5 mb-0">{{ $selectedChild['fullName'] }}</h2>
                </div>
            </div>

            <div class="d-flex flex-column gap-3">
                @foreach ($selectedChildReminders as $reminder)
                    @php($settingsPrefix = 'settings.'.$reminder['reminderID'])
                    <article class="p-3" style="border:1px solid var(--ec-line);border-radius:14px">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="reminder-category-icon" aria-hidden="true">
                                    @if ($reminder['reminderType'] === 'Incomplete Screening')
                                        <svg viewBox="0 0 24 24">
                                            <rect x="5" y="4" width="14" height="17" rx="2"/>
                                            <path d="M9 4V3h6v1M9 9h6M9 13h6M9 17h3"/>
                                        </svg>
                                    @elseif ($reminder['reminderType'] === 'Re-screening')
                                        <svg viewBox="0 0 24 24">
                                            <rect x="4" y="5" width="16" height="16" rx="2"/>
                                            <path d="M8 3v4M16 3v4M4 10h16M8 14h3M8 17h3M14 14h3"/>
                                        </svg>
                                    @else
                                        <svg viewBox="0 0 24 24">
                                            <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H7l-4 2v-6a7.5 7.5 0 1 1 17-3.5Z"/>
                                            <path d="M8 11.5h8M8 15h5"/>
                                        </svg>
                                    @endif
                                </span>
                                <div>
                                    <h3 class="h6 mb-1">{{ $reminder['reminderType'] }}</h3>
                                    <p class="mb-0" style="color:var(--ec-muted);font-size:.8rem">
                                        @if ($reminder['reminderType'] === 'Incomplete Screening')
                                            Get a reminder to finish a saved screening.
                                        @elseif ($reminder['reminderType'] === 'Re-screening')
                                            Set a reminder for your child's next screening.
                                        @else
                                            Set a reminder for a screening follow-up.
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <span class="fw-bold" style="font-size:.7rem;padding:.25rem .6rem;border-radius:999px;background:{{ $reminder['isEnabled'] ? '#D9E5D6' : '#E2E4DF' }}">
                                {{ $reminder['isEnabled'] ? 'ON' : 'OFF' }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('reporting.reminders.update', $reminder['reminderID']) }}">
                            @csrf
                            @method('PUT')

                            <label class="d-inline-flex align-items-center gap-2 mb-3" style="cursor:pointer">
                                <input type="checkbox" name="settings[{{ $reminder['reminderID'] }}][isEnabled]" value="1"
                                       {{ $reminder['isEnabled'] ? 'checked' : '' }} class="form-check-input mt-0" style="width:18px;height:18px">
                                <span style="font-size:.85rem;font-weight:700">Enable this reminder</span>
                            </label>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="due-date-{{ $reminder['reminderID'] }}" class="form-label">Reminder date</label>
                                    <input id="due-date-{{ $reminder['reminderID'] }}" type="date"
                                           name="settings[{{ $reminder['reminderID'] }}][dueDate]"
                                           value="{{ old($settingsPrefix.'.dueDate', $reminder['dueDate']) }}"
                                           min="{{ now()->toDateString() }}" required class="form-control">
                                    @error($settingsPrefix.'.dueDate')
                                        <div class="text-danger mt-1" style="font-size:.8rem">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="reminder-time-{{ $reminder['reminderID'] }}" class="form-label">Reminder time</label>
                                    <input id="reminder-time-{{ $reminder['reminderID'] }}" type="time"
                                           name="settings[{{ $reminder['reminderID'] }}][reminderTime]"
                                           value="{{ old($settingsPrefix.'.reminderTime', $reminder['reminderTime']) }}"
                                           required class="form-control">
                                    @error($settingsPrefix.'.reminderTime')
                                        <div class="text-danger mt-1" style="font-size:.8rem">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="reminder-method-{{ $reminder['reminderID'] }}" class="form-label">Delivery method</label>
                                    <select id="reminder-method-{{ $reminder['reminderID'] }}"
                                            name="settings[{{ $reminder['reminderID'] }}][method]" required class="form-select">
                                        <option value="in-app" {{ old($settingsPrefix.'.method', $reminder['method']) === 'in-app' ? 'selected' : '' }}>In-app notification</option>
                                        <option value="email" {{ old($settingsPrefix.'.method', $reminder['method']) === 'email' ? 'selected' : '' }}>Email reminder</option>
                                    </select>
                                    @error($settingsPrefix.'.method')
                                        <div class="text-danger mt-1" style="font-size:.8rem">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end pt-3 mt-3" style="border-top:1px solid var(--ec-line)">
                                <button type="submit" class="btn btn-ec">Save changes</button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('reporting.reminders.send', $reminder['reminderID']) }}" class="mt-2 text-end">
                            @csrf
                            <button type="submit" class="btn btn-ec-outline btn-sm">Send test reminder</button>
                        </form>
                    </article>
                @endforeach

                <article class="p-3" style="border:1px dashed var(--ec-line);border-radius:14px;background:#faf9f5">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <h3 class="h6 mb-1">Appointment with psychologist</h3>
                            <p class="mb-0" style="color:var(--ec-muted);font-size:.8rem">Appointment reminders will be available in a future update.</p>
                        </div>
                        <span class="badge rounded-pill text-bg-secondary">Coming soon</span>
                    </div>
                </article>
            </div>
        </section>
        @endif
    @endif
</div>

{{-- [AI PHASE 1 INSTRUCTION]: Replace this prototype browser-toast script with a real database-backed In-App Notification bell/drawer. --}}
@if (session('browser_toast'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toastData = @json(session('browser_toast'));

        function triggerBrowserNotification() {
            if (!('Notification' in window)) {
                alert(toastData.title + '\n\n' + toastData.body);
                return;
            }

            if (Notification.permission === 'granted') {
                new Notification(toastData.title, { body: toastData.body });
            } else if (Notification.permission !== 'denied') {
                Notification.requestPermission().then(function (permission) {
                    if (permission === 'granted') {
                        new Notification(toastData.title, { body: toastData.body });
                    } else {
                        alert(toastData.title + '\n\n' + toastData.body);
                    }
                });
            } else {
                alert(toastData.title + '\n\n' + toastData.body);
            }
        }

        triggerBrowserNotification();
    });
</script>
@endif
@endsection
