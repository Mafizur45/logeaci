@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
    <div class="card shadow-lg border-0 rounded-4" style="width: 480px;">
        <div class="card-header text-center bg-primary text-white py-3 rounded-top-4">
            <h3 class="mb-0 fw-bold">{{ __('Create an Account') }}</h3>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">{{ __('Full Name') }}</label>
                    <input id="name" type="text"
                        class="form-control form-control-lg @error('name') is-invalid @enderror"
                        name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                        placeholder="Enter your full name">

                    @error('name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">{{ __('Email Address') }}</label>
                    <input id="email" type="email"
                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required autocomplete="email"
                        placeholder="example@email.com">

                    @error('email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                    <input id="password" type="password"
                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                        name="password" required autocomplete="new-password"
                        placeholder="Enter a strong password">

                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password-confirm" class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
                    <input id="password-confirm" type="password"
                        class="form-control form-control-lg"
                        name="password_confirmation" required autocomplete="new-password"
                        placeholder="Confirm your password">
                </div>

                <!-- Submit Button -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                        {{ __('Register Now') }}
                    </button>
                </div>
            </form>
        </div>

        <div class="card-footer text-center bg-white py-3 rounded-bottom-4">
            <p class="mb-0">
                Already have an account?
                <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">
                    Login here
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
