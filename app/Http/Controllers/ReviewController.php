<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function store(Request $request, Application $application)
    {
        Gate::authorize('review', $application);
        $data = $request->validate(['rating' => 'required|integer|between:1,5', 'text' => 'required|string|min:10|max:2000']);
        $application->review()->create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Отзыв сохранён');
    }
}
