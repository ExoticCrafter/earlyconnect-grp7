@extends('layouts.app')

@section('title', 'My Reminders')

@section('content')
<div style="max-width:860px;margin:0 auto">
<h1 style="font-size:2rem" class="mb-1">My Reminders</h1>
<p class="mb-4" style="color:var(--ec-muted);font-size:.85rem">Autism Early Screening Support System</p>

    @foreach ($reminders as $reminder)
        <div class="ec-panel p-4 mb-3">
            {{-- Header: title on the left, the child's name on the right --}}
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <div style="font-size:.7rem;letter-spacing:.08em;text-transform:uppercase;color:var(--ec-muted);font-weight:700" class="mb-1">
                        Settings &bull; {{ $reminder['reminderType'] }}
                    </div>
                    <h2 class="h5 mb-1" style="font-family:'Nunito',sans-serif;font-weight:700">Screening Reminder</h2>
                    <p class="mb-0" style="color:var(--ec-muted);font-size:.85rem">A gentle nudge to stay on top of your next screening.</p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <span class="ec-avatar" style="border-radius:10px;background:#f3dcdc">{{ strtoupper(substr($reminder['childName'], 0, 1)) }}</span>
                    <span style="line-height:1.1">
                        <span style="font-size:.65rem;color:var(--ec-muted)">Child</span><br>
                        <span class="fw-bold" style="font-size:.85rem">{{ $reminder['childName'] }}</span>
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('reporting.reminders.update', $reminder['reminderID']) }}">
                @csrf
                @method('PUT')

                <div class="d-flex align-items-center gap-3 p-3 mb-4" style="background:#eff3ec;border-radius:12px">
                    <label class="d-inline-flex align-items-center gap-2 mb-0" style="cursor:pointer">
                        <input type="checkbox" name="isEnabled" value="1" {{ $reminder['isEnabled'] ? 'checked' : '' }} class="form-check-input mt-0" style="width:18px;height:18px">
                        <span style="font-size:.8rem;font-weight:700;padding:.2rem .6rem;border-radius:999px;background:{{ $reminder['isEnabled'] ? '#D9E5D6' : '#E2E4DF' }}">
                            {{ $reminder['isEnabled'] ? 'ON' : 'OFF' }}
                        </span>
                    </label>
                    <div>
                        <div class="fw-bold" style="font-size:.9rem">Enable screening reminders</div>
                        <div style="color:var(--ec-muted);font-size:.8rem">Get a reminder before your scheduled screening.</div>
                    </div>
                </div>

                <div class="fw-bold mb-3" style="font-size:.9rem">Reminder preferences</div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Remind me on Date</label>
                        <input type="date" name="dueDate" value="{{ $reminder['dueDate'] }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Reminder time</label>
                        <input type="time" name="reminderTime" value="{{ $reminder['reminderTime'] }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Delivery method</label>
                        <select name="method" class="form-select">
                            <option value="in-app" {{ $reminder['method'] === 'in-app' ? 'selected' : '' }}>In-App Notification</option>
                            <option value="email" {{ $reminder['method'] === 'email' ? 'selected' : '' }}>Email Reminder</option>
                        </select>
                    </div>
                </div>

                <p style="color:var(--ec-muted);font-size:.8rem" class="mb-3">
                    &#128276; Reminders use your local time. You can turn them off anytime.
                </p>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3" style="border-top:1px solid var(--ec-line)">
                    <span style="color:var(--ec-muted);font-size:.85rem">Keep your child's screening schedule on track.</span>
                    <div class="d-flex gap-2">
                        {{-- [AI PHASE 1 INSTRUCTION]: Remove this "Test Send" prototype button once scheduled reminders (`php artisan reminders:send`) and the real in-app notification bell drawer are implemented. --}}
                        <button type="submit" name="_method" value="POST"
                                formaction="{{ route('reporting.reminders.send', $reminder['reminderID']) }}" formmethod="POST"
                                class="btn btn-ec-outline">Test Send</button>
                        <button type="submit" class="btn btn-ec">Save changes</button>
                    </div>
                </div>
            </form>
        </div>
    @endforeach
</div>

{{-- [AI PHASE 1 INSTRUCTION]: Replace this prototype browser-toast script with a real database-backed In-App Notification bell/drawer in `layouts/app.blade.php` querying `Reminder` records where `method = 'in-app'`, `isEnabled = true`, and `dueDate <= today`. --}}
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