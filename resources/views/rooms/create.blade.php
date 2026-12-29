@extends('layouts.app')

@section('title', 'Add room')

@section('content')
    <form class="card form" method="POST" action="{{ route('rooms.store') }}">
        @include('rooms.form')
        <div class="actions">
            <button type="submit" class="button">Add room</button>
            <a href="{{ route('rooms.index') }}">Back to rooms</a>
        </div>
    </form>
@endsection
