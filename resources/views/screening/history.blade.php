@extends('layouts.app')

@section('title', 'Screening History')

@push('styles')
    <style>
        .screening-history {
            max-width: 1120px;
            margin-inline: auto;
        }

        .screening-history__intro {
            max-width: 680px;
            color: var(--ec-muted);
        }

        .screening-history__table {
            min-width: 920px;
        }

        .screening-history__table th {
            padding: 1rem .9rem;
            background: #f1efe3;
            border-bottom: 1px solid var(--ec-line);
            color: var(--ec-ink);
            font-size: .72rem;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .screening-history__table td {
            padding: 1rem .9rem;
            background: transparent;
            border-bottom: 1px solid var(--ec-line);
            vertical-align: middle;
        }

        .screening-history__table tbody tr:last-child td {
            border-bottom: 0;
        }

        .screening-history__child {
            color: var(--ec-ink);
            font-weight: 700;
        }

        .screening-history__meta {
            display: block;
            margin-top: .2rem;
            color: var(--ec-muted);
            font-size: .76rem;
        }

        .screening-history__risk {
            display: inline-flex;
            align-items: center;
            padding: .38rem .7rem;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .screening-history__risk--low {
            background: #e9f2e6;
            border-color: #d3e2cf;
            color: #35563a;
        }

        .screening-history__risk--moderate {
            background: #fbf0d7;
            border-color: #f0dfb5;
            color: #795717;
        }

        .screening-history__risk--high {
            background: #f8e5e2;
            border-color: #edcfca;
            color: #873e37;
        }

        .screening-history__actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: .45rem;
            white-space: nowrap;
        }

        .screening-history__action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: .45rem .65rem;
            border-radius: 9px;
            font-size: .76rem;
            font-weight: 700;
        }

        .screening-history__delete {
            color: #873e37;
            border-color: #edcfca;
        }

        .screening-history__delete:hover {
            color: #702d27;
            background: #f8e5e2;
            border-color: #edcfca;
        }

        .screening-history__empty {
            padding: 3rem 1.5rem;
            text-align: center;
        }

        @media (max-width: 767.98px) {
            .screening-history__table-wrap {
                overflow: visible;
            }

            .screening-history__table {
                display: block;
                min-width: 0;
            }

            .screening-history__table thead {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }

            .screening-history__table tbody {
                display: grid;
                gap: .8rem;
            }

            .screening-history__table tbody tr {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .85rem 1rem;
                padding: 1rem;
                border: 1px solid var(--ec-line);
                border-radius: 14px;
                background: var(--ec-card);
                box-shadow: 0 2px 8px rgba(74, 93, 74, .04);
            }

            .screening-history__table tbody td:first-child {
                grid-column: 1 / -1;
            }

            .screening-history__table td {
                min-width: 0;
                padding: 0;
                border: 0;
            }

            .screening-history__table td::before {
                display: block;
                margin-bottom: .25rem;
                color: var(--ec-muted);
                content: attr(data-label);
                font-size: .66rem;
                font-weight: 700;
                letter-spacing: .04em;
                text-transform: uppercase;
            }

            .screening-history__table .screening-history__actions-cell {
                grid-column: 1 / -1;
                padding-top: .75rem;
                border-top: 1px solid var(--ec-line);
            }

            .screening-history__actions {
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .screening-history__empty {
                grid-column: 1 / -1;
                padding: 2rem 1rem;
            }
        }
    </style>
@endpush

@section('content')
<div class="screening-history">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-2">Screening History</h1>
            <p class="screening-history__intro mb-0">Review your child's previous screening results. Open a record to see the answers or save a copy.</p>
        </div>
        <a href="{{ route('screening.index') }}" class="btn btn-ec align-self-sm-center">Start a screening</a>
    </div>

    <section class="ec-panel p-3 p-md-4" aria-labelledby="previous-screenings-heading">
        <h2 id="previous-screenings-heading" class="h5 mb-3">Previous screenings</h2>
        <div class="table-responsive screening-history__table-wrap">
            <table class="table screening-history__table align-middle mb-0">
                <caption class="visually-hidden">Previous screening results for your children</caption>
                <thead>
                    <tr>
                        <th scope="col">Child</th>
                        <th scope="col">Date screened</th>
                        <th scope="col">Score</th>
                        <th scope="col">Result</th>
                        <th scope="col" class="text-end">What you can do</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $item)
                        @php
                            $risk = $item['risk_level'] ?? 'Low';
                            $riskClass = match ($risk) {
                                'High' => 'screening-history__risk--high',
                                'Moderate' => 'screening-history__risk--moderate',
                                default => 'screening-history__risk--low',
                            };
                        @endphp
                        <tr>
                            <td data-label="Child">
                                <span class="screening-history__child">{{ $item['child_name'] }}</span>
                                <span class="screening-history__meta">{{ $item['age_months'] }} months old · Record {{ $item['id'] }}</span>
                            </td>
                            <td data-label="Date screened">{{ \Carbon\Carbon::parse($item['date'])->format('j M Y') }}</td>
                            <td data-label="Score"><strong>{{ $item['score'] }} out of 20</strong></td>
                            <td data-label="Result">
                                <span class="screening-history__risk {{ $riskClass }}">{{ $risk }} risk</span>
                            </td>
                            <td data-label="What you can do" class="screening-history__actions-cell">
                                <div class="screening-history__actions">
                                    <a href="{{ route('screening.detail', $item['id']) }}" class="btn btn-ec-outline screening-history__action">View answers</a>
                                    <a href="{{ route('screening.pdf', ['id' => $item['id']]) }}" target="_blank" rel="noopener" class="btn btn-ec-outline screening-history__action">Open PDF</a>
                                    <form action="{{ route('screening.delete', $item['id']) }}" method="POST" onsubmit="return confirm('Delete this screening record? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ec-outline screening-history__action screening-history__delete" aria-label="Delete screening for {{ $item['child_name'] }}">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="screening-history__empty">
                                <p class="fw-bold mb-1">No screening records yet</p>
                                <p class="small mb-3" style="color: var(--ec-muted);">When you finish a screening, its result will appear here.</p>
                                <a href="{{ route('screening.index') }}" class="btn btn-ec">Start your first screening</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <p class="small mt-3 mb-0" style="color: var(--ec-muted);">Screening results are not a diagnosis.</p>
</div>
@endsection
