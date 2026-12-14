# EarlyConnectCore

Master spec for the Laravel skeleton and the rules every member (and their AI) follows.
**Where this differs from the SDD, this file wins for code. Anything marked TBD: ask the PM, do not invent.**

## 1. Product
Web app (phone and desktop) for early autism **screening**, not diagnosis. Roles: **Parent**, **NGO Administrator** (seeded, no public registration). Children only use Child Mode under supervision.

| Module | Use cases | Scope |
|---|---|---|
| Account (P001) | UC001, UC002 | Register, email verification, login/logout, password reset, parent and child profiles (BPPOKU Bahagian A) |
| Screening (P002) | UC003, UC004 | 20 M-CHAT-R questions, age check, save/resume draft, score, history, record detail, parent PDF |
| Reporting (P003) | UC005, UC006 | In-app and email reminders (incomplete screening, re-screening, follow-up), NGO dashboard, risk filter, PDF/Excel export |
| Board (P004) | UC007, UC008 | Symbol board, "How I Feel" category, voice/volume, tap to speak, offline use, Child Mode |

Out of scope: diagnosis, therapy activities, native mobile app.

## 2. Stack and architecture
Laragon, PHP 8.3+, Laravel 13, MySQL, Blade. No SPA framework. New packages need PM approval.

Route > Middleware (login, role) > Controller > Eloquent Model > Blade View

- Model = data and business rules. SDD "Domain", "Data Access" and every "Repository" are **Eloquent models**. Create no Repository classes.
- Controller = validate (Form Request), call model, return view. SDD "Access Checker" = middleware and policies.
- Mail Sender = Laravel Mail (`MAIL_MAILER=log` locally).

## 3. Skeleton (PM builds this once, before anyone else codes)
```
composer create-project laravel/laravel earlyconnect
app/Models/
app/Http/Controllers/{Account,Screening,Reporting,Board}/
app/Http/Requests/{Account,Screening,Reporting,Board}/
app/Events/ScreeningCompleted.php
routes/web.php                      (only requires the four files below)
routes/modules/{account,screening,reporting,board}.php
resources/views/layouts/{app,child}.blade.php
resources/views/{account,screening,reporting,board}/
database/{migrations,seeders}/
tests/Feature/{Account,Screening,Reporting,Board}/
docs/EarlyConnectCore.md
```
Also: two guards (`parent`, `admin`), seeders (1 admin, 1 parent, 1 child, 20 **placeholder** questions), one empty page per module.
**Skeleton is done when** all 4 laptops run `php artisan migrate --seed` and `php artisan test` with no errors.

## 4. Database
Global ERD plus columns the SDD needs (marked *). Types are proposed; check the data dictionary.
Primary keys keep ERD names (set `$primaryKey`). All tables have timestamps.

| Model | Table | Columns |
|---|---|---|
| ParentUser | parents | parentID, fullName, email unique, password, phoneNumber, consentGiven |
| NGOAdmin | ngo_admins | adminID, fullName, email unique, password |
| Child | children | childID, parentID, adminID null, fullName, gender, dateOfBirth |
| Screening | screenings | screeningID, childID, adminID null, screeningDate, totalScore null, riskLevel null, status* (draft/completed) |
| ScreeningQuestion | screening_questions | questionID, adminID null, questionText, isReverseScored |
| ScreeningAnswer | screening_answers | answerID, screeningID, questionID, answer, scoreValue null; unique (screeningID, questionID) |
| Reminder | reminders | reminderID, parentID, childID, reminderType, isEnabled, dueDate, method* (in-app/email), sentAt* null |
| CommunicationBoard | communication_boards | boardID, parentID unique, adminID null, mode*, voice, volume |
| Symbol | symbols | symbolID, boardID, label, imageFile, category, speechText null, soundFile* null |

`Parent` is reserved in PHP, so the class is `ParentUser`. Passwords use the `hashed` cast. Framework columns (`email_verified_at`, `remember_token`, reset tokens) are allowed.

## 5. Shared contracts (do not rename)
| Owner | Class | Methods |
|---|---|---|
| P001 | AccountController, ProfileController | register, verify, login, logout, reset; create/update profiles |
| P002 | Screening | calculateScore(), determineRiskLevel() |
| P002 | ScreeningController | startScreening(), saveScreeningDraft(), submitScreening(), viewScreeningHistory() |
| P003 | ReminderController | updateReminderSetting(), sendReminder() |
| P003 | ReportController | filterByRisk(), generateReport() |
| P004 | Symbol | setDetails() |
| P004 | CommunicationController | saveNewSymbol(), exitChildMode() |

- Old repository methods become model scopes or Eloquent calls (drafts, completed records, questions, children, symbols by board).
- Relationships: ParentUser hasMany children and reminders, hasOne board; Child hasMany screenings; Screening hasMany answers; board hasMany symbols.
- Risk values: `Low` (0-2), `Moderate` (3-7), `High` (8-20). Items 2, 5, 12: "Yes" scores 1; all others: "No" scores 1.
- Screening age: 16 to 30 months.
- P002 fires `ScreeningCompleted`; P003 listens.
- Route names start `account.`, `screening.`, `reporting.`, `board.`.

## 6. Security and legal
- Every record ID in a URL is checked for ownership. A parent sees only their own family; admin pages need the admin guard.
- Child Mode blocks all other pages until the parent's password is entered (rate-limited).
- Never commit `.env` or real children's data.
- Results say "screening, not a diagnosis"; Moderate and High advise Klinik Kesihatan or hospital.
- **M-CHAT-R is copyrighted.** Electronic use needs the authors' permission (mchatscreen.com). Placeholders only until granted.

## 7. Git and ownership
`module branch` > PR > `testing/main` > PR > `main`. Another member reviews. Pull `testing/main` daily.
PM only: migrations, `routes/web.php`, layouts, config, composer.json, this file. Members: their own module folders. Model changes outside your module need a PR to its owner.

## 8. Each member's module file
Write `docs/moduleX.md` from **your own** SDD section (user stories, Chapter 4 tables), using:
1. Use cases, one short paragraph each (not the full 30 pages of stories)
2. Screens and routes
3. Validation and business rules
4. Methods (names from section 5)
5. Tests that prove it works
6. Questions for the PM

AI prompt: "Read EarlyConnectCore.md, moduleX.md and my module section of CorrectionSuggestion.md. List conflicts and missing information first. Then plan one use case. Do not change shared files."

## 9. TBD
M-CHAT-R Follow-Up in scope? Excel export needed, or PDF only? Is NGOAdmin really linked to boards and children? Reminder timing. Child profile fields.

# EarlyConnectCore

Master spec for the Laravel skeleton and the rules every member (and their AI) follows.
**Where this differs from the SDD, this file wins for code. Anything marked TBD: ask the PM, do not invent.**

## 1. Product
Web app (phone and desktop) for early autism **screening**, not diagnosis. Roles: **Parent**, **NGO Administrator** (seeded, no public registration). Children only use Child Mode under supervision.

| Module | Use cases | Scope |
|---|---|---|
| Account (P001) | UC001, UC002 | Register, email verification, login/logout, password reset, parent and child profiles (BPPOKU Bahagian A) |
| Screening (P002) | UC003, UC004 | 20 M-CHAT-R questions, age check, save/resume draft, score, history, record detail, parent PDF |
| Reporting (P003) | UC005, UC006 | In-app and email reminders (incomplete screening, re-screening, follow-up), NGO dashboard, risk filter, PDF/Excel export |
| Board (P004) | UC007, UC008 | Symbol board, "How I Feel" category, voice/volume, tap to speak, offline use, Child Mode |

Out of scope: diagnosis, therapy activities, native mobile app.

## 2. Stack and architecture
Laragon, PHP 8.3+, Laravel 13, MySQL, Blade. No SPA framework. New packages need PM approval.

Route > Middleware (login, role) > Controller > Eloquent Model > Blade View

- Model = data and business rules. SDD "Domain", "Data Access" and every "Repository" are **Eloquent models**. Create no Repository classes.
- Controller = validate (Form Request), call model, return view. SDD "Access Checker" = middleware and policies.
- Mail Sender = Laravel Mail (`MAIL_MAILER=log` locally).

## 3. Skeleton (PM builds this once, before anyone else codes)
```
composer create-project laravel/laravel earlyconnect
app/Models/
app/Http/Controllers/{Account,Screening,Reporting,Board}/
app/Http/Requests/{Account,Screening,Reporting,Board}/
app/Events/ScreeningCompleted.php
routes/web.php                      (only requires the four files below)
routes/modules/{account,screening,reporting,board}.php
resources/views/layouts/{app,child}.blade.php
resources/views/{account,screening,reporting,board}/
database/{migrations,seeders}/
tests/Feature/{Account,Screening,Reporting,Board}/
docs/EarlyConnectCore.md
```
Also: two guards (`parent`, `admin`), seeders (1 admin, 1 parent, 1 child, 20 **placeholder** questions), one empty page per module.
**Skeleton is done when** all 4 laptops run `php artisan migrate --seed` and `php artisan test` with no errors.

## 4. Database
Global ERD plus columns the SDD needs (marked *). Types are proposed; check the data dictionary.
Primary keys keep ERD names (set `$primaryKey`). All tables have timestamps.

| Model | Table | Columns |
|---|---|---|
| ParentUser | parents | parentID, fullName, email unique, password, phoneNumber, consentGiven |
| NGOAdmin | ngo_admins | adminID, fullName, email unique, password |
| Child | children | childID, parentID, adminID null, fullName, gender, dateOfBirth |
| Screening | screenings | screeningID, childID, adminID null, screeningDate, totalScore null, riskLevel null, status* (draft/completed) |
| ScreeningQuestion | screening_questions | questionID, adminID null, questionText, isReverseScored |
| ScreeningAnswer | screening_answers | answerID, screeningID, questionID, answer, scoreValue null; unique (screeningID, questionID) |
| Reminder | reminders | reminderID, parentID, childID, reminderType, isEnabled, dueDate, method* (in-app/email), sentAt* null |
| CommunicationBoard | communication_boards | boardID, parentID unique, adminID null, mode*, voice, volume |
| Symbol | symbols | symbolID, boardID, label, imageFile, category, speechText null, soundFile* null |

`Parent` is reserved in PHP, so the class is `ParentUser`. Passwords use the `hashed` cast. Framework columns (`email_verified_at`, `remember_token`, reset tokens) are allowed.

## 5. Shared contracts (do not rename)
| Owner | Class | Methods |
|---|---|---|
| P001 | AccountController, ProfileController | register, verify, login, logout, reset; create/update profiles |
| P002 | Screening | calculateScore(), determineRiskLevel() |
| P002 | ScreeningController | startScreening(), saveScreeningDraft(), submitScreening(), viewScreeningHistory() |
| P003 | ReminderController | updateReminderSetting(), sendReminder() |
| P003 | ReportController | filterByRisk(), generateReport() |
| P004 | Symbol | setDetails() |
| P004 | CommunicationController | saveNewSymbol(), exitChildMode() |

- Old repository methods become model scopes or Eloquent calls (drafts, completed records, questions, children, symbols by board).
- Relationships: ParentUser hasMany children and reminders, hasOne board; Child hasMany screenings; Screening hasMany answers; board hasMany symbols.
- Risk values: `Low` (0-2), `Moderate` (3-7), `High` (8-20). Items 2, 5, 12: "Yes" scores 1; all others: "No" scores 1.
- Screening age: 16 to 30 months.
- P002 fires `ScreeningCompleted`; P003 listens.
- Route names start `account.`, `screening.`, `reporting.`, `board.`.

## 6. Security and legal
- Every record ID in a URL is checked for ownership. A parent sees only their own family; admin pages need the admin guard.
- Child Mode blocks all other pages until the parent's password is entered (rate-limited).
- Never commit `.env` or real children's data.
- Results say "screening, not a diagnosis"; Moderate and High advise Klinik Kesihatan or hospital.
- **M-CHAT-R is copyrighted.** Electronic use needs the authors' permission (mchatscreen.com). Placeholders only until granted.

## 7. Git and ownership
`module branch` > PR > `testing/main` > PR > `main`. Another member reviews. Pull `testing/main` daily.
PM only: migrations, `routes/web.php`, layouts, config, composer.json, this file. Members: their own module folders. Model changes outside your module need a PR to its owner.

## 8. Each member's module file
Write `docs/moduleX.md` from **your own** SDD section (user stories, Chapter 4 tables), using:
1. Use cases, one short paragraph each (not the full 30 pages of stories)
2. Screens and routes
3. Validation and business rules
4. Methods (names from section 5)
5. Tests that prove it works
6. Questions for the PM

AI prompt: "Read EarlyConnectCore.md, moduleX.md and my module section of CorrectionSuggestion.md. List conflicts and missing information first. Then plan one use case. Do not change shared files."

## 9. TBD
M-CHAT-R Follow-Up in scope? Excel export needed, or PDF only? Is NGOAdmin really linked to boards and children? Reminder timing. Child profile fields.

## 0. CURRENT PHASE: clickable prototype (overrides sections 3, 4 and 6 where they differ)
Goal: every button and link leads somewhere or shows a visible response. No dead buttons.
- **No database, migrations, models or tests yet.** Dummy data comes from arrays in `app/Support/DemoData.php`.
- `.env`: `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`.
- Keep the same folders, controllers, route files, route names and layouts, so the real build reuses them.
- Login is fake: two buttons, "Enter as Parent" and "Enter as Admin", store the role in the session.
- Forms redirect with a success message. Nothing is saved permanently; email and PDF/Excel buttons show "Prototype only".
- Screening uses 20 placeholder questions. Child Mode exit accepts the demo password `1234`.
- **Done when:** all four laptops open the site and can click through UC001 to UC008 without an error page.