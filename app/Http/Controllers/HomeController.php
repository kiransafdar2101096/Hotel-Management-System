<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Public landing page with the lowest price of each room type.
     */
    public function index(): View
    {
        $prices = Room::selectRaw('type, MIN(price_per_night) as price')
            ->groupBy('type')
            ->pluck('price', 'type');

        return view('home', compact('prices'));
    }
}
