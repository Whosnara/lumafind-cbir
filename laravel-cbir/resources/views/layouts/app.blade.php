<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LumaFind') | LumaFind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #18251f;
            --muted: #75827b;
            --line: #e5ebe5;
            --paper: #ffffff;
            --canvas: #f5f7f2;
            --forest: #1d4d3f;
            --forest-dark: #153c32;
            --lime: #d8f17a;
            --mint: #e9f2eb;
            --shadow: 0 18px 45px rgba(26, 49, 38, .08);
        }
        * { box-sizing: border-box; }
        body { min-height: 100vh; background: radial-gradient(ellipse at 12% 0%, #eef4e8 0, transparent 31rem), var(--canvas); color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }
        .site-nav { background: rgba(255,255,255,.88); border-bottom: 1px solid rgba(226,234,226,.9); backdrop-filter: blur(14px); }
        .nav-inner { min-height: 78px; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .brand-lockup { display: inline-flex; align-items: center; gap: .75rem; text-decoration: none; color: var(--ink); }
        .brand-mark { width: 42px; height: 42px; border-radius: 14px; display: grid; place-items: center; background: var(--forest); color: var(--lime); font-size: .88rem; font-weight: 800; letter-spacing: -.06em; box-shadow: 0 6px 15px rgba(29,77,63,.18); }
        .brand-name { display: block; font-size: 1.08rem; font-weight: 760; line-height: 1.1; letter-spacing: -.035em; }
        .brand-caption { display: block; margin-top: .2rem; color: var(--muted); font-size: .68rem; letter-spacing: .11em; text-transform: uppercase; }
        .nav-links { display: flex; align-items: center; gap: .35rem; flex-wrap: wrap; }
        .nav-links a { color: #65736b; font-size: .91rem; font-weight: 600; text-decoration: none; padding: .62rem .88rem; border-radius: 999px; transition: .18s ease; }
        .nav-links a:hover, .nav-links a.active { color: var(--forest); background: var(--mint); }
        .page-shell { padding-top: 2.25rem; padding-bottom: 4rem; }
        .page-intro { display: flex; align-items: end; justify-content: space-between; gap: 1.5rem; margin-bottom: 1.8rem; }
        .eyebrow { margin: 0 0 .55rem; color: #6b806f; font-size: .72rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
        .page-title { margin: 0; font-size: clamp(1.8rem, 3vw, 2.65rem); font-weight: 760; letter-spacing: -.055em; }
        .page-lead { max-width: 650px; margin: .6rem 0 0; color: var(--muted); line-height: 1.65; }
        .surface { background: var(--paper); border: 1px solid var(--line); border-radius: 22px; box-shadow: var(--shadow); }
        .btn { border-radius: 12px; font-weight: 650; padding: .68rem 1rem; }
        .btn-primary { --bs-btn-bg: var(--forest); --bs-btn-border-color: var(--forest); --bs-btn-hover-bg: var(--forest-dark); --bs-btn-hover-border-color: var(--forest-dark); --bs-btn-active-bg: var(--forest-dark); --bs-btn-active-border-color: var(--forest-dark); }
        .btn-secondary { --bs-btn-bg: #eef2ed; --bs-btn-border-color: #eef2ed; --bs-btn-color: #405148; --bs-btn-hover-bg: #e2e9e2; --bs-btn-hover-border-color: #e2e9e2; --bs-btn-hover-color: #263b30; }
        .btn-outline-secondary { --bs-btn-color: #52645a; --bs-btn-border-color: #d8e1d8; --bs-btn-hover-bg: #edf3ed; --bs-btn-hover-color: var(--forest); --bs-btn-hover-border-color: #d8e1d8; }
        .btn-danger { --bs-btn-bg: #a8483e; --bs-btn-border-color: #a8483e; --bs-btn-hover-bg: #913c34; --bs-btn-hover-border-color: #913c34; }
        .form-label { font-weight: 700; color: #35483d; }
        .form-control { border-color: #dfe7df; border-radius: 12px; padding: .78rem .9rem; }
        .form-control:focus { border-color: #86a990; box-shadow: 0 0 0 .22rem rgba(29,77,63,.11); }
        .form-hint { color: var(--muted); font-size: .84rem; }
        .alert { border: 0; border-radius: 14px; box-shadow: 0 8px 24px rgba(26,49,38,.05); }
        .stat-chip { display: inline-flex; align-items: center; gap: .45rem; padding: .55rem .8rem; background: #fff; border: 1px solid var(--line); border-radius: 999px; color: #53645a; font-size: .84rem; font-weight: 650; }
        .stat-dot { width: 8px; height: 8px; border-radius: 50%; background: #85a770; }
        .gallery-grid, .results-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.15rem; }
        .gallery-card, .result-card { overflow: hidden; border-radius: 19px; border: 1px solid var(--line); background: var(--paper); box-shadow: 0 7px 24px rgba(26,49,38,.045); transition: transform .2s ease, box-shadow .2s ease; }
        .gallery-card:hover, .result-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
        .image-frame { position: relative; overflow: hidden; background: #e9eee8; aspect-ratio: 4 / 3; }
        .image-frame img { width: 100%; height: 100%; display: block; object-fit: cover; }
        .feature-tag { position: absolute; top: .75rem; right: .75rem; padding: .38rem .62rem; background: rgba(255,255,255,.94); border-radius: 999px; color: var(--forest); font-size: .72rem; font-weight: 800; box-shadow: 0 3px 12px rgba(0,0,0,.08); }
        .gallery-body, .result-body { padding: 1rem 1.05rem 1.1rem; }
        .card-kicker { color: #819087; font-size: .68rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .gallery-title { margin: .28rem 0 .35rem; font-size: 1.04rem; font-weight: 730; letter-spacing: -.025em; }
        .gallery-description { min-height: 2.7em; margin: 0; color: var(--muted); font-size: .88rem; line-height: 1.5; }
        .card-actions { display: flex; gap: .45rem; flex-wrap: wrap; margin-top: 1rem; }
        .card-actions .btn { padding: .45rem .68rem; font-size: .8rem; }
        .rank-pill { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 12px; background: var(--forest); color: var(--lime); font-weight: 800; }
        .score-line { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-top: .8rem; color: var(--muted); font-size: .82rem; }
        .score-value { color: var(--ink); font-size: 1rem; font-weight: 800; }
        .similarity-track { height: 6px; margin-top: .55rem; overflow: hidden; border-radius: 99px; background: #edf1ed; }
        .similarity-fill { height: 100%; border-radius: inherit; background: linear-gradient(90deg, #8cb486, #d2e979); }
        .query-panel { display: grid; grid-template-columns: 180px 1fr; align-items: center; gap: 1.2rem; padding: 1rem; margin-bottom: 1.5rem; }
        .query-panel img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 14px; }
        .empty-state { padding: 3rem 1rem; color: var(--muted); text-align: center; }
        .detail-layout { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(280px, .85fr); overflow: hidden; }
        .detail-image { width: 100%; height: 100%; min-height: 380px; object-fit: cover; background: #e9eee8; }
        .detail-content { padding: clamp(1.3rem, 3vw, 2.2rem); }
        .feature-preview { display: block; overflow-wrap: anywhere; padding: .9rem 1rem; border-radius: 12px; background: #f3f6f1; color: #345344; font-size: .82rem; line-height: 1.7; }
        .form-panel { max-width: 760px; padding: clamp(1.25rem, 3vw, 2rem); }
        .site-footer { padding: 1.2rem 0 2rem; color: #8b968f; font-size: .8rem; text-align: center; }
        @media (max-width: 900px) { .gallery-grid, .results-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } }
        @media (max-width: 620px) { .nav-inner { align-items: flex-start; flex-direction: column; padding-top: .85rem; padding-bottom: .85rem; } .nav-links { width: 100%; gap: .1rem; } .nav-links a { padding: .48rem .62rem; font-size: .82rem; } .page-shell { padding-top: 1.5rem; } .page-intro { align-items: flex-start; flex-direction: column; } .gallery-grid, .results-grid { grid-template-columns: 1fr; } .query-panel { grid-template-columns: 1fr; } .query-panel img { max-width: 300px; } .detail-layout { grid-template-columns: 1fr; } .detail-image { min-height: 250px; max-height: 420px; } }
    </style>
</head>
<body>
    <nav class="site-nav">
        <div class="container nav-inner">
            <a class="brand-lockup" href="{{ route('images.index') }}" aria-label="LumaFind - Galeri">
                <span class="brand-mark">LF</span>
                <span>
                    <span class="brand-name">LumaFind</span>
                    <span class="brand-caption">Visual search studio</span>
                </span>
            </a>

            <div class="nav-links">
                <a class="{{ request()->routeIs('images.index', 'images.show', 'images.edit') ? 'active' : '' }}" href="{{ route('images.index') }}">Galeri</a>
                <a class="{{ request()->routeIs('images.create') ? 'active' : '' }}" href="{{ route('images.create') }}">Tambah gambar</a>
                <a class="{{ request()->routeIs('images.search*') ? 'active' : '' }}" href="{{ route('images.search.form') }}">Pencarian</a>
            </div>
        </div>
    </nav>

    <main class="container page-shell">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="container site-footer">LumaFind · Pencarian gambar berbasis komposisi warna</footer>
</body>
</html>