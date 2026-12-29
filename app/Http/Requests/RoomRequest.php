<?php

namespace App\Http\Requests;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // When editing, the room may keep its own number.
            'room_number' => ['required', 'string', 'max:20', Rule::unique('rooms')->ignore($this->route('room'))],
            'type' => ['required', Rule::in(Room::TYPES)],
            'price_per_night' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999.99'],
            'status' => ['required', Rule::in(Room::STATUSES)],
        ];
    }
}
