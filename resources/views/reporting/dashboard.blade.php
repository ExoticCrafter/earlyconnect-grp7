@extends('layouts.app')

@section('content')
<div style="background:#F6F5EE; min-height:100vh; padding:2rem 2.5rem; font-family:system-ui,-apple-system,sans-serif; color:#1F2923;">
    <div style="max-width:1160px; margin:0 auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
            <div>
                <h1 style="font-family:Georgia,serif; font-size:1.85rem; font-weight:500; margin:0;">NGO Statistics Dashboard</h1>
                <p style="color:#6B756E; font-size:0.88rem; margin:0.2rem 0 0;">Overview of M-CHAT-R screening activity and risk trends (Screening only, not a diagnosis)</p>
            </div>
            <div style="display:flex; gap:0.6rem;">
                <a href="{{ route('reporting.export', 'pdf') }}" style="background:#FFFFFF; border:1px solid #DCDAD0; color:#2F3E34; text-decoration:none; padding:0.5rem 0.95rem; border-radius:10px; font-size:0.85rem; font-weight:600;">Export PDF</a>
                <a href="{{ route('reporting.export', 'excel') }}" style="background:#D9E5D6; color:#233329; text-decoration:none; padding:0.5rem 0.95rem; border-radius:10px; font-size:0.85rem; font-weight:600;">Export Excel</a>
            </div>
        </div>

        @if (session('status'))
            <div style="background:#D9E5D6; border:1px solid #B5C9B0; color:#233329; padding:0.85rem 1.1rem; border-radius:10px; margin-bottom:1.25rem; font-size:0.9rem;">
                {{ session('status') }}
            </div>
        @endif

        {{-- Top KPI Row --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:1.25rem; margin-bottom:1.25rem;">
            <div style="background:#FFFFFF; border-radius:16px; padding:1.5rem; border:1px solid #EAE8E0;">
                <div style="font-weight:700; font-size:0.95rem; margin-bottom:0.85rem;">ASD Early Detection Rate</div>
                <div style="font-size:2.4rem; font-weight:700; line-height:1;">{{ $stats['accuracyIncrease'] }} <span style="color:#4CAF50; font-size:1.4rem;">&#8599;</span></div>
                <div style="color:#6B756E; font-size:0.82rem; margin-top:0.5rem;">Increase compared to last week</div>
                <a href="{{ route('reporting.records') }}" style="display:inline-block; margin-top:1.25rem; color:#7A5C38; font-size:0.82rem; text-decoration:none;">Detection report &rarr;</a>
            </div>

            <div style="background:#FFFFFF; border-radius:16px; padding:1.5rem; border:1px solid #EAE8E0;">
                <div style="font-weight:700; font-size:0.95rem; margin-bottom:0.85rem;">Today Screening Records</div>
                <div style="font-size:2.4rem; font-weight:700; line-height:1;">{{ $stats['todayRecords'] }}</div>
                <div style="color:#6B756E; font-size:0.82rem; margin-top:0.5rem;">About {{ $stats['highModerateRatio'] }} of M-CHAT-R Screening is Moderate to High risk</div>
                <a href="{{ route('reporting.records') }}" style="display:inline-block; margin-top:1.25rem; color:#7A5C38; font-size:0.82rem; text-decoration:none;">All Screening Records &rarr;</a>
            </div>

            <div style="background:#FFFFFF; border-radius:16px; padding:1.5rem; border:1px solid #EAE8E0; text-align:center;">
                <div style="font-weight:700; font-size:0.95rem; margin-bottom:0.5rem;">Quarter goal</div>
                <svg viewBox="0 0 180 100" style="width:170px; height:95px; display:block; margin:0 auto;">
                    <path d="M 20 90 A 70 70 0 0 1 160 90" fill="none" stroke="#F4E8C8" stroke-width="14" stroke-linecap="round"/>
                    <path d="M 20 90 A 70 70 0 0 1 148 52" fill="none" stroke="#F5C767" stroke-width="14" stroke-linecap="round"/>
                    <text x="90" y="85" text-anchor="middle" font-size="24" font-weight="700" fill="#1F2923">{{ $stats['quarterGoal'] }}%</text>
                </svg>
                <a href="{{ route('reporting.records') }}" style="display:inline-block; margin-top:0.5rem; color:#7A5C38; font-size:0.82rem; text-decoration:none;">All goals &rarr;</a>
            </div>
        </div>

        {{-- Middle Row: Clients & Detection Trends --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(340px, 1fr)); gap:1.25rem; margin-bottom:1.25rem;">
            <div style="background:#FFFFFF; border-radius:16px; padding:1.5rem; border:1px solid #EAE8E0;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <span style="font-weight:700; font-size:1rem;">Clients</span>
                    <span style="color:#6B756E; font-size:0.8rem;">Sort by Newest &#9662;</span>
                </div>
                @foreach ($stats['clients'] as $client)
                    <div style="padding:0.65rem 0.85rem; border-radius:10px; margin-bottom:0.4rem; background:{{ $client['highlighted'] ? '#FBF3E4' : 'transparent' }};">
                        <div style="font-weight:600; font-size:0.9rem;">{{ $client['name'] }}</div>
                        <div style="color:#6B756E; font-size:0.78rem;">{{ $client['location'] }}</div>
                    </div>
                @endforeach
                <a href="{{ route('reporting.records') }}" style="display:inline-block; margin-top:0.75rem; color:#7A5C38; font-size:0.82rem; text-decoration:none;">All family &rarr;</a>
            </div>

            <div style="background:#FFFFFF; border-radius:16px; padding:1.5rem; border:1px solid #EAE8E0;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <span style="font-weight:700; font-size:1rem;">ASD Detection Trends</span>
                    <span style="color:#6B756E; font-size:0.8rem;">Daily &#9662;</span>
                </div>
                <svg viewBox="0 0 360 150" style="width:100%; height:160px;">
                    <defs>
                        <linearGradient id="trendGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#8FD998" stop-opacity="0.6"/>
                            <stop offset="100%" stop-color="#8FD998" stop-opacity="0.05"/>
                        </linearGradient>
                    </defs>
                    <polygon points="30,125 85,112 140,70 195,50 250,115 305,65 345,45 345,125" fill="url(#trendGrad)"/>
                    <polyline points="30,125 85,112 140,70 195,50 250,115 305,65 345,45" fill="none" stroke="#52B765" stroke-width="2.5" stroke-dasharray="4,3"/>
                    <text x="30" y="143" font-size="10" fill="#7A847D">1/11</text>
                    <text x="85" y="143" font-size="10" fill="#7A847D">2/11</text>
                    <text x="140" y="143" font-size="10" fill="#7A847D">3/11</text>
                    <text x="195" y="143" font-size="10" fill="#7A847D">4/11</text>
                    <text x="250" y="143" font-size="10" fill="#7A847D">5/11</text>
                    <text x="305" y="143" font-size="10" fill="#7A847D">6/11</text>
                </svg>
            </div>
        </div>

        {{-- Bottom Row: Support Tickets, Top States, Contact Hub --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:1.25rem;">
            <div style="background:#FFFFFF; border-radius:16px; padding:1.5rem; border:1px solid #EAE8E0;">
                <div style="font-weight:700; font-size:0.95rem;">Support Tickets</div>
                <div style="color:#6B756E; font-size:0.8rem; margin:0.25rem 0 1rem;">{{ $stats['unreadTickets'] }} unread messages</div>
                <div style="display:flex; gap:0.5rem;">
                    <span style="width:36px; height:36px; border-radius:50%; background:#D9E5D6; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem;">AZ</span>
                    <span style="width:36px; height:36px; border-radius:50%; background:#F4E8C8; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem;">TC</span>
                    <span style="width:36px; height:36px; border-radius:50%; background:#E2E6EC; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem;">MN</span>
                </div>
            </div>

            <div style="background:#FFFFFF; border-radius:16px; padding:1.5rem; border:1px solid #EAE8E0;">
                <div style="font-weight:700; font-size:0.95rem; margin-bottom:0.85rem;">Top states</div>
                @foreach ($stats['topStates'] as $st)
                    <div style="background:linear-gradient(90deg, #FBE2A8 {{ $st['percent'] }}%, #FAF8F2 {{ $st['percent'] }}%); padding:0.4rem 0.65rem; border-radius:6px; margin-bottom:0.45rem; display:flex; justify-content:space-between; font-size:0.78rem; font-weight:700;">
                        <span>{{ $st['state'] }}</span>
                        <span>{{ $st['count'] }}</span>
                    </div>
                @endforeach
            </div>

            <div style="background:#FFFFFF; border-radius:16px; padding:1.5rem; border:1px solid #EAE8E0;">
                <div style="font-weight:700; font-size:0.95rem; margin-bottom:0.85rem;">Contact Hub</div>
                <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                    @foreach ($stats['contacts'] as $contact)
                        <span style="background:#FBF3E4; color:#6E5023; padding:0.45rem 0.75rem; border-radius:10px; font-size:0.78rem; font-weight:600;">
                            + {{ $contact }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection