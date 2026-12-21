<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private $statuses = ['Новая', 'Мероприятие назначено', 'Завершено'];

    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room', 'review']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->integer('room_id'));
        }

        if ($request->filled('search')) {
            $search = '%'.$request->string('search').'%';
            $query->whereHas('user', function ($users) use ($search) {
                $users->where('login', 'like', $search)->orWhere('full_name', 'like', $search);
            });
        }

        return view('admin', [
            'bookings' => $query->latest('id')->get(),
            'rooms' => Room::all(),
            'statuses' => $this->statuses,
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in($this->statuses)],
        ]);

        $booking->status = $data['status'];
        $booking->save();

        return back()->with('success', 'Статус заявки №'.$booking->id.' изменён.');
    }
}
