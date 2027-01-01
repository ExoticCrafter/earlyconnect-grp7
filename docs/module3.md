# Module 3: Reporting & Notification (P003)

Owner: Muhammad Hafiz Bin Suhaili. Branch: `feat/p003-reporting`. Use cases: UC005 (Reminders & Notifications), UC006 (NGO Reporting & Dashboard).
Source of names and attributes: Global Conceptual ERD (`Rahh.pdf` Section 3.2) and `EarlyConnectCore.md`. Rules: `EarlyConnectCore.md` > `CorrectionSuggestion.md` > SDD.
Phase: clickable prototype (no application database models or migrations; demo data starts in `app/Support/DemoData.php` and parent changes are held in the session).

## 1. Conflicts resolved & scope decisions
- **Hierarchy applied:** `EarlyConnectCore.md` overrides the SDD for Phase 0 behavior, file paths, and shared method names; `CorrectionSuggestion.md` overrides SDD architectural defects.
- **No Repository/DAO classes:** `ReminderRepository`, `ReminderDAO`, and `ScreeningDAO` from the SDD are removed and replaced by Eloquent models (`Reminder`, `Screening`, `Child`, `ParentUser`) in Phase 1, and `DemoData.php` arrays in Phase 0.
- **Attribute alignment:** `reminderDate` is renamed to `dueDate`. Added `method` (`in-app`/`email`) and `sentAt` (`nullable`) to `Reminder` to prevent duplicate email sends and support in-app notifications.
- **Risk level naming:** Standardized to `Low` (0–2), `Moderate` (3–7), and `High` (8–20) (replacing `"Medium"` shown in early UI mockups).
- **Admin dashboard ownership:** Per PM decision on PR #12, Reporting owns the NGO Admin dashboard (`reporting.dashboard`), while Account owns the Parent dashboard (`account.dashboard`).
- **Phase 0 overrides:** Forms redirect with flash messages without DB persistence; email triggers and PDF/Excel exports display `"Prototype only"`.

## 2. Use cases
**UC005 Reminders & Notifications.** Logged-in parents first choose a child from their current Child Profiles, sourced from the same prototype session data. The settings page then shows only that child's incomplete-screening, re-screening, and follow-up reminders, with `isEnabled`, `dueDate`, preferred reminder time, and delivery `method` (`in-app` or `email`) saved to the session. Appointment-with-psychologist reminders are shown as disabled **Coming soon** options until that feature is implemented. In-app reminders due today appear in the parent's notification bell/list. In the real build, `sendReminder()` runs as a scheduled command and updates `sentAt` after dispatch; in the prototype, triggering a test send simulates the notification.

**UC006 NGO Reporting & Dashboard.** Logged-in NGO Administrators access the statistics dashboard displaying screening KPIs (detection accuracy, today's records, risk breakdown, regional/state distribution, and detection trends) and browse completed screening records. Admins filter records by `riskLevel` (`All`, `Low`, `Moderate`, `High`) and export summary reports as PDF or Excel (flashing `"Prototype only"` in Phase 0).

**Therapist Follow-ups (prototype addition).** NGO Administrators can review Moderate- and High-risk screening records, assign an available demo therapist, schedule an appointment, and track it as To contact, Scheduled, Completed, or Cancelled. Assignments are keyed to the screening record and saved in the session for this prototype; they are not clinical diagnoses or permanent records. A therapist's active caseload is limited by the demo capacity shown in the form. Completing a follow-up is allowed only after it has been scheduled.

## 3. Screens and routes (route names start with `reporting.`)
| Screen (view in `resources/views/reporting/`) | Method and URL | Route name | Controller method |
|---|---|---|---|
| `reminders.blade.php` | GET `/reporting/reminders` | `reporting.reminders` | `ReminderController@index` |
| (form post) | PUT `/reporting/reminders/{reminderID}` | `reporting.reminders.update` | `ReminderController@updateReminderSetting` |
| (prototype trigger) | POST `/reporting/reminders/{reminderID}/send` | `reporting.reminders.send` | `ReminderController@sendReminder` |
| `dashboard.blade.php` | GET `/reporting/dashboard` | `reporting.dashboard` | `ReportController@dashboard` |
| `records.blade.php` | GET `/reporting/records` | `reporting.records` | `ReportController@filterByRisk` |
| (export action) | GET `/reporting/export/{format}` | `reporting.export` | `ReportController@generateReport` |
| `follow-ups/index.blade.php` | GET `/reporting/follow-ups` | `reporting.follow-ups.index` | `FollowUpAppointmentController@index` |
| `follow-ups/edit.blade.php` | GET `/reporting/follow-ups/{screeningID}` | `reporting.follow-ups.edit` | `FollowUpAppointmentController@edit` |
| (form post) | PUT `/reporting/follow-ups/{screeningID}` | `reporting.follow-ups.update` | `FollowUpAppointmentController@update` |

All routes live in `routes/modules/reporting.php`. Controllers live in `app/Http/Controllers/Reporting/`, and Form Requests live in `app/Http/Requests/Reporting/`. Parent reminder routes require the `parent` role; dashboard, records, and export routes require the `admin` role.
All follow-up routes require the `admin` demo role.

## 4. Validation and business rules
| Field | Rule |
|---|---|
| `reminderID` | Required, integer, must belong to the authenticated parent (`ParentUser` hasMany `Reminder`) |
| `reminderType` | Required, in: `Incomplete Screening`, `Re-screening`, `Follow-up` |
| `isEnabled` | Required, boolean (`true` / `false`) |
| `dueDate` | Required when `isEnabled` is true, valid date (`Y-m-d`), today or future |
| `method` | Required, in: `in-app`, `email` |
| `riskLevel` (filter) | Optional, in: `All`, `Low`, `Moderate`, `High` |
| `format` (export) | Required, in: `pdf`, `excel` |
| `therapistID` | Optional unless scheduling/completing; must identify a listed therapist who is below their active-case limit |
| `status` | Required, in: `to_contact`, `scheduled`, `completed`, `cancelled` |
| `appointmentDate` / `appointmentTime` | Required for `scheduled` and `completed`; a scheduled appointment must be in the future |

- Each `Reminder` belongs to exactly one `Child` (`1..1:0..*`) and is received by exactly one `ParentUser` (`1..1:0..*`). Updates target `reminderID` directly (never `findByParent`, since a parent has many reminders).
- Listening to `ScreeningCompleted` (fired by P002) automatically queues follow-up/re-screening reminders in Phase 1.
- Screening results and NGO reports must carry the disclaimer: *"Screening result only, not a medical diagnosis."*

## 5. Methods (class and method names)
- `ReminderController`: `index`, `updateReminderSetting`, `sendReminder`
- `ReportController`: `dashboard`, `filterByRisk`, `generateReport`
- Models (Phase 1): `Reminder` (table `reminders`, PK `reminderID`), `Screening` (table `screenings`, PK `screeningID`), `Child` (table `children`, PK `childID`), `ParentUser` (table `parents`, PK `parentID`).
- Prototype data: demo reminders, statistics, and screening records in `app/Support/DemoData.php`.

## 6. Checks that prove it works (prototype: click-through)
1. `/reporting/reminders`: first displays the current Child Profiles as a chooser without all reminder forms. Choosing a child shows only that child's incomplete-screening, re-screening, and follow-up options. Adding, editing, or removing a child profile is reflected in the chooser and settings; saving a reminder setting returns to that child's settings and persists it in the prototype session.
2. Clicking **Send test reminder** shows a prototype-only message for the selected reminder and child; no real email or notification is sent.
3. `/reporting/dashboard`: renders KPI summary cards, client list, detection trend chart, and state distribution without errors.
4. `/reporting/records`: selecting `Low`, `Moderate`, or `High` in the Risk Level dropdown filters the displayed screening records; clicking **Export PDF** or **Export Excel** flashes `"Prototype only"`.
5. No dead buttons or error pages across UC005 and UC006.
6. `/reporting/follow-ups`: admins can filter the queue, assign an available therapist, schedule or update a follow-up, and see the saved status after redirect. Low-risk records are not assignable; unauthenticated and parent-role requests are redirected to login.

Current prototype feature coverage: `tests/Feature/Reporting/ReminderSettingTest` checks child-profile synchronization, parent-role access, and saving settings to the session; `FollowUpAppointmentTest` covers role access, risk eligibility, validation, capacity, and session persistence. Planned Phase 1 feature tests: `SendReminderCommandTest`, `AdminDashboardTest`, and `ReportFilterExportTest`.

## 7. Questions for the PM (from Section 9 TBD)
1. **Excel export:** Confirmed in scope alongside PDF per `CorrectionSuggestion.md`—confirm preferred library for Phase 1 (`maatwebsite/excel` vs native CSV/XML).
2. **Reminder timing:** Default lead days before `dueDate` (e.g., 3 days before re-screening due date and 24 hours for incomplete draft screenings)?
3. **NGOAdmin link:** Confirm whether `NGOAdmin` views all records globally in Phase 1 or only assigned `adminID` records.