{{-- Shared look for P001 pages, copied from SDD section 6.2.1 (soft green, cream background, serif headings).
     Temporary: the PM may later move this into the shared layout/CSS. --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    :root{--ec-bg:#f8f5ec;--ec-card:#fdfcf7;--ec-green:#dce8da;--ec-green-d:#c9dcc6;--ec-ink:#4a5d4a;--ec-muted:#7d8a7d;--ec-line:#e6e3d6;}
    body{background:var(--ec-bg);color:var(--ec-ink);font-family:'Nunito',sans-serif;}
    h1,h2,.ec-serif{font-family:'Lora',serif;font-weight:400;color:var(--ec-ink);}
    .ec-logo{font-family:'Lora',serif;font-size:1.25rem;color:var(--ec-ink);text-decoration:none;display:inline-flex;align-items:center;gap:.5rem}
    .ec-input,.form-control,.form-select{background:var(--ec-card);border:1px solid var(--ec-line);border-radius:12px;padding:.7rem .9rem;font-size:.9rem;color:var(--ec-ink)}
    .form-control:focus,.form-select:focus{border-color:#9db99a;box-shadow:0 0 0 .2rem rgba(157,185,154,.25);background:var(--ec-card)}
    .form-label{font-weight:700;font-size:.8rem;margin-bottom:.3rem}
    .btn-ec{background:var(--ec-green);border:0;color:var(--ec-ink);font-weight:700;font-size:.85rem;border-radius:12px;padding:.7rem 1.2rem;box-shadow:0 2px 4px rgba(74,93,74,.12)}
    .btn-ec:hover{background:var(--ec-green-d);color:var(--ec-ink)}
    .btn-ec-outline{background:var(--ec-card);border:1px solid var(--ec-line);color:var(--ec-ink);font-weight:600;font-size:.85rem;border-radius:12px;padding:.7rem 1.2rem}
    .btn-ec-outline:hover{background:#f1eee2;color:var(--ec-ink)}
    .table.ec-screening-table > :not(caption) > * > *{color:var(--ec-ink);background-color:transparent;border-bottom:1px solid var(--ec-line);box-shadow:none}
    .table.ec-screening-table > thead > tr > th{padding:1rem .9rem;background-color:var(--ec-green);border-bottom:1px solid var(--ec-line);font-size:.72rem;letter-spacing:.04em;text-transform:uppercase;white-space:nowrap}
    .table.ec-screening-table > tbody > tr:last-child > td{border-bottom:0}
    .ec-risk-badge{display:inline-flex;align-items:center;padding:.38rem .7rem;border:1px solid transparent;border-radius:999px;font-size:.78rem;font-weight:700;white-space:nowrap}
    .ec-risk-badge--low{background:#e9f2e6;border-color:#d3e2cf;color:#35563a}
    .ec-risk-badge--moderate{background:#fbf0d7;border-color:#f0dfb5;color:#795717}
    .ec-risk-badge--high{background:#f8e5e2;border-color:#edcfca;color:#873e37}
    a{color:var(--ec-ink)}
    .ec-alert{border-radius:12px;font-size:.8rem;font-weight:700;padding:.7rem 1rem;text-align:center}
    .ec-alert.ok{background:#e9f5e4;border:2px solid #5fb15a;color:#2f7a2b;text-transform:uppercase;letter-spacing:.02em}
    .ec-alert.err{background:#fbe9e7;border:2px solid #e08b82;color:#a2362c}
</style>
