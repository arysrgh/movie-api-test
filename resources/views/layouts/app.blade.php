<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('app.app_name'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root{
            --app-bg1:#0b1020;
            --app-bg2:#131b3a;
            --glass: rgba(255,255,255,.08);
            --glass-border: rgba(255,255,255,.14);
        }
        body{
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            background: radial-gradient(1200px 600px at 10% 10%, rgba(91, 141, 255, .35), transparent 60%),
                        radial-gradient(900px 500px at 90% 20%, rgba(255, 87, 166, .22), transparent 55%),
                        linear-gradient(180deg, var(--app-bg1), var(--app-bg2));
            min-height: 100vh;
        }
        .app-shell{
            padding: 24px 0 48px;
        }
        .app-card{
            background: rgba(255,255,255,.92);
            border: 1px solid rgba(0,0,0,.06);
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,.22);
        }
        .nav-glass{
            background: var(--glass);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            border-radius: 16px;
        }
        .brand-badge{
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 999px;
            padding: 8px 12px;
            display: inline-flex;
            gap: 8px;
            align-items: center;
        }
        .movie-poster{
            height: 340px;
            object-fit: cover;
        }
        .movie-card:hover{
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(0,0,0,.14);
        }
        .movie-card{
            transition: .18s ease;
            border-radius: 16px;
            overflow: hidden;
        }
        .toast-container{
            z-index: 2000;
        }
    </style>

    @stack('head')
</head>
<body>

<div class="container app-shell">
    <nav class="nav-glass px-3 py-2 mb-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-badge text-white fw-semibold">
                <span>🎬</span>
                <span>{{ __('app.app_name') }}</span>
            </span>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('movies.index') }}" class="btn btn-sm btn-outline-light">
                {{ __('app.menu_movies') }}
            </a>
            <a href="{{ route('favorites.index') }}" class="btn btn-sm btn-outline-warning">
                {{ __('app.menu_favorites') }}
            </a>

            <div class="dropdown">
                <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ __('app.language') }}: {{ strtoupper(app()->getLocale()) }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('lang.switch', ['lang' => 'en']) }}">{{ __('app.english') }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('lang.switch', ['lang' => 'id']) }}">{{ __('app.indonesian') }}</a></li>
                </ul>
            </div>

            <a href="{{ route('logout') }}" class="btn btn-sm btn-danger">
                {{ __('app.menu_logout') }}
            </a>
        </div>
    </nav>

    {{-- Toast popups --}}
    <div class="toast-container position-fixed top-0 end-0 p-3">
        @if(session('success'))
            <div class="toast align-items-center text-bg-success border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="2400">
                <div class="d-flex">
                    <div class="toast-body">{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="toast align-items-center text-bg-danger border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
                <div class="d-flex">
                    <div class="toast-body">{{ session('error') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
    </div>

    <div class="app-card p-3 p-md-4">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        var toastElList = [].slice.call(document.querySelectorAll('.toast'));
        toastElList.forEach(function (toastEl) {
            var t = new bootstrap.Toast(toastEl);
            t.show();
        });
    })();
</script>

@stack('scripts')
</body>
</html>
