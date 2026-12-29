<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in - {{ config('app.name') }}</title>
    @include('partials.styles')
</head>
<body>
<main class="login">
    <h1>{{ config('app.name') }}</h1>
    <p class="muted">Log in with your admin account.</p>

    <form class="card form" method="POST" action="{{ route('login') }}">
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
</body>
</html>
