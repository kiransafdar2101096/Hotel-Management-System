<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::with('currentBookings')->orderBy('room_number')->paginate(10);

        return view('rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        return view('rooms.create', ['room' => new Room]);
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        $room = Room::create($request->validated());

        return redirect()->route('rooms.index')->with('success', "Room {$room->room_number} was added.");
    }

    public function show(Room $room): View
    {
        $bookings = $room->bookings()->with(['guest', 'room'])->latest('check_in')->paginate(10);

        return view('rooms.show', compact('room', 'bookings'));
    }

    public function edit(Room $room): View
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());

        return redirect()->route('rooms.show', $room)->with('success', "Room {$room->room_number} was updated.");
    }

    public function destroy(Room $room): RedirectResponse
    {
        // Keep the booking history: rooms that were booked cannot be removed.
        if ($room->bookings()->exists()) {
            return back()->with('error', "Room {$room->room_number} has bookings and cannot be deleted. Set it to maintenance instead.");
        }

        $room->delete();

        return redirect()->route('rooms.index')->with('success', "Room {$room->room_number} was deleted.");
    }
}
