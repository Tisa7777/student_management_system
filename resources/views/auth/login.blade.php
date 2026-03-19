<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Login</title>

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
                    <h2>Login</h2>

                    <x-auth-session-status :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="login-form">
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

                        <div class="inputBx inputBx-password">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Password"
                                required
                                autocomplete="current-password"
                            >
                            <button type="button" class="toggle-password" aria-label="Show password" aria-pressed="false">
                                Show
                            </button>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="remember-row">
                            <label class="remember">
                                <input id="remember_me" type="checkbox" name="remember">
                                <span>Remember me</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}">Forget Password</a>
                            @endif
                        </div>

                        <div class="inputBx">
                            <input type="submit" value="Sign in">
                        </div>

                        <div class="links">
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}">Signup</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script>
            const toggle = document.querySelector(".toggle-password");
            const password = document.getElementById("password");
            if (toggle && password) {
                toggle.addEventListener("click", () => {
                    const isHidden = password.type === "password";
                    password.type = isHidden ? "text" : "password";
                    toggle.textContent = isHidden ? "Hide" : "Show";
                    toggle.setAttribute("aria-pressed", String(isHidden));
                    toggle.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");
                });
            }
        </script>
    </body>
</html>
