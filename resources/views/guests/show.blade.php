@extends('layouts.app')

@section('title', $guest->name)

@section('content')
    <dl class="card details">
        <div><dt>Email</dt><dd>{{ $guest->email }}</dd></div>
        <div><dt>Phone</dt><dd>{{ $guest->phone }}</dd></div>
        <div><dt>Address</dt><dd>{{ $guest->address }}</dd></div>
    </dl>

    <h2>Bookings for this guest</h2>
    @include('partials.bookings-table')
    {{ $bookings->links('partials.pagination') }}
@endsection
