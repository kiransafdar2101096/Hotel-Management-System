@extends('layouts.app')

@section('title', 'Guests')

@section('actions')
    <a class="button" href="{{ route('guests.create') }}">Add guest</a>
@endsection

@section('content')
    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th class="number">Bookings</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($guests as $guest)
                    <tr>
                        <td><a href="{{ route('guests.show', $guest) }}">{{ $guest->name }}</a></td>
                        <td>{{ $guest->email }}</td>
                        <td>{{ $guest->phone }}</td>
                        <td class="wrap">{{ $guest->address }}</td>
                        <td class="number">{{ $guest->bookings_count }}</td>
                        <td><a class="icon-button" href="{{ route('guests.show', $guest) }}" title="View" aria-label="View {{ $guest->name }}">@include('partials.icon', ['name' => 'view'])</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No guests yet. Add a guest before creating a booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $guests->links('partials.pagination') }}
@endsection
