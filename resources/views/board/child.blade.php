{{-- Child Mode (UC008), Figma 6.2.4.4 and 6.2.4.5. Full screen, no navigation.
     Only the parent's password leaves this page. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title>Child Mode - EarlyConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F6F3EC; --card: #FDFCF8; --line: #ECE7DC; --ink: #2F3E34; --muted: #6B756E;
            --sage: #DCE7D8; --sage-ink: #2F4A35; --sage-line: #8FB08A; --sage-soft: #EAF1E6; --red: #C8463D;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink);
               font-family: 'Nunito', system-ui, -apple-system, 'Segoe UI', sans-serif; }
        .page { padding: 24px; max-width: 1440px; margin: 0 auto; }
        .checkin-btn { background: var(--sage); color: var(--sage-ink); text-decoration: none; font-weight: 800; font-size: 18px;
                       padding: 12px 22px; border-radius: 999px; }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 26px; }
        .badge { background: var(--sage); color: var(--sage-ink); font-weight: 700; font-size: 15px;
                 padding: 9px 16px; border-radius: 999px; }
        .exit { background: #EFEDE6; color: var(--muted); border: 0; border-radius: 999px; padding: 8px 14px;
                font: inherit; font-size: 14px; font-weight: 600; cursor: pointer; display: flex; gap: 6px; align-items: center; }
        .notice { background: #FBF3E4; border: 1px solid #EBDDBF; color: #6B5330; border-radius: 12px;
                  padding: 10px 14px; margin-bottom: 18px; font-weight: 600; }
        .tabs { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 26px; }
        .tab { background: var(--card); border: 1px solid var(--line); color: var(--ink); border-radius: 18px;
               padding: 16px 32px; font: inherit; font-size: 22px; font-weight: 700; cursor: pointer; }
        .tab.active { background: var(--sage); border-color: var(--sage); color: var(--sage-ink); }
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
        .grid.hidden { display: none; }
        .tile { position: relative; background: var(--card); border: 3px solid transparent; outline: 1px solid var(--line);
                border-radius: 22px; min-height: 360px; cursor: pointer; font: inherit; color: var(--ink);
                display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 18px;
                transition: transform .08s; }
        .tile:active { transform: scale(.97); }
        .tile.selected { background: var(--sage-soft); border-color: var(--sage-line); outline-color: transparent; }
        .tile .emoji { font-size: 92px; line-height: 1; }
        .tile .label { font-size: 30px; font-weight: 800; }
        .tile .speaker { display: none; position: absolute; top: 16px; right: 16px; width: 36px; height: 36px;
                         border-radius: 50%; background: var(--sage); align-items: center; justify-content: center; }
        .tile.selected .speaker { display: flex; }
        .empty { color: var(--muted); font-size: 20px; }

        /* Parent password popup (Figma 6.2.4.5) */
        .overlay { position: fixed; inset: 0; background: rgba(120, 130, 115, .55); display: none;
                   align-items: center; justify-content: center; padding: 16px; }
        .overlay.open { display: flex; }
        .dialog { background: var(--card); border-radius: 22px; padding: 32px; width: 400px; max-width: 100%; text-align: center; }
        .lock { width: 56px; height: 56px; border-radius: 50%; background: var(--sage); margin: 0 auto 14px;
                display: flex; align-items: center; justify-content: center; }
        .dialog h2 { font-family: Georgia, 'Times New Roman', serif; font-weight: 500; font-size: 24px; margin: 0 0 8px; }
        .dialog p { color: var(--muted); font-size: 14px; margin: 0 0 22px; }
        .dialog label { display: block; text-align: left; font-weight: 700; font-size: 14px; margin-bottom: 6px; }
        .dialog input { width: 100%; border: 1px solid var(--line); border-radius: 10px; padding: 12px 14px;
                        font: inherit; font-size: 16px; background: #fff; }
        .dialog input.invalid { border-color: var(--red); }
        .err { color: var(--red); font-size: 13px; text-align: left; margin-top: 6px; }
        .actions { display: flex; gap: 12px; margin-top: 24px; }
        .actions button { flex: 1; border-radius: 10px; padding: 12px; font: inherit; font-size: 15px; font-weight: 600; cursor: pointer; }
        .cancel { background: #fff; border: 1px solid var(--line); color: var(--ink); }
        .unlock { background: var(--sage); border: 0; color: var(--sage-ink); }

        @media (max-width: 900px) {
            .grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
            .tile { min-height: 200px; } .tile .emoji { font-size: 64px; } .tile .label { font-size: 22px; }
            .tab { padding: 12px 20px; font-size: 18px; }
        }
    </style>
</head>
<body>
<div class="page">
    <div class="top">
        <span class="badge">Child Mode{{ $child ? ' · '.explode(' ', $child['fullName'])[0] : '' }}</span>
        <span style="display:flex; gap:12px; align-items:center;">
        <a href="{{ route('board.checkin') }}" class="checkin-btn">
            @if ($todayCheckIn)
                {{ \App\Support\DemoData::checkInFeelings()[$todayCheckIn['feeling']] ?? '✅' }} Today: done
            @else
                🌙 How was your day?
            @endif
        </a>
        <button type="button" class="exit" onclick="openExit()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            Exit
        </button>
        </span>
    </div>

    @if (session('notice'))
        <div class="notice">{{ session('notice') }}</div>
    @endif

    <div class="tabs">
        @foreach (array_keys($symbolsByCategory) as $i => $category)
            <button type="button" class="tab {{ $i === 0 ? 'active' : '' }}" data-target="cat-{{ $i }}">{{ $category }}</button>
        @endforeach
    </div>

    @foreach (array_values($symbolsByCategory) as $i => $symbols)
        <div class="grid {{ $i === 0 ? '' : 'hidden' }}" id="cat-{{ $i }}">
            @forelse ($symbols as $symbol)
                <button type="button" class="tile" onclick="tapSymbol(this, @js($symbol['speechText'] ?? $symbol['label']))">
                    <span class="speaker" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2F4A35" stroke-width="2"><path d="M11 5 6 9H3v6h3l5 4z"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 5.5a9 9 0 0 1 0 13"/></svg>
                    </span>
                    @include('board._tile', ['symbol' => $symbol, 'size' => '92px'])
                    <span class="label">{{ $symbol['label'] }}</span>
                </button>
            @empty
                <p class="empty">No symbols here yet.</p>
            @endforelse
        </div>
    @endforeach
</div>

{{-- Parent password popup --}}
<div class="overlay {{ session('error') ? 'open' : '' }}" id="exit-overlay">
    <div class="dialog" role="dialog" aria-labelledby="exit-title">
        <div class="lock">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2F4A35" stroke-width="2"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><circle cx="12" cy="16" r="1"/></svg>
        </div>
        <h2 id="exit-title">Parent password</h2>
        <p>Enter your password to leave Child Mode</p>
        <form method="POST" action="{{ route('board.child.exit') }}">
            @csrf
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="off" required
                   class="{{ session('error') ? 'invalid' : '' }}">
            @if (session('error'))
                <div class="err">{{ session('error') }}</div>
            @endif
            <div class="actions">
                <button type="button" class="cancel" onclick="closeExit()">Cancel</button>
                <button type="submit" class="unlock">Unlock</button>
            </div>
        </form>
        <p style="margin:14px 0 0; font-size:12px;">Prototype password: 1234</p>
    </div>
</div>

<div id="speak-warning" class="notice" style="display:none; position:fixed; bottom:16px; left:16px; right:16px;"></div>

@include('board._speak')
<script>
    // Category tabs
    document.querySelectorAll('.tab').forEach(tab => tab.addEventListener('click', () => {
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.grid').forEach(g => g.classList.add('hidden'));
        tab.classList.add('active');
        document.getElementById(tab.dataset.target).classList.remove('hidden');
    }));

    // Tap to speak: the tapped tile stays highlighted with the speaker icon
    function tapSymbol(tile, text) {
        document.querySelectorAll('.tile.selected').forEach(t => t.classList.remove('selected'));
        tile.classList.add('selected');
        speakSymbol(text);
    }

    // Parent password popup
    function openExit() {
        document.getElementById('exit-overlay').classList.add('open');
        document.getElementById('password').focus();
    }
    function closeExit() {
        document.getElementById('exit-overlay').classList.remove('open');
        document.getElementById('password').value = '';
    }
    if (document.getElementById('exit-overlay').classList.contains('open')) {
        document.getElementById('password').focus();
    }

    // Keep the child on this page: the browser Back button returns here
    history.pushState(null, '', location.href);
    window.addEventListener('popstate', () => history.pushState(null, '', location.href));
</script>
</body>
</html>
