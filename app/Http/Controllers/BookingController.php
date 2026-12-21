<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        $rooms = Room::all();

        return view('booking', ['rooms' => $rooms]);

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|integer|exists:rooms,id',
            'conference_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'payment_method' => 'required|in:cash,sbp',
        ]);

        $request->user()->bookings()->create($validated);

        return redirect()->route('profile')->with('success', 'Заявка успешно отправлена!');
    }
}
