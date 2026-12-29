{{-- Step 1: choose dates. Reloads the page with the rooms that are free. --}}
<form class="card form" method="GET" action="{{ $action }}">
    <h2>1. Dates</h2>
    <div class="field-row">
        <div class="field">
            <label for="check_in">Check-in</label>
            <input id="check_in" name="check_in" type="date" value="{{ $checkIn }}" required>
        </div>
        <div class="field">
            <label for="check_out">Check-out</label>
            <input id="check_out" name="check_out" type="date" value="{{ $checkOut }}" required>
        </div>
    </div>
    @foreach ($dateErrors as $message)
        <p class="field-error">{{ $message }}</p>
    @endforeach
    @include('partials.error', ['field' => 'check_in'])
    @include('partials.error', ['field' => 'check_out'])
    <button type="submit" class="button button-light">Find available rooms</button>
</form>
