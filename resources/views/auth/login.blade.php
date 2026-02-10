@extends('layouts.auth')

@section('title', __('app.login_title').' | '.__('app.app_name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="auth-card p-4">
            <div class="text-center mb-3">
                <div class="fw-bold text-dark" style="font-size: 22px;">🎬 {{ __('app.app_name') }}</div>
                <div class="text-muted small">{{ __('app.login_title') }}</div>
            </div>

            <form method="POST" action="/login">
                @csrf

                <div class="mb-3">
                    <label class="form-label">{{ __('app.username') }}</label>
                    <input type="text" name="username" class="form-control" required autocomplete="username">
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('app.password') }}</label>
                    <input type="password" name="password" class="form-control" required autocomplete="current-password">
                </div>

                <button class="btn btn-primary w-100 fw-semibold">
                    {{ __('app.login_button') }}
                </button>
            </form>
        </div>

        <p class="text-center text-white-50 mt-3 small mb-0">
            Simple Movie App with OMDb API
        </p>
    </div>
</div>
@endsection
