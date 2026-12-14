# CorrectionSuggestion

Apply your module's section **before** writing moduleX.md. For code, EarlyConnectCore.md wins over the SDD.
Based on the text of the pictures-removed SDD; class and sequence diagrams were not checked.

## All modules
**Change**
- [ ] "Domain" + "Data Access" + every Repository/DAO = Eloquent models (SDD uses both "Repository" and "DAO" names)
- [ ] Table 3.1: "seven classes" to nine (add ScreeningQuestion, ScreeningAnswer)
- [ ] Privacy paragraph: NGO Admin also sees records, so not "only the Parent"
- [ ] "vice verse" to "vice versa"; fix clashing table and figure numbers (two Table 4.2.4.2; Screening sequence figures numbered 4.2.3.x)

**Delete**
- [ ] Repository classes from class tables, package and sequence diagrams

## P001 User Management
**Change**
- [ ] AccessChecker to shared middleware
- [ ] AccountRepository calls to `ParentUser` / `NGOAdmin`

**Delete**
- [ ] AccountRepository

**Add**
- [ ] Method tables for register, verify email, login, reset password, parent and child profile (none in the file sent)
- [ ] Consent check, login rate limit, seeded admin

## P002 Screening
**Change**
- [ ] Save answers as `ScreeningAnswer` rows, not an `answers` column
- [ ] Draft and submit must update the **same** screening row. As written, each save inserts a new one and leaves old drafts behind
- [ ] Typos: `findDarftByChild`, `ScreenResultScreen`, `ScreenFormScreen`, `risklevel`, `SET records == 0`

**Delete**
- [ ] ScreeningRepository

**Add**
- [ ] `status` (draft/completed) to the data design
- [ ] Reminder trigger (`ScreeningCompleted` event) for draft, Moderate and High; the submit algorithm has none
- [ ] Record detail and parent PDF methods
- [ ] M-CHAT-R permission from the authors

## P003 Reporting & Notification
**Change**
- [ ] `reminderDate` to `dueDate` (ERD name)
- [ ] A parent has many reminders: update by `reminderID`, not `findByParent`
- [ ] `sendReminder()` becomes a scheduled command
- [ ] "Screening subsystem (P003)" to P002

**Delete**
- [ ] ReminderRepository, `ReminderDAO`, `ScreeningDAO`

**Add**
- [ ] `sentAt` so a reminder is not emailed again every run
- [ ] `method` (in-app/email) and the in-app display
- [ ] `getStatistics()` specification, period filter, Excel export (Scope promises both)
- [ ] Incomplete-screening reminder

## P004 Communication Board
**Change**
- [ ] Take the parent from the login session, not a submitted `parentID`
- [ ] Password check uses `Hash::check`

**Delete**
- [ ] BoardRepository, SymbolRepository

**Add**
- [ ] Enter Child Mode, lock all other pages, rate-limit exit
- [ ] Edit/delete symbol, upload validation, voice and volume settings
- [ ] Sound file column (class table mentions sound; ERD has none)
- [ ] "How I Feel" category and offline audio (both promised in the SDD)
