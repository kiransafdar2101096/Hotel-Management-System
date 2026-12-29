<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @include('partials.styles')
</head>
<body class="landing">
<header class="landing-header">
    <div class="container">
        <strong class="landing-brand">{{ config('app.name') }}</strong>
        <nav class="landing-nav" aria-label="Main">
            <a href="#rooms">Rooms</a>
            <a href="#booking">How to book</a>
            @auth
                <a class="button" href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a class="button" href="{{ route('login') }}">Admin login</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    <section class="container hero">
        <div>
            <h1>A comfortable room for every stay</h1>
            <p>Choose from single, double and deluxe rooms, then contact the front desk to book yours.</p>
            <a class="button" href="#rooms">See our rooms</a>
        </div>
        @include('partials.hotel-art')
    </section>

    <section class="rooms-section" id="rooms">
        <div class="container">
            <h2>Our rooms</h2>
            <div class="room-types">
                @foreach ([
                    'Single' => 'For one guest travelling alone.',
                    'Double' => 'For two guests sharing a room.',
                    'Deluxe' => 'Our top room type, for a more special stay.',
                ] as $type => $description)
                    <article class="room-type">
                        <h3>{{ $type }}</h3>
                        <p class="muted">{{ $description }}</p>
                        @isset($prices[$type])
                            <p class="room-price">From <strong>{{ config('hotel.currency') }}{{ number_format($prices[$type], 2) }}</strong> per night</p>
                        @endisset
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="container" id="booking">
        <h2>How to book</h2>
        <ol class="steps">
            <li><strong>Pick a room type</strong><span class="muted">Single, double or deluxe.</span></li>
            <li><strong>Contact the front desk</strong><span class="muted">Tell us your check-in and check-out dates.</span></li>
            <li><strong>We reserve your room</strong><span class="muted">We confirm a free room and the total price.</span></li>
        </ol>
    </section>
</main>

<footer class="landing-footer">
    <div class="container">&copy; {{ now()->year }} {{ config('app.name') }}</div>
</footer>
</body>
</html>
