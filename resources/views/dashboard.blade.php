@extends('layouts.app')

@section('title', 'Dashboard')

@section('actions')
    <a class="button" href="{{ route('bookings.create') }}">New booking</a>
@endsection

@section('content')
    <div class="stats">
        <div class="card stat">
            <span class="stat-label">Total rooms</span>
            <strong>{{ $totalRooms }}</strong>
            <span class="muted">{{ $maintenanceRooms }} in maintenance</span>
        </div>
        <div class="card stat">
            <span class="stat-label">Available rooms</span>
            <strong>{{ $availableRooms }}</strong>
            <span class="muted">Free tonight</span>
        </div>
        <div class="card stat">
            <span class="stat-label">Occupied rooms</span>
            <strong>{{ $occupiedRooms }}</strong>
            <span class="muted">Booked tonight</span>
        </div>
        <div class="card stat">
            <span class="stat-label">Total bookings</span>
            <strong>{{ $totalBookings }}</strong>
            <span class="muted">{{ $cancelledBookings }} cancelled</span>
        </div>
    </div>

    <h2>Recent bookings</h2>
    @include('partials.bookings-table', ['bookings' => $recentBookings])
@endsection
