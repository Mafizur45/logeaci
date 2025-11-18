@extends('layouts.app')

@section('content')
<style>
    /* Background for the whole page under navbar */
    main {
        background: linear-gradient(135deg, #4e54c8, #8f94fb);
        min-height: calc(100vh - 70px);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
        padding: 40px;
        width: 100%;
        max-width: 420px;
        color: #fff;
    }

    .login-card h3 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: 600;
        color: #fff;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        border-radius: 10px;
        color: #fff;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.2);
        box-shadow: none;
        color: #fff;
    }

    .form-check-label {
        color: #f1f1f1;
    }

    .btn-primary {
        width: 100%;
        background-color: #6c63ff;
        border: none;
        border-radius: 10px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #5548e3;
        transform: translateY(-2px);
    }

    .btn-link {
        color: #d1d1ff;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .btn-link:hover {
        text-decoration: underline;
        color: #fff;
    }

    ::placeholder {
        color: #ddd;
    }
</style>

<div class="login-card">
    <h3>Welcome Back 👋</h3>
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email Address') }}</label>
            <input id="email" type="email" placeholder="Enter your email"
                class="form-control @error('email') is-invalid @enderror"
                name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            @error('email')
                <span class="invalid-feedback text-light" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" type="password" placeholder="Enter your password"
                class="form-control @error('password') is-invalid @enderror"
                name="password" required autocomplete="current-password">
            @error('password')
                <span class="invalid-feedback text-light" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input class="form-check-input" type="checkbox" name="remember"
                id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">{{ __('Remember Me') }}</label>
        </div>

        <button type="submit" class="btn btn-primary mb-3">
            {{ __('Login') }}
        </button>

        @if (Route::has('password.request'))
            <div class="text-center">
                <a class="btn-link" href="{{ route('password.request') }}">
                    {{ __('Forgot Your Password?') }}
                </a>
            </div>
        @endif
    </form>
</div>
@endsection
