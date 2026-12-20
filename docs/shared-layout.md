# Shared layout (`resources/views/layouts/app.blade.php`)

One top bar + sidebar for all modules, matching the SDD section 6 screens.
It shows the **parent** sidebar (Dashboard, Child Profiles, M-CHAT-R Screening, Screening History, Reminders, Communication Board, Settings, Logout) or the **NGO admin** sidebar (NGO Dashboard, Screening Records, Logout), depending on the demo role in the session.
Sidebar links use these route names; if a route does not exist yet the link goes to a "Coming soon" page (`account.soon`):
`account.dashboard`, `account.children.index`, `screening.index`, `screening.history`, `reporting.reminders`, `board.index`, `reporting.dashboard`, `reporting.records`.
**Screening owner:** please name your routes `screening.index` and `screening.history`, or tell P001 the names you use.

## How to switch one of your pages

1. First line: `@extends('layouts.app')` (not `account._base`).
2. Add `@section('title', 'Your page name')`.
3. Put the page in `@section('content') ... @endsection`.
4. Delete your own `<!DOCTYPE>`, `<html>`, `<head>`, `<body>`, top bar and sidebar.
5. Page-only CSS: `@push('styles') <style> ... </style> @endpush`. Page-only JavaScript: `@push('scripts') <script> ... </script> @endpush`.
6. Delete the outer wrapper that sets `min-height:100vh`, `padding` or a page background (the layout already gives padding and the cream background).
7. Bootstrap 5.3 and the fonts (Lora, Nunito) are already loaded. Colours are CSS variables: `--ec-bg`, `--ec-card`, `--ec-green`, `--ec-ink`, `--ec-muted`, `--ec-line`. Useful classes: `btn-ec`, `btn-ec-outline`, `ec-panel`.

Pages that must be full screen with no navigation (Board **Child Mode**) keep using `layouts/child.blade.php`.

## Where each module is now

| Module | Files to switch |
|---|---|
| P001 Account | done in this change |
| P002 Screening | all its views |
| P003 Reporting | `reporting/dashboard`, `records`, `reminders` (already `@extends('layouts.app')`; only delete the outer wrapper) |
| P004 Board | `board/index` (full HTML page with its own sidebar: move the content into `@section('content')`, its CSS into `@push('styles')`, remove its sidebar/top bar), `board/symbols/form` (change `account._base` to `layouts.app`) |
