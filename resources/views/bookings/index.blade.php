@extends('layouts.app')

@section('title', 'Bookings')

@section('actions')
    <a class="button" href="{{ route('bookings.create') }}">New booking</a>
@endsection

@section('content')
    @include('partials.bookings-table')
    {{ $bookings->links('partials.pagination') }}
@endsection
