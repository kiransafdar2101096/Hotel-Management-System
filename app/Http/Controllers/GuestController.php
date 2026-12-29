<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuestRequest;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(): View
    {
        $guests = Guest::withCount('bookings')->orderBy('name')->paginate(10);

        return view('guests.index', compact('guests'));
    }

    public function create(): View
    {
        return view('guests.create');
    }

    public function store(GuestRequest $request): RedirectResponse
    {
        $guest = Guest::create($request->validated());

        return redirect()->route('guests.show', $guest)->with('success', "{$guest->name} was added.");
    }

    public function show(Guest $guest): View
    {
        $bookings = $guest->bookings()->with(['guest', 'room'])->latest('check_in')->paginate(10);

        return view('guests.show', compact('guest', 'bookings'));
    }
}
