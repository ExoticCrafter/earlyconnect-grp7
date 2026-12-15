@extends('layouts.app')

@section('content')
<div style="background:#F6F5EE; min-height:100vh; padding:2rem 2.5rem; font-family:system-ui,-apple-system,sans-serif; color:#2F3E34;">
    <div style="max-width:860px; margin:0 auto;">
        <h1 style="font-family:Georgia,serif; font-size:2rem; font-weight:500; margin:0 0 0.25rem;">My Reminders</h1>
        <p style="color:#6B756E; font-size:0.9rem; margin:0 0 1.75rem;">Autism Early Screening Support System</p>

        @if (session('status'))
            <div style="background:#D9E5D6; border:1px solid #B5C9B0; color:#233329; padding:0.85rem 1.1rem; border-radius:10px; margin-bottom:1.25rem; font-size:0.9rem;">
                {{ session('status') }}
            </div>
        @endif

        @foreach ($reminders as $reminder)
            <div style="background:#FFFFFF; border:1px solid #E5E4DC; border-radius:16px; padding:2rem; margin-bottom:1.5rem; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
                <div style="font-size:0.72rem; letter-spacing:0.08em; text-transform:uppercase; color:#7A847D; font-weight:600; margin-bottom:0.35rem;">
                    SETTINGS &bull; {{ strtoupper($reminder['reminderType']) }} ({{ $reminder['childName'] }})
                </div>
                <h2 style="font-size:1.35rem; font-weight:700; margin:0 0 0.25rem;">Screening Reminder</h2>
                <p style="color:#6B756E; font-size:0.9rem; margin:0 0 1.25rem;">A gentle nudge to stay on top of your next screening.</p>

                <form method="POST" action="{{ route('reporting.reminders.update', $reminder['reminderID']) }}">
                    @csrf
                    @method('PUT')

                    <div style="background:#EFF3EC; border-radius:12px; padding:1rem 1.25rem; display:flex; align-items:center; gap:1rem; margin-bottom:1.5rem;">
                        <label style="display:inline-flex; align-items:center; cursor:pointer; gap:0.5rem;">
                            <input type="checkbox" name="isEnabled" value="1" {{ $reminder['isEnabled'] ? 'checked' : '' }} style="width:18px; height:18px; accent-color:#4A6B53;">
                            <span style="font-size:0.8rem; font-weight:700; padding:0.2rem 0.6rem; border-radius:999px; background:{{ $reminder['isEnabled'] ? '#D9E5D6' : '#E2E4DF' }};">
                                {{ $reminder['isEnabled'] ? 'ON' : 'OFF' }}
                            </span>
                        </label>
                        <div>
                            <div style="font-weight:600; font-size:0.95rem;">Enable screening reminders</div>
                            <div style="color:#6B756E; font-size:0.82rem;">Get a reminder before your scheduled screening.</div>
                        </div>
                    </div>

                    <div style="font-weight:700; font-size:0.95rem; margin-bottom:0.85rem;">Reminder preferences</div>

                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:1rem; margin-bottom:1rem;">
                        <div>
                            <label style="display:block; font-size:0.82rem; font-weight:600; margin-bottom:0.4rem;">Remind me on Date</label>
                            <input type="date" name="dueDate" value="{{ $reminder['dueDate'] }}" style="width:100%; padding:0.65rem 0.85rem; border:1px solid #DCDAD0; border-radius:10px; font-size:0.9rem; color:#2F3E34;">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.82rem; font-weight:600; margin-bottom:0.4rem;">Reminder time</label>
                            <input type="time" name="reminderTime" value="{{ $reminder['reminderTime'] }}" style="width:100%; padding:0.65rem 0.85rem; border:1px solid #DCDAD0; border-radius:10px; font-size:0.9rem; color:#2F3E34;">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.82rem; font-weight:600; margin-bottom:0.4rem;">Delivery method</label>
                            <select name="method" style="width:100%; padding:0.65rem 0.85rem; border:1px solid #DCDAD0; border-radius:10px; font-size:0.9rem; color:#2F3E34; background:#FFF;">
                                <option value="in-app" {{ $reminder['method'] === 'in-app' ? 'selected' : '' }}>In-App Notification</option>
                                <option value="email" {{ $reminder['method'] === 'email' ? 'selected' : '' }}>Email Reminder</option>
                            </select>
                        </div>
                    </div>

                    <p style="color:#7A847D; font-size:0.82rem; margin:0 0 1.25rem;">
                        &#128276; Reminders use your local time. You can turn them off anytime.
                    </p>

                    <div style="border-top:1px solid #ECEAE2; padding-top:1.1rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
                        <span style="color:#7A847D; font-size:0.85rem;">Keep your child's screening schedule on track.</span>
                        <div style="display:flex; gap:0.6rem;">
                            {{-- [AI PHASE 1 INSTRUCTION]: Remove this "Test Send" prototype button once scheduled reminders (`php artisan reminders:send`) and the real in-app notification bell drawer are implemented. --}}
                            <button
                                type="submit"
                                name="_method"
                                value="POST"
                                formaction="{{ route('reporting.reminders.send', $reminder['reminderID']) }}"
                                formmethod="POST"
                                style="background:#F3F4EF; border:1px solid #D4D8CE; color:#2F3E34; padding:0.55rem 1rem; border-radius:10px; font-weight:600; font-size:0.88rem; cursor:pointer;">
                                Test Send
                            </button>
                            <button type="submit" style="background:#D9E5D6; border:none; color:#233329; padding:0.55rem 1.2rem; border-radius:10px; font-weight:600; font-size:0.88rem; cursor:pointer;">
                                Save changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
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