<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Forgot Password</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="login-body">
        <div class="login-stage">
            <div class="login-orb orb-1"></div>
            <div class="login-orb orb-2"></div>
            <div class="login-orb orb-3"></div>

            <div class="square">
                <i style="--clr:#39ff88;"></i>
                <i style="--clr:#ff3d8b;"></i>
                <i style="--clr:#ffe66d;"></i>

                <div class="login">
                    <div class="login-brand">
                        <span class="brand-badge">EDU</span>
                        <p>{{ config('app.name', 'Student Management System') }}</p>
                    </div>
                    <h2>Reset Password</h2>

                    <p class="text-sm text-slate-700 text-center">
                        Enter your email and we will send you a password reset link.
                    </p>

                    <x-auth-session-status :status="session('status')" />

                    <form method="POST" action="{{ route('password.email') }}" class="login-form">
                        @csrf

                        <div class="inputBx">
                            <input
                                id="email"
                                type="email"
                                name="email"
                                placeholder="Email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                            >
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="inputBx">
                            <input type="submit" value="Send reset link">
                        </div>

                        <div class="links">
                            <a href="{{ route('login') }}">Back to login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
