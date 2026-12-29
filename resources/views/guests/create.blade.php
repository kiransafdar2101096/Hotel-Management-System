@extends('layouts.app')

@section('title', 'Add guest')

@section('content')
    <form class="card form" method="POST" action="{{ route('guests.store') }}">
        @csrf
        <div class="field">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" maxlength="255" value="{{ old('name') }}" required>
            @include('partials.error', ['field' => 'name'])
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="255" value="{{ old('email') }}" required>
            @include('partials.error', ['field' => 'email'])
        </div>
        <div class="field">
            <label for="phone">Phone</label>
            <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone') }}" required>
            @include('partials.error', ['field' => 'phone'])
        </div>
        <div class="field">
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="3" maxlength="255" required>{{ old('address') }}</textarea>
            @include('partials.error', ['field' => 'address'])
        </div>
        <div class="actions">
            <button type="submit" class="button">Add guest</button>
            <a href="{{ route('guests.index') }}">Back to guests</a>
        </div>
    </form>
@endsection
