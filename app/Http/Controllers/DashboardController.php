<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $usableRooms = Room::where('status', 'available');

        return view('dashboard', [
            'totalRooms' => Room::count(),
            'maintenanceRooms' => Room::where('status', 'maintenance')->count(),
            'availableRooms' => (clone $usableRooms)->whereDoesntHave('currentBookings')->count(),
            'occupiedRooms' => (clone $usableRooms)->whereHas('currentBookings')->count(),
            'totalBookings' => Booking::count(),
            'cancelledBookings' => Booking::where('status', 'cancelled')->count(),
            'recentBookings' => Booking::with(['guest', 'room'])->latest()->latest('id')->take(5)->get(),
        ]);
    }
}
