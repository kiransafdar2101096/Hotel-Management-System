{{-- Used on the dashboard and on the booking, room and guest pages --}}
<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Booking</th>
                <th>Guest</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th class="number">Total</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td><a href="{{ route('bookings.show', $booking) }}">#{{ $booking->id }}</a></td>
                    <td>{{ $booking->guest->name }}</td>
                    <td>{{ $booking->room->room_number }}</td>
                    <td>{{ $booking->check_in->format('d M Y') }}</td>
                    <td>{{ $booking->check_out->format('d M Y') }}</td>
                    <td class="number">{{ config('hotel.currency') }}{{ number_format($booking->total_price, 2) }}</td>
                    <td><span class="badge badge-{{ $booking->displayStatus() }}">{{ ucfirst($booking->displayStatus()) }}</span></td>
                    <td>
                        <div class="actions row-actions">
                            <a class="icon-button" href="{{ route('bookings.show', $booking) }}" title="View" aria-label="View booking {{ $booking->id }}">@include('partials.icon', ['name' => 'view'])</a>
                            @if ($booking->canBeChanged())
                                <a class="icon-button" href="{{ route('bookings.edit', $booking) }}" title="Edit" aria-label="Edit booking {{ $booking->id }}">@include('partials.icon', ['name' => 'edit'])</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">No bookings yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
