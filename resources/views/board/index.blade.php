{{-- Communication Board, Parent Mode (UC007). Figma 6.2.4.1 (board), 6.2.4.2 (add/edit symbol), 6.2.4.3 (board settings).
     Add/Edit Symbol and Board Settings open as popups on this page. --}}
@php
    $allSymbols = collect($symbolsByCategory)->flatten(1);
    $errorsFor = fn (array $fields) => collect($fields)->contains(fn ($f) => $errors->has($f));
    $openSymbol = $errorsFor(['label', 'category', 'speechText', 'emoji']);
    $openSettings = $errorsFor(['voice', 'volume']);
    $sidebar = [
        ['account.dashboard', 'Dashboard', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        ['account.children.index', 'Child Profiles', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0'],
        ['screening.index', 'M-CHAT-R Screening', 'M9 4h6v3H9zM6 6h12v15H6zM9 12h6M9 16h4'],
        ['screening.history', 'Screening History', 'M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5M12 7v5l3 3'],
        ['reporting.reminders', 'Reminders', 'M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21h4'],
        ['board.index', 'Communication Board', 'M4 5h16v11H8l-4 4zM8 9h8M8 12h5'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Communication Board - EarlyConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F6F3EC; --panel: #FBFAF5; --card: #FDFCF8; --line: #ECE7DC; --ink: #2F3E34; --muted: #6B756E;
            --sage: #DCE7D8; --sage-ink: #2F4A35; --sage-line: #8FB08A; --tile-bg: #F7EFDD; --red: #C8463D;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font-family: 'Nunito', system-ui, -apple-system, 'Segoe UI', sans-serif; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        .serif { font-family: Georgia, 'Times New Roman', serif; font-weight: 500; }

        /* Top bar */
        .topbar { height: 72px; background: var(--panel); border-bottom: 1px solid var(--line); display: flex;
                  align-items: center; justify-content: space-between; padding: 0 32px; position: sticky; top: 0; z-index: 5; }
        .brand { display: flex; align-items: center; gap: 10px; font-size: 21px; font-weight: 700; }
        .account { display: flex; align-items: center; gap: 22px; }
        .account .divider { width: 1px; height: 36px; background: var(--line); }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: #F3DEDB; display: flex; align-items: center; justify-content: center; }
        .account small { display: block; color: var(--muted); font-size: 12px; }

        /* Sidebar */
        .layout { display: flex; min-height: calc(100vh - 72px); }
        .sidebar { width: 248px; background: var(--panel); border-right: 1px solid var(--line); padding: 20px 12px;
                   display: flex; flex-direction: column; justify-content: space-between; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 12px; border-radius: 10px;
                    color: var(--muted); font-size: 14px; font-weight: 600; margin-bottom: 4px; width: 100%;
                    background: none; border: 0; cursor: pointer; text-align: left; }
        .nav-item:hover { background: #F1EFE7; }
        .nav-item.active { background: var(--sage); color: var(--sage-ink); }
        .nav-item.disabled { opacity: .5; cursor: default; }
        .nav-bottom { border-top: 1px solid var(--line); padding-top: 12px; }

        /* Main */
        main { flex: 1; padding: 36px 40px; }
        .head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 26px; }
        .head h1 { font-size: 36px; margin: 0 0 8px; }
        .head p { margin: 0; color: var(--muted); font-size: 14px; }
        .btn { border-radius: 10px; padding: 12px 20px; font-size: 14px; font-weight: 600; cursor: pointer; border: 1px solid var(--line); background: #fff; color: var(--ink); }
        .btn-sage { background: var(--sage); border-color: var(--sage); color: var(--sage-ink); }
        .btn-row { display: flex; gap: 12px; }

        .tabs { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 26px; }
        .tab { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 11px 17px; font-size: 14px; color: var(--muted); cursor: pointer; }
        .tab.active { background: var(--sage); border-color: var(--sage); color: var(--sage-ink); font-weight: 700; }

        .grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 17px; }
        .tile { position: relative; background: var(--card); border: 1px solid var(--line); border-radius: 16px; min-height: 194px;
                display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 18px; cursor: pointer; }
        .tile .pic { width: 88px; height: 88px; border-radius: 18px; background: var(--tile-bg); display: flex; align-items: center; justify-content: center; }
        .tile .label { font-size: 17px; font-weight: 700; }
        .tile .edit { position: absolute; top: 10px; right: 10px; width: 28px; height: 28px; border-radius: 50%;
                      background: #F0EEE7; border: 0; display: flex; align-items: center; justify-content: center; cursor: pointer; }
        .tile.add { border: 2px dashed var(--sage-line); background: transparent; color: #4E6B4F; font-weight: 700; font-size: 16px; gap: 10px; }
        .hidden { display: none !important; }

        /* Popups */
        .overlay { position: fixed; inset: 0; background: rgba(110, 120, 105, .55); display: none; align-items: center; justify-content: center; padding: 16px; z-index: 10; }
        .overlay.open { display: flex; }
        .dialog { background: var(--card); border-radius: 18px; padding: 28px 30px; width: 440px; max-width: 100%; max-height: 92vh; overflow-y: auto; }
        .dialog.wide { width: 480px; }
        .dialog h2 { font-size: 24px; margin: 0 0 20px; }
        .field { margin-bottom: 16px; }
        .field label, .field .lbl { display: block; font-weight: 700; font-size: 14px; margin-bottom: 7px; }
        .field input[type=text], .field select { width: 100%; border: 1px solid var(--line); border-radius: 10px; padding: 11px 13px; font: inherit; font-size: 15px; background: #fff; color: var(--ink); }
        .field .invalid { border-color: var(--red) !important; }
        .err { color: var(--red); font-size: 13px; margin-top: 5px; }
        .hint { color: var(--muted); font-size: 12px; margin-top: 5px; }
        .emoji-grid { display: grid; grid-template-columns: repeat(8, 1fr); gap: 6px; border: 1px dashed #D8D3C6; border-radius: 12px; padding: 10px; }
        .emoji-grid.invalid { border-color: var(--red); }
        .emoji-opt input { display: none; }
        .emoji-opt span { display: flex; align-items: center; justify-content: center; height: 40px; border-radius: 9px; font-size: 24px; cursor: pointer; }
        .emoji-opt input:checked + span { background: var(--sage); outline: 2px solid var(--sage-line); }
        .dialog-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; align-items: center; }
        .dialog-actions .left { margin-right: auto; }
        .link-danger { background: none; border: 0; color: var(--red); font-weight: 600; cursor: pointer; padding: 0; font-size: 14px; }
        .range-row { display: flex; justify-content: space-between; font-weight: 700; font-size: 14px; margin-bottom: 8px; }
        input[type=range] { width: 100%; accent-color: #7FA37A; }

        .toast { position: fixed; right: 24px; bottom: 24px; background: #fff; border-radius: 12px; padding: 14px 18px;
                 box-shadow: 0 6px 24px rgba(0,0,0,.08); display: flex; gap: 10px; align-items: center; font-size: 15px; z-index: 20; }
        .toast .tick { width: 24px; height: 24px; border-radius: 50%; background: #5E9A5E; display: flex; align-items: center; justify-content: center; }

        @media (max-width: 1100px) { .grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 760px) { .sidebar { display: none; } main { padding: 20px; } .grid { grid-template-columns: repeat(2, 1fr); } .head { flex-direction: column; } }
    </style>
</head>
<body>

<header class="topbar">
    <a href="{{ route('account.dashboard') }}" class="brand">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#4E6B4F" stroke-width="1.8"><path d="M12 21v-9M12 12c0-4 3-7 7-7 0 4-3 7-7 7zM12 14c0-3-2.5-5.5-6-5.5 0 3 2.5 5.5 6 5.5z"/></svg>
        EarlyConnect
    </a>
    <div class="account">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6B756E" stroke-width="1.8"><path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21h4"/></svg>
        <span class="divider"></span>
        <span class="avatar"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6B756E" stroke-width="1.8"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0"/></svg></span>
        <span style="font-weight:700; font-size:14px;">Parent account<small>Parent</small></span>
    </div>
</header>

<div class="layout">
    <aside class="sidebar">
        <nav>
            @foreach ($sidebar as [$routeName, $label, $icon])
                @php $svg = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="'.$icon.'"/></svg>'; @endphp
                @if (Route::has($routeName))
                    <a href="{{ route($routeName) }}" class="nav-item {{ $routeName === 'board.index' ? 'active' : '' }}">{!! $svg !!} {{ $label }}</a>
                @else
                    <span class="nav-item disabled" title="Coming soon">{!! $svg !!} {{ $label }}</span>
                @endif
            @endforeach
        </nav>
        <div class="nav-bottom">
            <a href="{{ route('account.profile.edit') }}" class="nav-item">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg>
                Settings
            </a>
            <form method="POST" action="{{ route('account.logout') }}">
                @csrf
                <button type="submit" class="nav-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main>
        <div class="head">
            <div>
                <h1 class="serif">Communication Board</h1>
                <p>Set up your child's communication board</p>
            </div>
            <div class="btn-row">
                <button type="button" class="btn" onclick="openSettings()">Board Settings</button>
                <form method="POST" action="{{ route('board.child.enter') }}">
                    @csrf
                    <button type="submit" class="btn btn-sage">Start Child Mode</button>
                </form>
            </div>
        </div>

        <div class="tabs">
            <button type="button" class="tab active" data-cat="All">All</button>
            @foreach (array_keys($symbolsByCategory) as $category)
                <button type="button" class="tab" data-cat="{{ $category }}">{{ $category }}</button>
            @endforeach
        </div>

        <div class="grid">
            @foreach ($allSymbols as $symbol)
                <div class="tile" data-cat="{{ $symbol['category'] }}" title="Tap to hear"
                     onclick="speakSymbol(@js($symbol['speechText'] ?? $symbol['label']))">
                    <button type="button" class="edit" aria-label="Edit {{ $symbol['label'] }}"
                            onclick="event.stopPropagation(); openEdit(@js($symbol))">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6B756E" stroke-width="2"><path d="M17 3a2.8 2.8 0 0 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg>
                    </button>
                    <span class="pic">@include('board._tile', ['symbol' => $symbol, 'size' => '48px'])</span>
                    <span class="label">{{ $symbol['label'] }}</span>
                </div>
            @endforeach
            <button type="button" class="tile add" onclick="openAdd()">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#7FA37A" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                Add Symbol
            </button>
        </div>
    </main>
</div>

{{-- Add / Edit Symbol popup (Figma 6.2.4.2) --}}
<div class="overlay {{ $openSymbol ? 'open' : '' }}" id="symbol-overlay">
    <div class="dialog wide" role="dialog" aria-labelledby="symbol-title">
        <h2 class="serif" id="symbol-title">{{ old('editSymbolID') ? 'Edit Symbol' : 'Add Symbol' }}</h2>
        <form method="POST" id="symbol-form"
              action="{{ old('editSymbolID') ? route('board.symbols.update', old('editSymbolID')) : route('board.symbols.store') }}">
            @csrf
            <input type="hidden" name="_method" id="symbol-method" value="{{ old('editSymbolID') ? 'PUT' : 'POST' }}">
            <input type="hidden" name="editSymbolID" id="edit-id" value="{{ old('editSymbolID') }}">

            <div class="field">
                <label for="label">Label</label>
                <input type="text" id="label" name="label" maxlength="50" value="{{ old('label') }}" class="{{ $errors->has('label') ? 'invalid' : '' }}">
                @error('label')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="category">Category</label>
                <select id="category" name="category" class="{{ $errors->has('category') ? 'invalid' : '' }}">
                    @foreach (array_keys($symbolsByCategory) as $category)
                        <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                @error('category')<div class="err">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <span class="lbl">Picture</span>
                <div class="emoji-grid {{ $errors->has('emoji') ? 'invalid' : '' }}">
                    @foreach ($emojis as $emoji)
                        <label class="emoji-opt">
                            <input type="radio" name="emoji" value="{{ $emoji }}" @checked(old('emoji') === $emoji)>
                            <span>{{ $emoji }}</span>
                        </label>
                    @endforeach
                </div>
                @error('emoji')<div class="err">{{ $message }}</div>@enderror
                <div class="hint">Prototype: choose a picture. Uploading a PNG or JPG comes in the real build.</div>
            </div>

            <div class="field">
                <label for="speechText">Sound: words to read aloud</label>
                <input type="text" id="speechText" name="speechText" maxlength="100" value="{{ old('speechText') }}" placeholder="Words to read aloud">
                @error('speechText')<div class="err">{{ $message }}</div>@enderror
                <div class="hint">If empty, the label is read aloud.</div>
            </div>

            <div class="dialog-actions">
                <button type="button" class="link-danger left hidden" id="delete-btn" onclick="deleteSymbol()">Delete symbol</button>
                <button type="button" class="btn" onclick="closeOverlay('symbol-overlay')">Cancel</button>
                <button type="submit" class="btn btn-sage">Save</button>
            </div>
        </form>
        <form method="POST" id="delete-form" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

{{-- Board Settings popup (Figma 6.2.4.3) --}}
<div class="overlay {{ $openSettings ? 'open' : '' }}" id="settings-overlay">
    <div class="dialog" role="dialog" aria-labelledby="settings-title">
        <h2 class="serif" id="settings-title">Board Settings</h2>
        <form method="POST" action="{{ route('board.settings.update') }}">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="voice">Voice</label>
                <select id="voice" name="voice">
                    <option value="en-GB" @selected(old('voice', $board['voice']) === 'en-GB')>English</option>
                    <option value="ms-MY" @selected(old('voice', $board['voice']) === 'ms-MY')>Bahasa Melayu</option>
                </select>
                @error('voice')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <div class="range-row"><span>Volume</span><span><span id="volume-value">{{ old('volume', $board['volume']) }}</span>%</span></div>
                <input type="range" id="volume" name="volume" min="0" max="100" step="5" value="{{ old('volume', $board['volume']) }}"
                       oninput="document.getElementById('volume-value').textContent = this.value">
                @error('volume')<div class="err">{{ $message }}</div>@enderror
            </div>
            <button type="button" class="btn" onclick="testSound()" style="display:flex; gap:8px; align-items:center;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 5 6 9H3v6h3l5 4z"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/></svg>
                Test sound
            </button>
            <div class="dialog-actions">
                <button type="button" class="btn" onclick="closeOverlay('settings-overlay')">Cancel</button>
                <button type="submit" class="btn btn-sage">Save</button>
            </div>
        </form>
    </div>
</div>

@if (session('status') || session('notice'))
    <div class="toast" id="toast">
        <span class="tick"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg></span>
        {{ session('status') ?? session('notice') }}
    </div>
@endif

<div id="speak-warning" class="toast hidden" style="left:24px; right:auto;"></div>

@include('board._speak')
<script>
    const routes = {
        store: @js(route('board.symbols.store')),
        update: @js(route('board.symbols.update', '__ID__')),
        destroy: @js(route('board.symbols.destroy', '__ID__')),
    };

    // Category tabs (All shows everything)
    document.querySelectorAll('.tab').forEach(tab => tab.addEventListener('click', () => {
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        document.querySelectorAll('.tile[data-cat]').forEach(tile => {
            tile.classList.toggle('hidden', tab.dataset.cat !== 'All' && tile.dataset.cat !== tab.dataset.cat);
        });
    }));

    function openOverlay(id) { document.getElementById(id).classList.add('open'); }
    function closeOverlay(id) { document.getElementById(id).classList.remove('open'); }
    document.querySelectorAll('.overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open'); }));

    function fillSymbolForm(symbol) {
        const form = document.getElementById('symbol-form');
        form.querySelectorAll('.invalid').forEach(el => el.classList.remove('invalid'));
        form.querySelectorAll('.err').forEach(el => el.remove());
        document.getElementById('label').value = symbol ? symbol.label : '';
        document.getElementById('category').value = symbol ? symbol.category : document.querySelector('.tab.active').dataset.cat === 'All'
            ? @js(array_key_first($symbolsByCategory)) : document.querySelector('.tab.active').dataset.cat;
        document.getElementById('speechText').value = symbol && symbol.speechText ? symbol.speechText : '';
        form.querySelectorAll('input[name=emoji]').forEach(r => r.checked = symbol ? r.value === symbol.emoji : false);
    }

    function openAdd() {
        fillSymbolForm(null);
        document.getElementById('symbol-title').textContent = 'Add Symbol';
        document.getElementById('symbol-form').action = routes.store;
        document.getElementById('symbol-method').value = 'POST';
        document.getElementById('edit-id').value = '';
        document.getElementById('delete-btn').classList.add('hidden');
        openOverlay('symbol-overlay');
    }

    function openEdit(symbol) {
        fillSymbolForm(symbol);
        document.getElementById('symbol-title').textContent = 'Edit Symbol';
        document.getElementById('symbol-form').action = routes.update.replace('__ID__', symbol.symbolID);
        document.getElementById('symbol-method').value = 'PUT';
        document.getElementById('edit-id').value = symbol.symbolID;
        document.getElementById('delete-btn').classList.remove('hidden');
        openOverlay('symbol-overlay');
    }

    function deleteSymbol() {
        const form = document.getElementById('delete-form');
        form.action = routes.destroy.replace('__ID__', document.getElementById('edit-id').value);
        form.submit();
    }

    function openSettings() { openOverlay('settings-overlay'); }

    // Test sound uses the values in the popup, before saving
    function testSound() {
        window.boardVoice = document.getElementById('voice').value;
        window.boardVolume = document.getElementById('volume').value / 100;
        speakSymbol(window.boardVoice === 'ms-MY' ? 'Ini bunyi papan komunikasi' : 'This is how the board sounds');
    }

    // After a failed edit, show the Delete button again
    if (document.getElementById('edit-id').value) document.getElementById('delete-btn').classList.remove('hidden');

    const toast = document.getElementById('toast');
    if (toast) setTimeout(() => toast.remove(), 3000);
</script>
</body>
</html>
