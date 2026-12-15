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
    a{color:var(--ec-ink)}
    .ec-alert{border-radius:12px;font-size:.8rem;font-weight:700;padding:.7rem 1rem;text-align:center}
    .ec-alert.ok{background:#e9f5e4;border:2px solid #5fb15a;color:#2f7a2b;text-transform:uppercase;letter-spacing:.02em}
    .ec-alert.err{background:#fbe9e7;border:2px solid #e08b82;color:#a2362c}
</style>
