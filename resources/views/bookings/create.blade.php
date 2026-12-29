@extends('layouts.app')

@section('title', 'New booking')

@section('content')
    @include('bookings.dates', ['action' => route('bookings.create')])

    @if ($rooms !== null)
        <form class="card form" method="POST" action="{{ route('bookings.store') }}">
            @include('bookings.form')
            <div class="actions">
                <button type="submit" class="button">Create booking</button>
                <a href="{{ route('bookings.index') }}">Back to bookings</a>
            </div>
        </form>
    @endif
@endsection
