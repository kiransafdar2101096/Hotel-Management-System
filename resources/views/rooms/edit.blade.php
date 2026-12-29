@extends('layouts.app')

@section('title', "Edit room {$room->room_number}")

@section('content')
    <form class="card form" method="POST" action="{{ route('rooms.update', $room) }}">
        @method('PUT')
        @include('rooms.form')
        <div class="actions">
            <button type="submit" class="button">Save changes</button>
            <a href="{{ route('rooms.show', $room) }}">Back to room</a>
        </div>
    </form>
@endsection
