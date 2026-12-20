{{-- Daily check-in, "How was your day?" (UC008, P004 upgrade 20 Dec). Full screen, inside Child Mode.
     The child picks one feeling (stored, used for the history and monthly view) and can draw how they felt.
     One check-in per child per day: saving again replaces today's entry. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title>How was your day? - EarlyConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#F6F3EC; --card:#FDFCF8; --line:#ECE7DC; --ink:#2F3E34; --muted:#6B756E;
                --sage:#DCE7D8; --sage-ink:#2F4A35; --sage-line:#8FB08A; --sage-soft:#EAF1E6; --red:#C8463D; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--ink); font-family:'Nunito', system-ui, -apple-system, 'Segoe UI', sans-serif; }
        .page { padding:24px; max-width:1100px; margin:0 auto; }
        .top { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
        .back { text-decoration:none; color:var(--muted); background:#EFEDE6; border-radius:999px; padding:8px 16px; font-weight:700; }
        h1 { font-family:Georgia, 'Times New Roman', serif; font-weight:500; font-size:34px; margin:0 0 4px; }
        .sub { color:var(--muted); margin:0 0 22px; font-size:17px; }
        .step { font-weight:800; font-size:20px; margin:22px 0 12px; }
        .note { background:#FBF3E4; border:1px solid #EBDDBF; color:#6B5330; border-radius:12px; padding:10px 14px; font-weight:700; margin-bottom:14px; }
        .err { color:var(--red); font-weight:700; margin-top:8px; }
        .feelings { display:grid; grid-template-columns:repeat(6, 1fr); gap:14px; }
        .feeling input { display:none; }
        .feeling span { display:flex; flex-direction:column; align-items:center; gap:6px; background:var(--card); border:3px solid transparent;
                        outline:1px solid var(--line); border-radius:20px; padding:16px 6px; cursor:pointer; font-weight:800; font-size:18px; }
        .feeling span b { font-size:56px; line-height:1; }
        .feeling input:checked + span { background:var(--sage-soft); border-color:var(--sage-line); outline-color:transparent; }
        .tools { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:10px; }
        .color { width:36px; height:36px; border-radius:50%; border:3px solid #fff; outline:1px solid var(--line); cursor:pointer; }
        .color.active { outline:3px solid var(--sage-ink); }
        .tool { background:var(--card); border:1px solid var(--line); border-radius:12px; padding:9px 14px; font:inherit; font-weight:700; cursor:pointer; color:var(--ink); }
        .tool.active { background:var(--sage); border-color:var(--sage); color:var(--sage-ink); }
        canvas { width:100%; aspect-ratio:16/10; background:#fff; border:1px solid var(--line); border-radius:20px; touch-action:none; cursor:crosshair; display:block; }
        .save { margin-top:20px; width:100%; background:var(--sage-ink); color:#fff; border:0; border-radius:16px; padding:18px; font:inherit; font-size:22px; font-weight:800; cursor:pointer; }
        @media (max-width:760px) { .feelings { grid-template-columns:repeat(3, 1fr); } .feeling span b { font-size:44px; } }
    </style>
</head>
<body>
<div class="page">
    <div class="top">
        <a href="{{ route('board.child') }}" class="back">← Back to board</a>
    </div>

    <h1>How was your day, {{ explode(' ', $child['fullName'])[0] }}?</h1>
    <p class="sub">Pick how you feel, then draw it if you want.</p>

    @if ($todayCheckIn)
        <div class="note">You already told us about today. Saving again will change it.</div>
    @endif

    <form method="POST" action="{{ route('board.checkin.store') }}" id="checkin-form">
        @csrf
        <div class="step">1. How do you feel today?</div>
        <div class="feelings">
            @foreach ($feelings as $feeling => $emoji)
                <label class="feeling">
                    <input type="radio" name="feeling" value="{{ $feeling }}" data-emoji="{{ $emoji }}"
                           @checked(old('feeling', $todayCheckIn['feeling'] ?? null) === $feeling)
                           onchange="speakFeeling(@js($feeling))">
                    <span><b>{{ $emoji }}</b>{{ $feeling }}</span>
                </label>
            @endforeach
        </div>
        @error('feeling')<div class="err">{{ $message }}</div>@enderror

        <div class="step">2. Draw how you felt <span style="color:var(--muted); font-weight:600; font-size:16px;">(optional)</span></div>
        <div class="tools" id="tools">
            @foreach (['#2F3E34', '#C8463D', '#E9A23B', '#5E9A5E', '#3C7DC4', '#9B5DC2'] as $i => $color)
                <button type="button" class="color {{ $i === 0 ? 'active' : '' }}" style="background:{{ $color }}" data-color="{{ $color }}" aria-label="Colour"></button>
            @endforeach
            <button type="button" class="tool" id="btn-thick">Thick pen</button>
            <button type="button" class="tool" id="btn-eraser">Eraser</button>
            <button type="button" class="tool" id="btn-stamp">Stamp my feeling</button>
            <button type="button" class="tool" id="btn-clear">Clear</button>
        </div>
        <canvas id="canvas" width="1000" height="625"></canvas>
        <input type="hidden" name="drawing" id="drawing">
        @error('drawing')<div class="err">The drawing could not be saved. Try a smaller drawing.</div>@enderror

        <button type="submit" class="save">Save my day</button>
    </form>
</div>

<script>
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    ctx.lineCap = 'round'; ctx.lineJoin = 'round';
    let color = '#2F3E34', size = 8, eraser = false, stamping = false, drawing = false, dirty = false;

    // Load today's drawing again if the child already checked in
    const existing = @js($todayCheckIn['drawingFile'] ?? null);
    if (existing) { const img = new Image(); img.onload = () => ctx.drawImage(img, 0, 0, canvas.width, canvas.height); img.src = existing; dirty = true; }

    function point(e) {
        const r = canvas.getBoundingClientRect();
        return { x: (e.clientX - r.left) * canvas.width / r.width, y: (e.clientY - r.top) * canvas.height / r.height };
    }

    canvas.addEventListener('pointerdown', e => {
        const p = point(e);
        if (stamping) {
            const picked = document.querySelector('input[name=feeling]:checked');
            if (!picked) { alertPick(); return; }
            ctx.globalCompositeOperation = 'source-over';
            ctx.font = '120px serif'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
            ctx.fillText(picked.dataset.emoji, p.x, p.y);
            dirty = true; return;
        }
        drawing = true; canvas.setPointerCapture(e.pointerId);
        ctx.globalCompositeOperation = eraser ? 'destination-out' : 'source-over';
        ctx.strokeStyle = color; ctx.lineWidth = eraser ? 40 : size;
        ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(p.x + 0.1, p.y + 0.1); ctx.stroke();
        dirty = true;
    });
    canvas.addEventListener('pointermove', e => { if (!drawing) return; const p = point(e); ctx.lineTo(p.x, p.y); ctx.stroke(); });
    ['pointerup', 'pointercancel', 'pointerleave'].forEach(ev => canvas.addEventListener(ev, () => { drawing = false; }));

    function setTool(btn, on) { btn.classList.toggle('active', on); }
    document.querySelectorAll('.color').forEach(b => b.addEventListener('click', () => {
        document.querySelectorAll('.color').forEach(x => x.classList.remove('active'));
        b.classList.add('active'); color = b.dataset.color; eraser = false; stamping = false;
        setTool(btnEraser, false); setTool(btnStamp, false);
    }));
    const btnThick = document.getElementById('btn-thick'), btnEraser = document.getElementById('btn-eraser'), btnStamp = document.getElementById('btn-stamp');
    btnThick.addEventListener('click', () => { size = size === 8 ? 20 : 8; setTool(btnThick, size === 20); });
    btnEraser.addEventListener('click', () => { eraser = !eraser; stamping = false; setTool(btnEraser, eraser); setTool(btnStamp, false); });
    btnStamp.addEventListener('click', () => { stamping = !stamping; eraser = false; setTool(btnStamp, stamping); setTool(btnEraser, false); });
    document.getElementById('btn-clear').addEventListener('click', () => { ctx.clearRect(0, 0, canvas.width, canvas.height); dirty = false; });

    function alertPick() {
        let n = document.getElementById('pick-first');
        if (!n) { n = document.createElement('div'); n.id = 'pick-first'; n.className = 'err'; n.textContent = 'Pick how you feel first, then stamp it.'; document.getElementById('tools').after(n); }
    }

    // Save: send the drawing only if something was drawn
    document.getElementById('checkin-form').addEventListener('submit', () => {
        document.getElementById('drawing').value = dirty ? canvas.toDataURL('image/png') : '';
    });

    // Say the feeling out loud when picked (browser voice)
    function speakFeeling(feeling) {
        if (!('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel();
        window.speechSynthesis.speak(new SpeechSynthesisUtterance('I feel ' + feeling.toLowerCase()));
        const n = document.getElementById('pick-first'); if (n) n.remove();
    }
</script>
</body>
</html>
