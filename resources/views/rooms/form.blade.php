{{-- Fields shared by the add and edit pages --}}
@csrf
<div class="field">
    <label for="room_number">Room number</label>
    <input id="room_number" name="room_number" type="text" maxlength="20" value="{{ old('room_number', $room->room_number) }}" required>
    @include('partials.error', ['field' => 'room_number'])
</div>

<div class="field">
    <label for="type">Type</label>
    <select id="type" name="type" required>
        <option value="">Select a type</option>
        @foreach (\App\Models\Room::TYPES as $type)
            <option value="{{ $type }}" @selected(old('type', $room->type) === $type)>{{ $type }}</option>
        @endforeach
    </select>
    @include('partials.error', ['field' => 'type'])
</div>

<div class="field">
    <label for="price_per_night">Price per night ({{ config('hotel.currency') }})</label>
    <input id="price_per_night" name="price_per_night" type="number" min="0.01" max="99999.99" step="0.01" value="{{ old('price_per_night', $room->price_per_night) }}" required>
    @include('partials.error', ['field' => 'price_per_night'])
</div>

<div class="field">
    <label for="status">Status</label>
    <select id="status" name="status" required>
        @foreach (\App\Models\Room::STATUSES as $status)
            <option value="{{ $status }}" @selected(old('status', $room->status) === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    <p class="hint">Rooms show as occupied automatically while a guest is staying. Rooms in maintenance cannot be booked.</p>
    @include('partials.error', ['field' => 'status'])
</div>
