<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ config('app.name') }}</title>
    @include('partials.styles')
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">{{ config('app.name') }}</a>

        <nav class="nav" aria-label="Main">
            <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>@include('partials.icon', ['name' => 'dashboard']) Dashboard</a>
            <a href="{{ route('rooms.index') }}" @class(['active' => request()->routeIs('rooms.*')])>@include('partials.icon', ['name' => 'room']) Rooms</a>
            <a href="{{ route('guests.index') }}" @class(['active' => request()->routeIs('guests.*')])>@include('partials.icon', ['name' => 'guest']) Guests</a>
            <a href="{{ route('bookings.index') }}" @class(['active' => request()->routeIs('bookings.*')])>@include('partials.icon', ['name' => 'booking']) Bookings</a>
        </nav>

        <form class="logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <span class="muted">{{ auth()->user()->name }}</span>
            <button type="submit" class="link">Log out</button>
        </form>
    </aside>

    <main class="content">
        <header class="page-header">
            <h1>@yield('title')</h1>
            <div class="actions">@yield('actions')</div>
        </header>

        @if (session('success'))
            <p class="alert alert-success" role="status">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="alert alert-error" role="alert">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
