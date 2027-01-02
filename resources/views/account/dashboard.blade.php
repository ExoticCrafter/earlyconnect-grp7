@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .ec-dashboard{max-width:980px}
        .ec-dashboard__intro{max-width:680px}
        .ec-dashboard__intro p,.ec-dashboard__section-heading p{color:var(--ec-muted);font-size:.95rem}
        .ec-dashboard__notice{display:flex;align-items:flex-start;gap:.75rem;padding:1rem 1.1rem;margin:1.5rem 0 2rem;border:1px solid var(--ec-line);border-radius:14px;background:#fdfcf7}
        .ec-dashboard__notice svg{width:20px;height:20px;flex:0 0 20px;margin-top:.1rem;color:var(--ec-ink);fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
        .ec-dashboard__notice p{margin:0;font-size:.9rem;line-height:1.55}
        .ec-dashboard__section+.ec-dashboard__section{margin-top:2rem}
        .ec-dashboard__section-heading{margin-bottom:1rem}
        .ec-dashboard__section-heading h2{margin-bottom:.35rem}
        .ec-dashboard__section-heading p{margin:0}
        .ec-dashboard__card{height:100%;display:flex;flex-direction:column;gap:1rem;padding:1.4rem}
        .ec-dashboard__card-top{display:flex;align-items:center;gap:1rem}
        .ec-dashboard__icon{width:48px;height:48px;flex:0 0 48px;display:inline-flex;align-items:center;justify-content:center;border-radius:14px;background:#e9f0e5;color:var(--ec-ink)}
        .ec-dashboard__icon svg{width:25px;height:25px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
        .ec-dashboard__card h3{margin:0 0 .2rem}
        .ec-dashboard__count{margin:0;color:var(--ec-muted);font-size:.85rem}
        .ec-dashboard__description{margin:0;color:var(--ec-muted);font-size:.9rem;line-height:1.55}
        .ec-dashboard__actions{display:flex;flex-wrap:wrap;gap:.65rem;margin-top:auto;padding-top:.15rem}
        .ec-dashboard__actions .btn{min-height:44px;display:inline-flex;align-items:center;justify-content:center;flex:1 1 9rem}
        .ec-dashboard__account{display:flex;flex-direction:row;align-items:center;justify-content:space-between;gap:1rem}
        .ec-dashboard__account-info{display:flex;align-items:center;gap:1rem;min-width:0}
        .ec-dashboard__account-copy{min-width:0}
        .ec-dashboard__account-copy strong,.ec-dashboard__account-copy span{display:block;overflow-wrap:anywhere}
        .ec-dashboard__account-copy strong{font-size:.95rem}
        .ec-dashboard__account-copy span{color:var(--ec-muted);font-size:.85rem}
        .ec-dashboard a:focus-visible{outline:3px solid #6b8c67;outline-offset:3px}
        @media(max-width:575px){
            .ec-dashboard__card{padding:1.2rem}
            .ec-dashboard__account{align-items:stretch;flex-direction:column}
            .ec-dashboard__account>.btn{width:100%}
            .ec-dashboard__actions{flex-direction:column}
            .ec-dashboard__actions .btn{width:100%}
        }
    </style>
@endpush

@section('content')
<div class="ec-dashboard">
    <header class="ec-dashboard__intro">
        <h1 class="mb-2" style="font-size:2rem">Welcome, {{ $parent['fullName'] }}</h1>
        <p class="mb-0">Manage your child's information and find helpful support tools here.</p>
    </header>

    <div class="ec-dashboard__notice" role="note">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M12 11v5M12 8h.01"></path>
        </svg>
        <p><strong>A note about screening:</strong> This screening tool does not give a diagnosis.</p>
    </div>

    <section class="ec-dashboard__section" aria-labelledby="dashboard-care-heading">
        <div class="ec-dashboard__section-heading">
            <h2 id="dashboard-care-heading" class="h4">Your child's care</h2>
            <p>Start with a child profile or a screening.</p>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <article class="ec-panel ec-dashboard__card">
                    <div class="ec-dashboard__card-top">
                        <span class="ec-dashboard__icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="10" cy="7" r="4"></circle>
                                <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </span>
                        <div>
                            <h3 class="h5">My children</h3>
                            <p class="ec-dashboard__count">{{ $childCount }} {{ $childCount === 1 ? 'child profile' : 'child profiles' }}</p>
                        </div>
                    </div>
                    <p class="ec-dashboard__description">View your child profiles or add a new one.</p>
                    <div class="ec-dashboard__actions">
                        <a href="{{ route('account.children.index') }}" class="btn btn-ec">View children</a>
                        <a href="{{ route('account.children.create') }}" class="btn btn-ec-outline">Add a child</a>
                    </div>
                </article>
            </div>

            <div class="col-12 col-lg-6">
                <article class="ec-panel ec-dashboard__card">
                    <div class="ec-dashboard__card-top">
                        <span class="ec-dashboard__icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <rect x="6" y="4" width="12" height="17" rx="2"></rect>
                                <path d="M9 4.5V3h6v1.5M9 12l2 2 4-4M9 17h6"></path>
                            </svg>
                        </span>
                        <div>
                            <h3 class="h5">M-CHAT-R screening</h3>
                            <p class="ec-dashboard__count">A guided screening for your child</p>
                        </div>
                    </div>
                    <p class="ec-dashboard__description">Start or continue an M-CHAT-R screening when you're ready.</p>
                    <div class="ec-dashboard__actions">
                        <a href="{{ Route::has('screening.index') ? route('screening.index') : route('account.soon', \Illuminate\Support\Str::slug('Screening')) }}"
                           class="btn btn-ec">Open screening</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="ec-dashboard__section" aria-labelledby="dashboard-tools-heading">
        <div class="ec-dashboard__section-heading">
            <h2 id="dashboard-tools-heading" class="h4">Helpful tools</h2>
            <p>Optional tools that can support your family's routine and communication.</p>
        </div>

        <div class="row g-4">
            @foreach ([
                ['reporting.reminders', 'Reminders', 'Reminder settings'],
                ['board.index', 'Communication Board', 'Set up the symbol board'],
            ] as [$routeName, $label, $text])
                <div class="col-12 col-lg-6">
                    <article class="ec-panel ec-dashboard__card">
                        <div class="ec-dashboard__card-top">
                            <span class="ec-dashboard__icon">
                                @if ($routeName === 'reporting.reminders')
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"></path>
                                    </svg>
                                @else
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <path d="M4 5h16v12h-9l-5 4V5Z"></path>
                                        <path d="M8 10h8M8 13h5"></path>
                                    </svg>
                                @endif
                            </span>
                            <div>
                                <h3 class="h5">{{ $label }}</h3>
                                <p class="ec-dashboard__count">{{ $text }}</p>
                            </div>
                        </div>
                        <p class="ec-dashboard__description">
                            {{ $routeName === 'reporting.reminders' ? 'Choose when you receive helpful reminders.' : 'Set up a symbol board to support everyday communication.' }}
                        </p>
                        <div class="ec-dashboard__actions">
                            <a href="{{ Route::has($routeName) ? route($routeName) : route('account.soon', \Illuminate\Support\Str::slug($label)) }}"
                               class="btn btn-ec-outline">{{ $routeName === 'reporting.reminders' ? 'Set up reminders' : 'Open communication board' }}</a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </section>

    <section class="ec-dashboard__section" aria-labelledby="dashboard-account-heading">
        <div class="ec-dashboard__section-heading">
            <h2 id="dashboard-account-heading" class="h4">Your account</h2>
        </div>
        <article class="ec-panel ec-dashboard__card ec-dashboard__account">
            <div class="ec-dashboard__account-info">
                <span class="ec-dashboard__icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </span>
                <div class="ec-dashboard__account-copy">
                    <strong>Parent profile</strong>
                    <span>{{ $parent['email'] }}</span>
                </div>
            </div>
            <a href="{{ route('account.profile.edit') }}" class="btn btn-ec-outline">Update profile</a>
        </article>
    </section>
</div>
@endsection
