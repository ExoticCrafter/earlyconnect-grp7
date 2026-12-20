{{-- Feelings History (UC007, Parent Mode, P004 upgrade 20 Dec).
     Shows each day's check-in (feeling + drawing) for one child, with a monthly view. --}}
@extends('layouts.app')

@section('title', 'Feelings History')

@push('styles')
<style>
    .fh .head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; margin-bottom:22px; flex-wrap:wrap; }
    .fh .head h1 { font-size:2rem; margin:0 0 6px; }
    .fh .head p { margin:0; color:var(--ec-muted); font-size:.85rem; }
    .fh .bd-btn { border-radius:12px; padding:.6rem 1.1rem; font-size:.85rem; font-weight:600; border:1px solid var(--ec-line); background:var(--ec-card); color:var(--ec-ink); text-decoration:none; display:inline-block; }
    .fh .pills { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:18px; }
    .fh .pill { border:1px solid var(--ec-line); background:var(--ec-card); border-radius:14px; padding:.55rem 1rem; font-size:.85rem; text-decoration:none; color:var(--ec-muted); }
    .fh .pill.active { background:var(--ec-green); border-color:var(--ec-green); color:var(--ec-ink); font-weight:700; }
    .fh .card { background:var(--ec-card); border:1px solid var(--ec-line); border-radius:18px; padding:20px 22px; margin-bottom:18px; }
    .fh .month-nav { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; }
    .fh .month-nav h2 { font-size:1.3rem; margin:0; }
    .fh .summary { display:grid; grid-template-columns:repeat(6, 1fr); gap:10px; }
    .fh .sum { text-align:center; border:1px solid var(--ec-line); border-radius:14px; padding:12px 6px; }
    .fh .sum .e { font-size:30px; line-height:1; }
    .fh .sum .n { font-size:1.4rem; font-weight:800; margin-top:4px; }
    .fh .sum .l { font-size:.75rem; color:var(--ec-muted); }
    .fh .bar { display:flex; height:12px; border-radius:999px; overflow:hidden; margin-top:14px; background:#efece3; }
    .fh .cal { display:grid; grid-template-columns:repeat(7, 1fr); gap:6px; }
    .fh .cal .dow { text-align:center; font-size:.7rem; color:var(--ec-muted); font-weight:700; }
    .fh .cal .day { aspect-ratio:1; border:1px solid var(--ec-line); border-radius:10px; display:flex; flex-direction:column; align-items:center; justify-content:center; font-size:.7rem; color:var(--ec-muted); }
    .fh .cal .day b { font-size:22px; line-height:1.1; }
    .fh .cal .day.empty { border:0; }
    .fh .cal .day.today { outline:2px solid #8FB08A; }
    .fh .entries { display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:14px; }
    .fh .entry { border:1px solid var(--ec-line); border-radius:14px; padding:12px; }
    .fh .entry .top { display:flex; align-items:center; gap:10px; margin-bottom:8px; }
    .fh .entry .top b { font-size:28px; }
    .fh .entry img { width:100%; border-radius:10px; border:1px solid var(--ec-line); background:#fff; }
    .fh .entry .nodraw { font-size:.75rem; color:var(--ec-muted); }
    @media (max-width:760px) { .fh .summary { grid-template-columns:repeat(3, 1fr); } }
</style>
@endpush

@section('content')
@php
    $barColors = ['Happy' => '#8FC48A', 'Calm' => '#9CC3D6', 'Tired' => '#C9C1A6', 'Sad' => '#8EA6D1', 'Scared' => '#C2A3D6', 'Angry' => '#E08B82'];
    $totalDays = count($entries);
    $monthStart = strtotime($month.'-01');
    $daysInMonth = (int) date('t', $monthStart);
    $firstDow = (int) date('N', $monthStart); // 1 = Monday
@endphp
<div class="fh">
    <div class="head">
        <div>
            <h1>Feelings History</h1>
            <p>How your child said they felt each day, from the daily check-in in Child Mode.</p>
        </div>
        <a href="{{ route('board.index') }}" class="bd-btn">← Communication Board</a>
    </div>

    @if ($child === null)
        <div class="card">Add a child profile first to see check-ins.</div>
    @else
        <div class="pills">
            @foreach ($children as $c)
                <a href="{{ route('board.history', ['child' => $c['childID'], 'month' => $month]) }}"
                   class="pill {{ $c['childID'] == $child['childID'] ? 'active' : '' }}">{{ $c['fullName'] }}</a>
            @endforeach
        </div>

        {{-- Monthly view --}}
        <div class="card">
            <div class="month-nav">
                <a href="{{ route('board.history', ['child' => $child['childID'], 'month' => $prevMonth]) }}" class="bd-btn">←</a>
                <h2>{{ date('F Y', $monthStart) }}</h2>
                <a href="{{ route('board.history', ['child' => $child['childID'], 'month' => $nextMonth]) }}" class="bd-btn">→</a>
            </div>
            <p style="font-size:.85rem; color:var(--ec-muted); margin:0 0 12px;">
                {{ $totalDays }} check-in{{ $totalDays === 1 ? '' : 's' }} this month.
                @if ($totalDays > 0)
                    @php $top = collect($counts)->sortDesc()->keys()->first(); @endphp
                    Most often: {{ $feelings[$top] }} {{ $top }} ({{ $counts[$top] }} of {{ $totalDays }} days).
                @endif
            </p>
            <div class="summary">
                @foreach ($feelings as $feeling => $emoji)
                    <div class="sum">
                        <div class="e">{{ $emoji }}</div>
                        <div class="n">{{ $counts[$feeling] }}</div>
                        <div class="l">{{ $feeling }} day{{ $counts[$feeling] === 1 ? '' : 's' }}</div>
                    </div>
                @endforeach
            </div>
            @if ($totalDays > 0)
                <div class="bar">
                    @foreach ($counts as $feeling => $n)
                        @if ($n > 0)<span title="{{ $feeling }}: {{ $n }}" style="width:{{ $n / $totalDays * 100 }}%; background:{{ $barColors[$feeling] }}"></span>@endif
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Calendar --}}
        <div class="card">
            <div class="cal">
                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dow)
                    <div class="dow">{{ $dow }}</div>
                @endforeach
                @for ($i = 1; $i < $firstDow; $i++)
                    <div class="day empty"></div>
                @endfor
                @for ($d = 1; $d <= $daysInMonth; $d++)
                    @php $date = sprintf('%s-%02d', $month, $d); $entry = $byDate[$date] ?? null; @endphp
                    <div class="day {{ $date === date('Y-m-d') ? 'today' : '' }}" title="{{ $entry ? $entry['feeling'] : 'No check-in' }}">
                        <b>{{ $entry ? $feelings[$entry['feeling']] : '' }}</b>{{ $d }}
                    </div>
                @endfor
            </div>
        </div>

        {{-- Day by day, newest first --}}
        <div class="card">
            <h2 style="font-size:1.2rem; margin:0 0 14px;">Day by day</h2>
            @if ($totalDays === 0)
                <p style="color:var(--ec-muted); margin:0;">No check-ins this month yet.</p>
            @else
                <div class="entries">
                    @foreach ($entries as $entry)
                        <div class="entry">
                            <div class="top">
                                <b>{{ $feelings[$entry['feeling']] }}</b>
                                <span><strong>{{ $entry['feeling'] }}</strong><br>
                                    <span style="font-size:.75rem; color:var(--ec-muted);">{{ date('D, j M', strtotime($entry['date'])) }}</span></span>
                            </div>
                            @if ($entry['drawingFile'])
                                <img src="{{ $entry['drawingFile'] }}" alt="Drawing on {{ $entry['date'] }}">
                            @else
                                <div class="nodraw">No drawing</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
