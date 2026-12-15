# Module 4: Communication Board (P004)

Owner: Ahmad Muaz (Mec). Branch: `feature/CommAssist`. Use cases: UC007 (Visual Board), UC008 (Use Child Mode).
Source of names and rules: `Database Part 2` section 2.5 (data dictionary and business rules). Screens: SDD section 6.2.4 (Figma). Rules: `EarlyConnectCore.md` and my section of `CorrectionSuggestion.md`.
Phase: clickable prototype (no database, migrations, models or tests yet; demo data from arrays).

## 1. Scope decisions
- Removed for the prototype (PM decision, 15 Dec): custom image upload and recorded voice. In the prototype the parent picks an emoji as the picture, and the sound is always the words read aloud by the browser's text-to-speech.
- `audioFile` (recorded voice) from the SDD is not in DB P2. The sound of a symbol is its `speechText` read aloud in the board's voice (DB P2 rule 7).
- Kept: the board with four categories, add / edit / delete symbol, voice and volume settings, Child Mode, and leaving Child Mode with the parent's password.
- Parent Mode / Child Mode is a screen state kept in the session, not board data (DB P2 rule 9).
- Not built yet: NGO administrator moderation (view boards, remove an unsuitable symbol; DB P2 Q6, D2, process 7.6). Planned after the prototype.

## 2. Use cases
**UC007 Visual Board.** A logged-in parent opens the Communication Board from the dashboard. The board shows the parent's symbols as tiles, filtered by tabs (All, How I Feel, Needs, Activities, People). The parent adds a symbol (label, category, picture, words to read aloud), edits or deletes a symbol, and changes the board settings (voice and volume, with a Test sound button). Tapping a tile plays its sound so the parent can check it.

**UC008 Use Child Mode.** The parent presses Start Child Mode. Only the board is shown, with large tiles grouped by category tabs. The child taps a tile and hears its words. The child cannot change anything, and every parent page sends them back to the board. To leave, the parent presses Exit and enters the password. A wrong password shows "Incorrect password"; after 5 wrong tries the exit is locked for 60 seconds.

## 3. Screens and routes (route names start with `board.`)
| Screen (view in `resources/views/board/`) | Method and URL | Route name | Controller method |
|---|---|---|---|
| index.blade.php (Figma 6.2.4.1) | GET /board | board.index | CommunicationController@index |
| Board Settings popup (6.2.4.3) | PUT /board/settings | board.settings.update | CommunicationController@updateSettings |
| Add Symbol popup (6.2.4.2) | POST /board/symbols | board.symbols.store | CommunicationController@saveNewSymbol |
| Edit Symbol popup (6.2.4.2) | PUT /board/symbols/{symbolID} | board.symbols.update | CommunicationController@updateSymbol |
| (Delete in Edit popup) | DELETE /board/symbols/{symbolID} | board.symbols.destroy | CommunicationController@deleteSymbol |
| symbols/form.blade.php (fallback page) | GET /board/symbols/create | board.symbols.create | CommunicationController@createSymbol |
| symbols/form.blade.php (fallback page) | GET /board/symbols/{symbolID}/edit | board.symbols.edit | CommunicationController@editSymbol |
| (Start Child Mode button) | POST /board/child/enter | board.child.enter | CommunicationController@enterChildMode |
| child.blade.php (6.2.4.4, 6.2.4.5) | GET /board/child | board.child | CommunicationController@childBoard |
| (Unlock in password popup) | POST /board/child/exit | board.child.exit | CommunicationController@exitChildMode |

All routes are in `routes/modules/board.php`. All of them need the parent role (`RequireDemoRole:parent`). Every parent page also goes through `LockChildMode`, which sends the user back to the child board while Child Mode is on. Every `{symbolID}` is checked to belong to the logged-in parent's board.

Partials: `_tile.blade.php` (one symbol picture), `_speak.blade.php` (tap to speak with the browser's speech synthesis, using the board's voice and volume).

## 4. Validation and business rules (names from the DB P2 data dictionary)
| Field | Rule |
|---|---|
| label | required, text, max 50 characters |
| category | required, one of How I Feel, Needs, Activities, People (rule 5) |
| imageFile | real build: required, PNG or JPG (rules 4, 6). Prototype: required emoji from a fixed list |
| speechText | optional, max 100 characters; if empty, the label is read aloud (rule 7) |
| voice | required, one of the voices offered. Prototype: English (`en-GB`) or Bahasa Melayu (`ms-MY`) |
| volume | required, whole number 0 to 100 (rule 8) |
| exit password | prototype: demo password `1234`. Real build: checked with `Hash::check` against the parent's account password (rule 11) |

- Each parent owns at most one board; each board belongs to one parent (rule 1). A board holds zero or more symbols (rule 2).
- Only the parent, in Parent Mode, adds, edits or deletes symbols and changes the settings (rule 3).
- Child Mode is read-only: tapping plays a sound and stores nothing (rule 10).
- Leaving Child Mode: 5 wrong passwords lock the exit for 60 seconds.
- The NGO administrator can view a board and remove an unsuitable symbol, but cannot add, edit or change settings (rule 12). Not built yet.

## 5. Methods (class and method names)
- `CommunicationController`: `index`, `updateSettings`, `createSymbol`, `saveNewSymbol`, `editSymbol`, `updateSymbol`, `deleteSymbol`, `enterChildMode`, `childBoard`, `exitChildMode`
- `Symbol::setDetails()` (shared contract): in the prototype a private `setDetails()` helper in the controller copies the form fields onto a symbol.
- Form requests: `App\Http\Requests\Board\SymbolRequest`, `BoardSettingsRequest`.
- Middleware: `App\Http\Middleware\Board\LockChildMode`.
- Models (real build): `CommunicationBoard` (table `communication_boards`: boardID, parentID unique, adminID, voice, volume) and `Symbol` (table `symbols`: symbolID, boardID, label, imageFile, category, speechText). ParentUser hasOne CommunicationBoard; CommunicationBoard hasMany Symbol; NGOAdmin manages many boards. No repository classes.
- Prototype data: P004 section of `app/Support/DemoData.php` (`board()`, `symbolCategories()`, `symbolEmojis()`, `symbols()`, `childModeExitPassword()`). Changes are kept in the session until logout.

## 6. Checks that prove it works (prototype: click-through)
1. Log in as Parent, open Communication Board from the dashboard: 20 demo symbols in four categories.
2. Tabs filter the tiles; tapping a tile speaks its words.
3. Add Symbol: saving empty shows "Please fill in all fields"; a valid symbol appears on the board.
4. Edit a symbol (pencil): changes are saved; Delete symbol removes it.
5. Board Settings: Test sound uses the chosen voice and volume; Save shows "Settings saved".
6. Start Child Mode: only the board is shown; opening /board or /board/symbols/create goes back to the child board.
7. Exit with a wrong password shows "Incorrect password"; after 5 tries the exit is locked; `1234` returns to the parent board.
8. No dead buttons and no error page in UC007 and UC008.

Later (real build) feature tests: `tests/Feature/Board/SymbolTest`, `BoardSettingsTest`, `ChildModeTest`, `ChildModeLockTest`, `SymbolOwnershipTest`.

## 7. Questions for the PM
1. Child Mode should block **all** parent pages, not only the board pages. Can the PM register `LockChildMode` for every parent route?
2. Where and when should the NGO administrator moderation screen go (with the admin dashboard in Reporting)?
3. Which voices should the real build offer (for example Female - English, Female - Bahasa Melayu)?
4. Image upload in the real build: storage folder and size limit (1 MB?).
5. The board record is created the first time a parent opens the board (DB P2 E1). Which `adminID` does it get?
6. The board pages use their own Figma frame (top bar and sidebar). Switch to `layouts.app` when the PM fills it?
