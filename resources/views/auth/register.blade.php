<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Register</title>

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
                    <h2>Register</h2>

                    <form method="POST" action="{{ route('register') }}" class="login-form">
                        @csrf

                        <div class="inputBx">
                            <input
                                id="name"
                                type="text"
                                name="name"
                                placeholder="Full name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                            >
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="inputBx">
                            <input
                                id="email"
                                type="email"
                                name="email"
                                placeholder="Email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                            >
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="inputBx">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Password"
                                required
                                autocomplete="new-password"
                            >
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="inputBx">
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                placeholder="Confirm password"
                                required
                                autocomplete="new-password"
                            >
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="inputBx">
                            <input type="submit" value="Create account">
                        </div>

                        <div class="links">
                            <a href="{{ route('login') }}">Already registered?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
