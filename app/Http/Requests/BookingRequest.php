<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'guest_id' => ['required', 'integer', 'exists:guests,id'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            ...self::dateRules($this->route('booking')),
        ];
    }

    /**
     * Date rules, also used by the "find available rooms" step.
     */
    public static function dateRules(?Booking $booking = null): array
    {
        $earliest = today();

        // A stay that has already started keeps its past check-in date.
        if ($booking?->exists && $booking->check_in->isBefore($earliest)) {
            $earliest = $booking->check_in;
        }

        return [
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$earliest->toDateString()],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
        ];
    }

    public function attributes(): array
    {
        return [
            'guest_id' => 'guest',
            'room_id' => 'room',
        ];
    }
}
