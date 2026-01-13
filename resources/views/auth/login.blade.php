@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #979297ff, #d6a8d6);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', sans-serif;
    }

    .login-card {
    width: 420px;
    border: 5px solid transparent;
    border-radius: 20px;
    background: 
        linear-gradient(white, white) padding-box,
        linear-gradient(135deg, #ff63b1ff, #b500b8ff) border-box;
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
    padding: 40px 35px;
    transition: all 0.3s ease-in-out;
}


    .login-card:hover {
        /* transform: translateY(-5px); */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .form-control {
        border-radius: 10px;
        padding: 10px 12px;
    }

    .btn-primary {
        background-color: #b580b5;
        border: none;
        border-radius: 10px;
        padding: 10px;
        width: 100%;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #9b5f9b;
        transform: scale(1.02);
    }

    .btn-link {
        color: #d0a6d0ff;
        font-size: 14px;
        text-decoration: none;
    }

    .btn-link:hover {
        text-decoration: underline;
        color: #9b5f9b;
    }
</style>

<div class="container-fluid d-flex justify-content-center align-items-center vh-100">
    <div class="login-card">
        <div class="text-center mb-4"style="color:#b580b5">
            <h2 class="fw-bold" >
               <i class="bi bi-person-circle"></i>
                {{ __('Login') }}
            </h2>
            <p class="text-muted">Welcome back! Please sign in to continue.</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">{{ __('Email Address') }}</label>
                <input id="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                @error('email')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="current-password">

                @error('password')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary">{{ __('Login') }}</button>
            </div>

            <!-- Forgot Password -->
            @if (Route::has('password.request'))
                <div class="text-center">
                    <a class="btn-link" href="{{ route('password.request') }}">
                        {{ __('Forgot Your Password?') }}
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

@endsection
