<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with(['guest', 'room'])->latest('check_in')->latest('id')->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Request $request): View
    {
        return view('bookings.create', $this->formData($request, new Booking));
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $booking = $this->save(new Booking, $request->validated());

        return redirect()->route('bookings.show', $booking)->with('success', 'The booking was created.');
    }

    public function show(Booking $booking): View
    {
        return view('bookings.show', compact('booking'));
    }

    public function edit(Request $request, Booking $booking): View|RedirectResponse
    {
        if (! $booking->canBeChanged()) {
            return $this->cannotBeChanged($booking);
        }

        return view('bookings.edit', $this->formData($request, $booking));
    }

    public function update(BookingRequest $request, Booking $booking): RedirectResponse
    {
        if (! $booking->canBeChanged()) {
            return $this->cannotBeChanged($booking);
        }

        $this->save($booking, $request->validated());

        return redirect()->route('bookings.show', $booking)->with('success', 'The booking was updated.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        if (! $booking->canBeChanged()) {
            return $this->cannotBeChanged($booking);
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.show', $booking)->with('success', 'The booking was cancelled.');
    }

    /**
     * Data for the create and edit pages. Rooms are only listed once
     * valid dates are chosen, so the admin only sees rooms that are free.
     */
    private function formData(Request $request, Booking $booking): array
    {
        $checkIn = $request->query('check_in', $booking->check_in?->toDateString());
        $checkOut = $request->query('check_out', $booking->check_out?->toDateString());

        $rooms = null;
        $dateErrors = [];

        if ($request->has('check_in') || $booking->exists) {
            $validator = Validator::make(
                ['check_in' => $checkIn, 'check_out' => $checkOut],
                BookingRequest::dateRules($booking),
            );

            if ($validator->fails()) {
                $dateErrors = $validator->errors()->all();
            } else {
                $rooms = Room::availableBetween($checkIn, $checkOut, $booking->id)->orderBy('room_number')->get();
            }
        }

        return [
            'booking' => $booking,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'dateErrors' => $dateErrors,
            'rooms' => $rooms,
            'guests' => Guest::orderBy('name')->get(),
        ];
    }

    /**
     * Check availability, calculate the price and save the booking.
     */
    private function save(Booking $booking, array $data): Booking
    {
        return DB::transaction(function () use ($booking, $data) {
            // Locking the room makes a second request for the same room wait
            // here, so two bookings can never be saved for the same dates.
            $room = Room::lockForUpdate()->findOrFail($data['room_id']);

            if (! $room->isAvailableBetween($data['check_in'], $data['check_out'], $booking->id)) {
                throw ValidationException::withMessages([
                    'room_id' => "Room {$room->room_number} is not available for these dates.",
                ]);
            }

            $booking->fill($data);

            // Changing only the guest must not change the agreed price.
            if ($booking->isDirty(['room_id', 'check_in', 'check_out'])) {
                $booking->total_price = $booking->nights() * $room->price_per_night;
            }

            $booking->save();

            return $booking;
        });
    }

    private function cannotBeChanged(Booking $booking): RedirectResponse
    {
        return redirect()->route('bookings.show', $booking)
            ->with('error', "This booking is {$booking->displayStatus()} and can no longer be changed.");
    }
}
