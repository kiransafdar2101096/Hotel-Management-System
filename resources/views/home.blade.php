<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @include('partials.styles')
</head>
<body>
<div class="landing">
    <header class="landing-header">
        <strong class="landing-brand">{{ config('app.name') }}</strong>
        @auth
            <a class="button" href="{{ route('dashboard') }}">Dashboard</a>
        @else
            <a class="button" href="{{ route('login') }}">Admin login</a>
        @endauth
    </header>

    <main>
        <section class="hero">
            <h1>A comfortable room for every stay</h1>
            <p>Choose from single, double and deluxe rooms. Contact the front desk to book yours.</p>
        </section>

        <h2>Our rooms</h2>
        <div class="room-types">
            @foreach ([
                'Single' => 'For one guest travelling alone.',
                'Double' => 'For two guests sharing a room.',
                'Deluxe' => 'Our top room type, for a more special stay.',
            ] as $type => $description)
                <article class="card room-type">
                    @include('partials.icon', ['name' => 'room'])
                    <h3>{{ $type }}</h3>
                    <p class="muted">{{ $description }}</p>
                    @isset($prices[$type])
                        <p>From <strong>{{ config('hotel.currency') }}{{ number_format($prices[$type], 2) }}</strong> per night</p>
                    @endisset
                </article>
            @endforeach
        </div>
    </main>

    <footer class="muted">&copy; {{ now()->year }} {{ config('app.name') }}</footer>
</div>
</body>
</html>
