@extends('layouts.app')

@section('content')
<div style="background:#F6F5EE; min-height:100vh; padding:2rem 2.5rem; font-family:system-ui,-apple-system,sans-serif; color:#2F3E34;">
    <div style="max-width:1040px; margin:0 auto;">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
            <div>
                <h1 style="font-family:Georgia,serif; font-size:1.95rem; font-weight:500; margin:0 0 0.25rem;">Screening Records - Admin View</h1>
                <p style="color:#6B756E; font-size:0.88rem; margin:0;">Autism Early Screening Support System &bull; Screening results only, not a diagnosis</p>
            </div>
            <div style="display:flex; gap:0.6rem;">
                <a href="{{ route('reporting.export', 'pdf') }}" style="background:#D9E5D6; border:1px solid #B5C9B0; color:#233329; text-decoration:none; padding:0.55rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:700;">Export PDF</a>
                <a href="{{ route('reporting.follow-ups.index') }}" style="background:#FFFFFF; border:1px solid #DCDAD0; color:#2F3E34; text-decoration:none; padding:0.55rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:700;">Manage follow-ups</a>
            </div>
        </div>

        @if (session('status'))
            <div style="background:#D9E5D6; border:1px solid #B5C9B0; color:#233329; padding:0.85rem 1.1rem; border-radius:10px; margin-bottom:1.25rem; font-size:0.9rem;">
                {{ session('status') }}
            </div>
        @endif

        {{-- Risk Level Filter Card --}}
        <div style="background:#FFFFFF; border:1px solid #E5E4DC; border-radius:14px; padding:1rem 1.5rem; margin-bottom:1.25rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
            <span style="font-weight:700; font-size:1rem;">Risk Level</span>
            <form method="GET" action="{{ route('reporting.records') }}" style="margin:0;">
                <select name="riskLevel" onchange="this.form.submit()" style="min-width:200px; padding:0.55rem 0.9rem; border:1px solid #DCDAD0; border-radius:10px; font-size:0.9rem; color:#2F3E34; background:#FFF; cursor:pointer;">
                    @foreach (['All', 'Low', 'Moderate', 'High'] as $level)
                        <option value="{{ $level }}" {{ $selectedRisk === $level ? 'selected' : '' }}>{{ $level }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- Records Table --}}
        <div style="background:#FFFFFF; border:1px solid #E5E4DC; border-radius:16px; padding:1.25rem 1.5rem; overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.92rem;">
                <thead>
                    <tr style="border-bottom:1px solid #ECEAE2; color:#2F3E34;">
                        <th style="padding:0.85rem 0.75rem;">Date</th>
                        <th style="padding:0.85rem 0.75rem;">Child</th>
                        <th style="padding:0.85rem 0.75rem;">Family</th>
                        <th style="padding:0.85rem 0.75rem;">Screening Time</th>
                        <th style="padding:0.85rem 0.75rem;">Score</th>
                        <th style="padding:0.85rem 0.75rem;">Risk level</th>
                        <th style="padding:0.85rem 0.75rem;">Follow-up</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $row)
                        @php
                            $badgeColors = match ($row['riskLevel']) {
                                'High' => 'background:#FADBD8; color:#922B21;',
                                'Moderate' => 'background:#FBE2A8; color:#8A5A00;',
                                default => 'background:#D9E5D6; color:#233329;',
                            };
                        @endphp
                        <tr style="border-bottom:1px solid #F2F0E8;">
                            <td style="padding:0.85rem 0.75rem;">{{ $row['date'] }}</td>
                            <td style="padding:0.85rem 0.75rem; font-weight:500;">{{ $row['child'] }}</td>
                            <td style="padding:0.85rem 0.75rem;">{{ $row['family'] }}</td>
                            <td style="padding:0.85rem 0.75rem;">{{ $row['time'] }}</td>
                            <td style="padding:0.85rem 0.75rem;">{{ $row['totalScore'] }} / 20</td>
                            <td style="padding:0.85rem 0.75rem;">
                                <span style="{{ $badgeColors }} padding:0.25rem 0.85rem; border-radius:999px; font-size:0.8rem; font-weight:700; display:inline-block;">
                                    {{ $row['riskLevel'] }}
                                </span>
                            </td>
                            <td style="padding:0.85rem 0.75rem;">
                                @if (in_array($row['riskLevel'], ['Moderate', 'High'], true))
                                    <a href="{{ route('reporting.follow-ups.edit', $row['screeningID']) }}">Manage follow-up</a>
                                @else
                                    <span style="color:#6B756E;">Not indicated</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:1.5rem; text-align:center; color:#6B756E;">No screening records match the selected risk level.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection