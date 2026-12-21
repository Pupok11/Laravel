<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()
            ->with(['room', 'review'])->latest('id')->get();

        return view('profile', ['bookings' => $bookings]);
    }
}
