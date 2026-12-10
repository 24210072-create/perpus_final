<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#14241f">
    <title>@yield('title', 'Perpustakaan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --ink: #18231f; --muted: #69736e; --leaf: #456956; --gold: #d9b66f; }
        * { box-sizing: border-box; }
        body { margin: 0; min-width: 320px; min-height: 100vh; color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }
        .guest-page {
            min-height: 100vh; min-height: 100svh; display: grid;
            grid-template-columns: minmax(0, 1.12fr) minmax(390px, .88fr);
            background-image: linear-gradient(90deg, rgba(13, 28, 23, .70) 0%, rgba(13, 28, 23, .48) 48%, rgba(13, 28, 23, .20) 100%), url('/images/library-background.png');
            background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;
        }
        .guest-hero { display: flex; flex-direction: column; justify-content: space-between; padding: clamp(28px, 5vw, 72px); color: #fff; }
        .guest-brand { display: inline-flex; align-items: center; gap: 13px; width: fit-content; color: #fff; text-decoration: none; font-weight: 700; letter-spacing: .02em; }
        .guest-brand-mark { display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid rgba(255,255,255,.55); border-radius: 14px; background: rgba(255,255,255,.14); font-size: 22px; }
        .guest-hero-copy { max-width: 650px; margin: auto 0; padding: 76px 0; }
        .guest-eyebrow { display: inline-flex; align-items: center; gap: 9px; margin-bottom: 18px; color: #f0d79e; font-size: 12px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; }
        .guest-eyebrow::before { content: ''; width: 25px; height: 1px; background: currentColor; }
        .guest-hero h1 { max-width: 640px; margin: 0 0 20px; font-family: Georgia, "Times New Roman", serif; font-size: clamp(40px, 5.3vw, 72px); font-weight: 500; line-height: 1.04; letter-spacing: -.035em; }
        .guest-hero-copy p { max-width: 490px; margin: 0; color: rgba(255,255,255,.84); font-size: clamp(15px, 1.25vw, 18px); line-height: 1.75; }
        .guest-hero-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 20px; margin-top: 30px; }
        .guest-hero-link { display: inline-flex; align-items: center; justify-content: center; min-height: 46px; padding: 0 20px; border: 1px solid rgba(255,255,255,.72); border-radius: 999px; color: #fff; text-decoration: none; font-size: 14px; font-weight: 650; transition: background .18s ease, color .18s ease; }
        .guest-hero-link:hover { background: #fff; color: var(--ink); }
        .guest-tagline { color: rgba(255,255,255,.68); font-size: 12px; letter-spacing: .04em; }
        .guest-auth { display: flex; align-items: center; justify-content: center; padding: clamp(20px, 4vw, 58px); }
        .guest-card { width: min(100%, 480px); padding: clamp(28px, 4vw, 46px); border: 1px solid rgba(255,255,255,.65); border-radius: 24px; background: rgba(255,255,255,.96); box-shadow: 0 25px 80px rgba(8, 20, 15, .24); }
        .guest-card-brand { margin-bottom: 26px; color: var(--leaf); font-size: 11px; font-weight: 750; letter-spacing: .15em; text-transform: uppercase; }
        .guest-card h2 { margin: 0 0 8px; font-family: Georgia, "Times New Roman", serif; font-size: clamp(28px, 3vw, 36px); font-weight: 600; letter-spacing: -.025em; }
        .guest-card-intro { margin-bottom: 25px; color: var(--muted); font-size: 14px; line-height: 1.65; }
        .guest-card .form-label { margin-bottom: 7px; color: #35433c; font-size: 13px; font-weight: 650; }
        .guest-card .form-control { min-height: 48px; border-color: #dce3de; border-radius: 11px; background: #fbfcfb; font-size: 14px; }
        .guest-card .form-control:focus { border-color: #789681; box-shadow: 0 0 0 .22rem rgba(69,105,86,.14); }
        .guest-card .form-check-label { color: var(--muted); font-size: 13px; }
        .guest-card .form-check-input:checked { border-color: var(--leaf); background-color: var(--leaf); }
        .guest-card .btn-primary { min-height: 48px; border: 0; border-radius: 11px; background: var(--leaf); font-size: 14px; font-weight: 700; }
        .guest-card .btn-primary:hover { background: #354f40; }
        .guest-card a:not(.btn) { color: var(--leaf); font-size: 13px; font-weight: 600; text-decoration: none; }
        .guest-card a:not(.btn):hover { text-decoration: underline; }
        .guest-card .alert { border: 0; border-radius: 11px; font-size: 13px; }
        @media (max-width: 900px) {
            .guest-page { grid-template-columns: 1fr; background-attachment: scroll; background-position: center; }
            .guest-hero { min-height: 36svh; padding: 24px clamp(22px, 6vw, 48px) 10px; }
            .guest-brand-mark { width: 38px; height: 38px; border-radius: 12px; font-size: 19px; }
            .guest-hero-copy { padding: 34px 0 24px; }
            .guest-hero-copy h1 { max-width: 540px; font-size: clamp(34px, 8vw, 54px); }
            .guest-hero-copy p { max-width: 560px; font-size: 14px; }
            .guest-hero-actions { margin-top: 19px; }
            .guest-tagline { display: none; }
            .guest-auth { align-items: flex-start; padding: 12px 18px 30px; }
            .guest-card { max-width: 560px; padding: clamp(24px, 6vw, 38px); }
        }
        @media (max-width: 480px) {
            .guest-hero { min-height: 32svh; padding-top: 20px; }
            .guest-hero-copy { padding: 25px 0 18px; }
            .guest-hero-copy h1 { margin-bottom: 11px; font-size: 36px; }
            .guest-hero-copy p { font-size: 13px; line-height: 1.55; }
            .guest-hero-actions { margin-top: 14px; }
            .guest-hero-link { min-height: 40px; padding: 0 16px; font-size: 13px; }
            .guest-auth { padding-right: 14px; padding-left: 14px; }
            .guest-card { border-radius: 19px; }
            .guest-card-brand { margin-bottom: 19px; }
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
    </style>
</head>
<body>
    <main class="guest-page">
        <section class="guest-hero" aria-label="Beranda perpustakaan">
            <a class="guest-brand" href="{{ route('login') }}">
                <span class="guest-brand-mark" aria-hidden="true">⌂</span>
                <span>Perpustakaan</span>
            </a>

            <div class="guest-hero-copy">
                <div class="guest-eyebrow">Ruang baca bersama</div>
                <h1>Temukan cerita dan pengetahuan baru.</h1>
                <p>Jelajahi koleksi, pinjam buku, dan ikuti perjalanan bacamu dari satu tempat.</p>
                <div class="guest-hero-actions">
                    @if (request()->routeIs('login'))
                        <a class="guest-hero-link" href="{{ route('register') }}">Daftar sebagai anggota <span class="ms-2" aria-hidden="true">→</span></a>
                    @else
                        <a class="guest-hero-link" href="{{ route('login') }}">Masuk ke akun <span class="ms-2" aria-hidden="true">→</span></a>
                    @endif
                </div>
            </div>

            <div class="guest-tagline">Buka buku. Buka kemungkinan.</div>
        </section>

        <section class="guest-auth" aria-label="Masuk atau kelola akun">
            <div class="guest-card">
                <div class="guest-card-brand">Portal Perpustakaan</div>
                <h2>@yield('heading')</h2>
                <p class="guest-card-intro">Masuk untuk melanjutkan ke layanan perpustakaan.</p>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </section>
    </main>
</body>
</html>
