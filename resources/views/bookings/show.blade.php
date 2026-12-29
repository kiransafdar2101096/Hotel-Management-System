@extends('layouts.app')

@section('title', "Booking #{$booking->id}")

@section('actions')
    @if ($booking->canBeChanged())
        <a class="button button-light" href="{{ route('bookings.edit', $booking) }}">Edit</a>
        @include('partials.confirm', [
            'label' => 'Cancel booking',
            'confirm' => 'Yes, cancel this booking',
            'action' => route('bookings.cancel', $booking),
            'method' => 'PATCH',
        ])
    @endif
@endsection

@section('content')
    <dl class="card details">
        <div><dt>Status</dt><dd><span class="badge badge-{{ $booking->displayStatus() }}">{{ ucfirst($booking->displayStatus()) }}</span></dd></div>
        <div><dt>Guest</dt><dd><a href="{{ route('guests.show', $booking->guest) }}">{{ $booking->guest->name }}</a></dd></div>
        <div><dt>Room</dt><dd><a href="{{ route('rooms.show', $booking->room) }}">{{ $booking->room->room_number }}</a> ({{ $booking->room->type }})</dd></div>
        <div><dt>Check-in</dt><dd>{{ $booking->check_in->format('d M Y') }}</dd></div>
        <div><dt>Check-out</dt><dd>{{ $booking->check_out->format('d M Y') }}</dd></div>
        <div><dt>Nights</dt><dd>{{ $booking->nights() }}</dd></div>
        <div><dt>Total price</dt><dd><strong>{{ config('hotel.currency') }}{{ number_format($booking->total_price, 2) }}</strong></dd></div>
    </dl>
@endsection
