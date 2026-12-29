<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in - {{ config('app.name') }}</title>
    @include('partials.styles')
</head>
<body>
<div class="login">
    <div class="login-art">
        @include('partials.hotel-art')
    </div>

    <main class="login-panel">
        <a class="login-brand" href="{{ route('home') }}">{{ config('app.name') }}</a>

        <h1>Admin login</h1>
        <p class="muted">Manage your rooms, guests and bookings.</p>

        <form class="login-form" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @include('partials.error', ['field' => 'email'])
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @include('partials.error', ['field' => 'password'])
            </div>
            <button type="submit" class="button">Log in</button>
        </form>

        <p class="login-back"><a href="{{ route('home') }}">Back to home page</a></p>
    </main>
</div>
</body>
</html>
