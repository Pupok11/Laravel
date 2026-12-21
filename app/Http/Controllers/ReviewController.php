<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        if ($booking->user_id != $request->user()->id) {
            abort(403);
        }

        if ($booking->status !== 'Завершено' || $booking->review) {
            return back()->withErrors(['review' => 'Отзыв можно оставить один раз после завершения мероприятия.']);
        }

        $data = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $booking->review()->create($data);

        return redirect()->route('profile')->with('success', 'Спасибо за отзыв!');
    }
}
