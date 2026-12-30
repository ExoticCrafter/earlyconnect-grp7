# EarlyConnect — AI Handoff

Start here when continuing work on EarlyConnect. This file is a project map and implementation handoff, not a replacement for the module specifications. Re-check the current code and linked docs before making changes; this prototype and its documentation may evolve.

## Project at a glance

EarlyConnect is a Laravel web prototype for early autism screening and related family support. Screening results are not a diagnosis. The prototype is organized into four modules:

| ID | Module | Main use cases | Main code areas |
|---|---|---|---|
| P001 | User Management | UC001 registration/login; UC002 parent and child profiles | `app/Http/Controllers/Account/`, `app/Http/Requests/Account/`, `resources/views/account/`, `routes/modules/account.php` |
| P002 | Screening | UC003 screening; UC004 results/history | `app/Http/Controllers/Screening/`, `resources/views/screening/`, `routes/modules/screening.php` |
| P003 | Reporting & Notification | UC005 reminders; UC006 NGO dashboard/reports | `app/Http/Controllers/Reporting/`, `resources/views/reporting/`, `routes/modules/reporting.php` |
| P004 | Communication Board | UC007 symbol board; UC008 Child Mode | `app/Http/Controllers/Board/`, `app/Http/Middleware/Board/`, `resources/views/board/`, `routes/modules/board.php` |

The application targets Laravel 13 and PHP 8.3+. It uses Blade views and Laravel routes; preserve the existing module folders and route-name prefixes.

## Current implementation state

**This is currently an array/session-backed clickable prototype, not a database-backed implementation of the four modules.** Module demo values come from `app/Support/DemoData.php`; user interactions are generally held in the session or return prototype flash messages. The repository has Laravel's default `User` model and default framework migrations for users, sessions, cache, and jobs, but no application migrations/models for the module entities. Do not describe those default migrations as the EarlyConnect application database.

| Module | What is present in the prototype | Important boundary / next-agent check |
|---|---|---|
| P001 | Registration validation and a success redirect; demo parent/admin login; parent dashboard; profile and child list/create/edit/delete flows using session data. | Login is a role-in-session demo, not real authentication. Registration is not persisted. `RequireDemoRole` is a prototype middleware, not a production authorization boundary. |
| P002 | Screening start/form, draft save, submit and score calculation, result, history, detail, delete, and printable PDF view. Drafts and records are stored in session data; questions and sample history are supplied by `DemoData`. | No screening database persistence or feature-specific tests are present. Check ownership/access protection and route middleware before treating these routes as suitable for real user data. The project docs say M-CHAT-R content requires permission; do not add or reproduce licensed questionnaire content without approval. |
| P003 | Demo reminder list and simulated send; sample NGO dashboard and screening records; risk-level filtering; PDF/Excel actions return a prototype-only message. | Reminder settings are validated but not persisted. Reporting routes currently have no role middleware in their route file. Email delivery, scheduled reminders, and actual exports are not implemented. |
| P004 | Session-backed board/symbol/settings flows; Child Mode; feeling check-in/history; browser speech support. | `LockChildMode` protects the board's parent routes only, not every parent route in the application. The prototype exit password is a demo value. Confirm the desired scope and protections before any real-data release. |

Routes for all four modules and their Blade views/controllers exist, but that does not prove every use case has been fully clicked through or meets its spec. Verify the behavior for the exact task before reporting it complete. The current test tree contains Laravel example tests only; module-specific feature coverage has not been added.

## Documentation and decision sources

- [Project core specification](docs/EarlyConnectCore.md) describes the shared architecture, module boundaries, prototype behavior, and common contracts.
- [P001 specification](docs/module1.md), [P003 specification](docs/module3.md), and [P004 specification](docs/module4.md) record module-specific decisions and expected behavior.
- There is currently no `docs/module2.md`; use the screening source code and applicable shared guidance, and ask for a module spec/decision when requirements are not clear.
- [Correction suggestions](docs/CorrectionSuggestion.md) records issues and proposed corrections to the original design.
- `docs/EarlyConnectCore.md` identifies itself as the shared code spec, but some status statements in documents may be stale. Use code to report what is implemented and the specs to understand intended behavior. When they conflict, surface the conflict; do not silently invent a resolution. Respect explicit module decisions and unresolved PM/TBD questions.
- `readme.md` is still the generic Laravel starter README, not a reliable project setup or product spec.

## Safe continuation rules

1. Keep the clickable-prototype scope unless the user explicitly asks to begin the database-backed build. Do not add migrations, Eloquent domain models, mail delivery, or export packages just because a spec describes them as future work.
2. Before changing code, identify one module and one use case. Read this file, the relevant module doc, shared core guidance, and the affected code. Report contradictions and ask about decisions that materially affect behavior.
3. Keep changes inside the owning module when possible. Shared routes, layouts, configuration, dependencies, and cross-module contracts require coordination with the project owner.
4. Do not treat demo role/session checks as real security. Do not use real children's or family data in source, tests, screenshots, or commits. Preserve the screening-not-diagnosis disclaimer.
5. Add or update focused tests for behavior changed, and run the narrowest applicable checks. Report commands and failures honestly; a successful route listing is not proof that all screens work.
6. Do not claim a feature is complete from a view or route existing alone. Verify the user flow, validation, ownership/access behavior, and expected response.

## Suggested handoff sequence

1. Ask the project owner whether the immediate goal is to finish the clickable prototype or start the persistent-data phase.
2. If continuing the prototype, select a specific use case, compare its route/controller/view behavior with its acceptance checks, then fix only that slice and add focused tests where practical.
3. Resolve missing or conflicting module decisions with the owner before changing shared contracts or expanding scope.
4. If the owner approves a real database phase, first agree on the schema/authentication/ownership approach and module boundaries; migrate prototype flows deliberately rather than assuming existing session data is already persistent.
5. Update this handoff only when the verified project state or agreed decisions change.

## Copy/paste prompt for a future AI

> Read `master.md` first, then inspect the current code and the relevant module documentation before proposing changes. My task is: **[describe one module and one use case]**.
>
> First report: (1) what is implemented now, (2) what the spec expects, (3) conflicts or missing decisions, and (4) the smallest safe change. Do not assume the app uses a real database: preserve the session/array prototype unless I explicitly approve starting the database-backed phase. Do not change unrelated modules, shared contracts, or dependencies without explaining why and getting approval where needed. Implement only the agreed scope, add focused tests for changed behavior, run the relevant checks, and finish with changed files, verification results, and remaining blockers.
