@extends('layouts.app')

@section('title', 'Rooms')

@section('actions')
    <a class="button" href="{{ route('rooms.create') }}">Add room</a>
@endsection

@section('content')
    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Type</th>
                    <th class="number">Price per night</th>
                    <th>Status today</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rooms as $room)
                    <tr>
                        <td><a href="{{ route('rooms.show', $room) }}">{{ $room->room_number }}</a></td>
                        <td>{{ $room->type }}</td>
                        <td class="number">{{ config('hotel.currency') }}{{ number_format($room->price_per_night, 2) }}</td>
                        <td><span class="badge badge-{{ $room->displayStatus() }}">{{ ucfirst($room->displayStatus()) }}</span></td>
                        <td>
                            <div class="actions row-actions">
                                <a class="icon-button" href="{{ route('rooms.show', $room) }}" title="View" aria-label="View room {{ $room->room_number }}">@include('partials.icon', ['name' => 'view'])</a>
                                <a class="icon-button" href="{{ route('rooms.edit', $room) }}" title="Edit" aria-label="Edit room {{ $room->room_number }}">@include('partials.icon', ['name' => 'edit'])</a>
                                @include('partials.confirm', [
                                    'label' => 'Delete',
                                    'icon' => 'delete',
                                    'confirm' => "Delete room {$room->room_number}",
                                    'action' => route('rooms.destroy', $room),
                                    'method' => 'DELETE',
                                ])
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No rooms yet. Add your first room to start taking bookings.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $rooms->links('partials.pagination') }}
@endsection
