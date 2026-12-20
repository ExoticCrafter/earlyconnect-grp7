{{-- Communication Board, Parent Mode (UC007). Figma 6.2.4.1 (board), 6.2.4.2 (add/edit symbol), 6.2.4.3 (board settings).
     Add/Edit Symbol and Board Settings open as popups on this page. --}}
@extends('layouts.app')

@section('title', 'Communication Board')

@push('styles')
<style>
    /* Communication Board page. Everything is scoped under .board-page so it does not clash with the shared layout. */
    .board-page { --bg:#F6F3EC; --panel:#FBFAF5; --card:#FDFCF8; --line:#ECE7DC; --ink:#2F3E34; --muted:#6B756E;
        --sage:#DCE7D8; --sage-ink:#2F4A35; --sage-line:#8FB08A; --tile-bg:#F7EFDD; --red:#C8463D; }
    .board-page .hidden { display:none !important; }
    .board-page button { font:inherit; }
    .board-page .head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; margin-bottom:26px; }
    .board-page .head h1 { font-size:2rem; margin:0 0 6px; }
    .board-page .head p { margin:0; color:var(--ec-muted); font-size:.85rem; }
    .board-page .bd-btn { border-radius:12px; padding:.7rem 1.2rem; font-size:.85rem; font-weight:600; cursor:pointer; border:1px solid var(--ec-line); background:var(--ec-card); color:var(--ec-ink); }
    .board-page .bd-btn:hover { background:#f1eee2; }
    .board-page .bd-btn-sage { background:var(--ec-green); border-color:var(--ec-green); font-weight:700; box-shadow:0 2px 4px rgba(74,93,74,.12); }
    .board-page .bd-btn-sage:hover { background:var(--ec-green-d); }
    .board-page .bd-btn-row { display:flex; gap:12px; }

    .board-page .tabs { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:26px; }
    .board-page .tab { background:var(--ec-card); border:1px solid var(--ec-line); border-radius:14px; padding:.6rem 1.1rem; font-size:.85rem; color:var(--ec-muted); cursor:pointer; }
    .board-page .tab.active { background:var(--ec-green); border-color:var(--ec-green); color:var(--ec-ink); font-weight:700; }

    .board-page .grid { display:grid; grid-template-columns:repeat(5, 1fr); gap:17px; }
    .board-page .tile { position:relative; background:var(--ec-card); border:1px solid var(--ec-line); border-radius:16px; min-height:194px;
        display:flex; flex-direction:column; align-items:center; justify-content:center; gap:18px; cursor:pointer; color:var(--ec-ink); }
    .board-page .tile .pic { width:88px; height:88px; border-radius:18px; background:var(--tile-bg); display:flex; align-items:center; justify-content:center; }
    .board-page .tile .label { font-size:1.05rem; font-weight:700; }
    .board-page .tile .edit { position:absolute; top:10px; right:10px; width:28px; height:28px; border-radius:50%;
        background:#F0EEE7; border:0; display:flex; align-items:center; justify-content:center; cursor:pointer; }
    .board-page .tile.add { border:2px dashed var(--sage-line); background:transparent; color:#4E6B4F; font-weight:700; font-size:1rem; gap:10px; }

    /* Popups */
    .board-page .overlay { position:fixed; inset:0; background:rgba(110,120,105,.55); display:none; align-items:center; justify-content:center; padding:16px; z-index:50; }
    .board-page .overlay.open { display:flex; }
    .board-page .dialog { background:var(--card); border-radius:18px; padding:28px 30px; width:440px; max-width:100%; max-height:92vh; overflow-y:auto; color:var(--ink); }
    .board-page .dialog.wide { width:480px; }
    .board-page .dialog h2 { font-size:1.5rem; margin:0 0 20px; }
    .board-page .field { margin-bottom:16px; }
    .board-page .field label, .board-page .field .lbl { display:block; font-weight:700; font-size:.85rem; margin-bottom:7px; }
    .board-page .field input[type=text], .board-page .field select { width:100%; border:1px solid var(--line); border-radius:10px; padding:11px 13px; font:inherit; font-size:.95rem; background:#fff; color:var(--ink); }
    .board-page .field .invalid { border-color:var(--red) !important; }
    .board-page .err { color:var(--red); font-size:.8rem; margin-top:5px; }
    .board-page .hint { color:var(--muted); font-size:.75rem; margin-top:5px; }
    .board-page .emoji-grid { display:grid; grid-template-columns:repeat(8, 1fr); gap:6px; border:1px dashed #D8D3C6; border-radius:12px; padding:10px; }
    .board-page .emoji-grid.invalid { border-color:var(--red); }
    .board-page .emoji-opt input { display:none; }
    .board-page .emoji-opt span { display:flex; align-items:center; justify-content:center; height:40px; border-radius:9px; font-size:24px; cursor:pointer; }
    .board-page .emoji-opt input:checked + span { background:var(--sage); outline:2px solid var(--sage-line); }
    .board-page .dialog-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:22px; align-items:center; }
    .board-page .dialog-actions .left { margin-right:auto; }
    .board-page .link-danger { background:none; border:0; color:var(--red); font-weight:600; cursor:pointer; padding:0; font-size:.85rem; }
    .board-page .range-row { display:flex; justify-content:space-between; font-weight:700; font-size:.85rem; margin-bottom:8px; }
    .board-page input[type=range] { width:100%; accent-color:#7FA37A; }
    .board-page .bd-toast { position:fixed; right:24px; bottom:24px; background:#fff; border-radius:12px; padding:14px 18px;
        box-shadow:0 6px 24px rgba(0,0,0,.08); display:flex; gap:10px; align-items:center; font-size:.9rem; z-index:60; color:var(--ink); }
    .board-page .bd-toast .tick { width:24px; height:24px; border-radius:50%; background:#5E9A5E; display:flex; align-items:center; justify-content:center; }

    @media (max-width:1100px) { .board-page .grid { grid-template-columns:repeat(3, 1fr); } }
    @media (max-width:760px) { .board-page .grid { grid-template-columns:repeat(2, 1fr); } .board-page .head { flex-direction:column; } }
</style>
@endpush

@section('content')
@php
    $allSymbols = collect($symbolsByCategory)->flatten(1);
    $errorsFor = fn (array $fields) => collect($fields)->contains(fn ($f) => $errors->has($f));
    $openSymbol = $errorsFor(['label', 'category', 'speechText', 'emoji']);
    $openSettings = $errorsFor(['voice', 'volume']);
@endphp
<div class="board-page">
        <div class="head">
            <div>
                <h1>Communication Board</h1>
                <p>Set up your child's communication board</p>
            </div>
            <div class="bd-btn-row">
                <a href="{{ route('board.history') }}" class="bd-btn" style="text-decoration:none;">Feelings History</a>
                <button type="button" class="bd-btn" onclick="openSettings()">Board Settings</button>
                <button type="button" class="bd-btn bd-btn-sage" onclick="openOverlay('child-overlay')">Start Child Mode</button>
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
    </div>
@endsection

{{-- Popups, toast and scripts go at the end of <body> so the dark overlay covers the whole page. --}}
@push('scripts')
<div class="board-page">
{{-- Add / Edit Symbol popup (Figma 6.2.4.2) --}}
<div class="overlay {{ $openSymbol ? 'open' : '' }}" id="symbol-overlay">
    <div class="dialog wide" role="dialog" aria-labelledby="symbol-title">
        <h2 id="symbol-title">{{ old('editSymbolID') ? 'Edit Symbol' : 'Add Symbol' }}</h2>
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
                <button type="button" class="bd-btn" onclick="closeOverlay('symbol-overlay')">Cancel</button>
                <button type="submit" class="bd-btn bd-btn-sage">Save</button>
            </div>
        </form>
        <form method="POST" id="delete-form" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

{{-- Who is using the board? (picked before Child Mode, so check-ins are saved for the right child) --}}
<div class="overlay" id="child-overlay">
    <div class="dialog" role="dialog" aria-labelledby="child-title">
        <h2 id="child-title">Who is using the board?</h2>
        <form method="POST" action="{{ route('board.child.enter') }}">
            @csrf
            <div class="field">
                @forelse ($children as $i => $child)
                    <label class="d-flex align-items-center gap-2 mb-2" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; cursor:pointer;">
                        <input type="radio" name="childID" value="{{ $child['childID'] }}" @checked($i === 0)>
                        <span style="font-weight:700;">{{ $child['fullName'] }}</span>
                    </label>
                @empty
                    <p class="hint">Add a child profile first (Child Profiles).</p>
                @endforelse
            </div>
            <div class="dialog-actions">
                <button type="button" class="bd-btn" onclick="closeOverlay('child-overlay')">Cancel</button>
                <button type="submit" class="bd-btn bd-btn-sage" @disabled(count($children) === 0)>Start Child Mode</button>
            </div>
        </form>
    </div>
</div>

{{-- Board Settings popup (Figma 6.2.4.3) --}}
<div class="overlay {{ $openSettings ? 'open' : '' }}" id="settings-overlay">
    <div class="dialog" role="dialog" aria-labelledby="settings-title">
        <h2 id="settings-title">Board Settings</h2>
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
            <button type="button" class="bd-btn" onclick="testSound()" style="display:flex; gap:8px; align-items:center;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 5 6 9H3v6h3l5 4z"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/></svg>
                Test sound
            </button>
            <div class="dialog-actions">
                <button type="button" class="bd-btn" onclick="closeOverlay('settings-overlay')">Cancel</button>
                <button type="submit" class="bd-btn bd-btn-sage">Save</button>
            </div>
        </form>
    </div>
</div>

@if (session('status') || session('notice'))
    <div class="bd-toast" id="toast">
        <span class="tick"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg></span>
        {{ session('status') ?? session('notice') }}
    </div>
@endif

<div id="speak-warning" class="bd-toast hidden" style="left:24px; right:auto;"></div>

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
</div>
@endpush
