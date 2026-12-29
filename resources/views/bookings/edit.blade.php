@extends('layouts.app')

@section('title', "Edit booking #{$booking->id}")

@section('content')
    @include('bookings.dates', ['action' => route('bookings.edit', $booking)])

    @if ($rooms !== null)
        <form class="card form" method="POST" action="{{ route('bookings.update', $booking) }}">
            @method('PUT')
            @include('bookings.form')
            <div class="actions">
                <button type="submit" class="button">Save changes</button>
                <a href="{{ route('bookings.show', $booking) }}">Back to booking</a>
            </div>
        </form>
    @endif
@endsection
