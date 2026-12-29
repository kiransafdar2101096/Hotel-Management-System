@extends('layouts.app')

@section('title', "Room {$room->room_number}")

@section('actions')
    <a class="button button-light" href="{{ route('rooms.edit', $room) }}">Edit</a>
    @include('partials.confirm', [
        'label' => 'Delete',
        'confirm' => "Delete room {$room->room_number}",
        'action' => route('rooms.destroy', $room),
        'method' => 'DELETE',
    ])
@endsection

@section('content')
    <dl class="card details">
        <div><dt>Type</dt><dd>{{ $room->type }}</dd></div>
        <div><dt>Price per night</dt><dd>{{ config('hotel.currency') }}{{ number_format($room->price_per_night, 2) }}</dd></div>
        <div><dt>Status today</dt><dd><span class="badge badge-{{ $room->displayStatus() }}">{{ ucfirst($room->displayStatus()) }}</span></dd></div>
    </dl>

    <h2>Bookings for this room</h2>
    @include('partials.bookings-table')
    {{ $bookings->links('partials.pagination') }}
@endsection
