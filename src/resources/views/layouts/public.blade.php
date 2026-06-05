<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>@yield('title') | {{ $companyName ?? 'CMS' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css">
    <style>
        :root {
            --bs-primary: #2f80b7;
            --bs-primary-rgb: 47, 128, 183;
            --cms-primary: #2f80b7;
            --cms-primary-dark: #1d567d;
            --cms-primary-soft: #e8f4fb;
            --cms-border: #c9e4f4;
        }
        html, body { min-height: 100%; }
        body { background: #f7fbfd; color: #263640; min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1 0 auto; }
        footer { flex-shrink: 0; }
        a { color: var(--cms-primary-dark); }
        a:hover { color: #174662; }
        .btn-primary {
            --bs-btn-bg: var(--cms-primary);
            --bs-btn-border-color: var(--cms-primary);
            --bs-btn-hover-bg: var(--cms-primary-dark);
            --bs-btn-hover-border-color: var(--cms-primary-dark);
            --bs-btn-active-bg: var(--cms-primary-dark);
            --bs-btn-active-border-color: var(--cms-primary-dark);
        }
        .site-header { background: rgba(255, 255, 255, .94); border-bottom: 1px solid var(--cms-border); backdrop-filter: blur(10px); }
        .hero { background: linear-gradient(180deg, #eef8fd 0%, #ffffff 100%); border-bottom: 1px solid var(--cms-border); padding: 72px 0 54px; }
        .hero-title { max-width: 760px; letter-spacing: 0; }
        .hero-panel { background: #fff; border: 1px solid var(--cms-border); border-radius: 8px; padding: 20px; box-shadow: 0 12px 28px rgba(29, 86, 125, .08); }
        .section-heading { color: #1f3440; }
        .bg-soft-primary { background-color: var(--cms-primary-soft) !important; }
        .text-primary { color: var(--cms-primary-dark) !important; }
        .article-card { height: 100%; border: 1px solid #ddebf3 !important; border-radius: 8px; overflow: hidden; transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease; }
        .article-card:hover { transform: translateY(-2px); border-color: var(--cms-border) !important; box-shadow: 0 14px 32px rgba(29, 86, 125, .12) !important; }
        .article-card .card-body { padding: 1.15rem; display: flex; flex-direction: column; }
        .article-thumbnail { aspect-ratio: 16 / 9; overflow: hidden; background: #e7f4fb; color: var(--cms-primary-dark); text-decoration: none; }
        .article-thumbnail img { width: 100%; height: 100%; object-fit: cover; transition: transform .25s ease; }
        .article-card:hover .article-thumbnail img { transform: scale(1.035); }
        .article-thumbnail-placeholder { width: 100%; height: 100%; display: grid; place-items: center; background: linear-gradient(135deg, #e8f4fb 0%, #d4ebf7 100%); }
        .article-thumbnail-placeholder i { font-size: 2.4rem; opacity: .78; }
        .article-card-title { color: #1f3440; text-decoration: none; }
        .article-card-title:hover { color: var(--cms-primary-dark); }
        .article-read-link { margin-top: auto; color: var(--cms-primary-dark); font-weight: 600; text-decoration: none; }
        .article-read-link:hover { color: #174662; }
        .category-pill { border-color: var(--cms-border); color: var(--cms-primary-dark); background: #fff; }
        .category-pill:hover { background: var(--cms-primary-soft); border-color: var(--cms-primary); }
        .landing-band { background: #fff; border-top: 1px solid #eef5f9; border-bottom: 1px solid #eef5f9; }
        .featured-article { border: 1px solid #ddebf3; border-radius: 8px; overflow: hidden; background: #fff; }
        .featured-article img,
        .featured-article .article-thumbnail-placeholder { aspect-ratio: 16 / 9; width: 100%; height: 100%; object-fit: cover; }
        .article-detail-thumbnail { width: min(100%, 860px); overflow: hidden; border-radius: 8px; background: #e8f4fb; }
        .article-detail-thumbnail img { display: block; width: 100%; aspect-ratio: 16 / 9; object-fit: cover; }
        .article-content img { max-width: 100%; height: auto; border-radius: 8px; }
        .article-content figure.image { margin: 1.5rem 0; }
        .article-content figure.image img { display: block; margin: 0 auto; }
        .article-content figure.image-style-side,
        .article-content figure.image-style-align-left { max-width: 50%; }
        .article-content figure.image-style-side,
        .article-content figure.image-style-align-right { float: right; margin-left: 1.5rem; }
        .article-content figure.image-style-align-left { float: left; margin-right: 1.5rem; }
        .article-content figure.image-style-align-center { margin-left: auto; margin-right: auto; text-align: center; }
        .article-content::after { content: ""; display: block; clear: both; }
        @media (max-width: 767.98px) {
            .article-content figure.image-style-side,
            .article-content figure.image-style-align-left,
            .article-content figure.image-style-align-right { float: none; max-width: 100%; margin-left: 0; margin-right: 0; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg navbar-light container">
            <a class="navbar-brand fw-semibold" href="{{ route('public.home') }}">{{ $companyName ?? 'CMS' }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.articles') }}">Artikel</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Admin</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    @endauth
                </ul>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="py-4 border-top bg-white">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2 text-muted">
            <span>&copy; {{ date('Y') }} {{ $companyName ?? 'CMS' }}</span>
            <span>{{ \App\Models\Setting::getValue('company_email', '') }}</span>
        </div>
    </footer>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
