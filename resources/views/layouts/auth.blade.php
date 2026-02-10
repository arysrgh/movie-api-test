<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('app.login_title').' | '.__('app.app_name'))</title>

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
        .nav-glass{
            background: var(--glass);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            border-radius: 16px;
        }
        .auth-card{
            background: rgba(255,255,255,.92);
            border: 1px solid rgba(0,0,0,.06);
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,.22);
        }
        .toast-container{
            z-index: 2000;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="nav-glass px-3 py-2 mb-4 d-flex align-items-center justify-content-between">
        <div class="text-white fw-semibold">🎬 {{ __('app.app_name') }}</div>

        <div class="dropdown">
            <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                {{ __('app.language') }}: {{ strtoupper(app()->getLocale()) }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('lang.switch', ['lang' => 'en']) }}">{{ __('app.english') }}</a></li>
                <li><a class="dropdown-item" href="{{ route('lang.switch', ['lang' => 'id']) }}">{{ __('app.indonesian') }}</a></li>
            </ul>
        </div>
    </div>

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

    @yield('content')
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
</body>
</html>


