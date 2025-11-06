@extends('layouts.app')

@section('content')
<style>
    body {
        background: #000 !important;
        color: #f5c518 !important;
    }
    .card {
        background-color: #1a1a1a;
        border: 1px solid #f5c518;
        color: #fff;
    }
    .card-header {
        background-color: #000;
        border-bottom: 1px solid #f5c518;
        font-weight: 600;
        color: #f5c518;
    }
    label {
        color: #f5c518;
    }
    input.form-control {
        background-color: #111;
        border: 1px solid #555;
        color: #fff;
    }
    input.form-control:focus {
        border-color: #f5c518;
        box-shadow: none;
    }
    .btn-custom {
        background-color: #f5c518;
        color: #000;
        font-weight: 600;
        border-radius: 5px;
        border: none;
    }
    .btn-custom:hover {
        background-color: #d4a514;
        color: #000;
    }
    a.text-link {
        color: #f5c518;
        text-decoration: underline;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember"
                                        id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4 d-flex gap-2">
                                <button type="submit" class="btn btn-custom">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-custom" href="{{ route('password.request') }}">
                                        {{ __('Forgot Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
