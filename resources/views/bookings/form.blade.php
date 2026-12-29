{{-- Step 2: guest and room. The dates come from step 1. --}}
@csrf
<input type="hidden" name="check_in" value="{{ $checkIn }}">
<input type="hidden" name="check_out" value="{{ $checkOut }}">

<h2>2. Guest and room</h2>
<p class="hint">
    {{ \Illuminate\Support\Carbon::parse($checkIn)->format('d M Y') }} to
    {{ \Illuminate\Support\Carbon::parse($checkOut)->format('d M Y') }}.
    The total price is calculated when you save.
</p>

<div class="field">
    <label for="guest_id">Guest</label>
    <select id="guest_id" name="guest_id" required>
        <option value="">Select a guest</option>
        @foreach ($guests as $guest)
            <option value="{{ $guest->id }}" @selected(old('guest_id', $booking->guest_id) == $guest->id)>{{ $guest->name }} ({{ $guest->email }})</option>
        @endforeach
    </select>
    @if ($guests->isEmpty())
        <p class="hint">There are no guests yet. <a href="{{ route('guests.create') }}">Add a guest</a> first.</p>
    @endif
    @include('partials.error', ['field' => 'guest_id'])
</div>

<div class="field">
    <label for="room_id">Available room</label>
    <select id="room_id" name="room_id" required>
        <option value="">Select a room</option>
        @foreach ($rooms as $room)
            <option value="{{ $room->id }}" @selected(old('room_id', $booking->room_id) == $room->id)>{{ $room->room_number }} - {{ $room->type }} - {{ config('hotel.currency') }}{{ number_format($room->price_per_night, 2) }} per night</option>
        @endforeach
    </select>
    @if ($rooms->isEmpty())
        <p class="hint">No rooms are free for these dates. Try other dates.</p>
    @endif
    @include('partials.error', ['field' => 'room_id'])
</div>
