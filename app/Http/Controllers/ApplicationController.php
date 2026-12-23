<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applications = $request->user()->applications()->with(['branch', 'service', 'master', 'car', 'review'])->latest('id')->get();

        return view('applications', compact('applications'));
    }

    public function create()
    {
        return view('create', ['branches' => Branch::all(), 'services' => Service::all()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'required|integer|exists:branches,id',
            'service_id' => 'required|integer|exists:services,id',
            'mark' => 'required|string|max:50', 'model' => 'required|string|max:50',
            'starts_at' => 'required|date|after:now', 'payment_method' => 'required|in:cash,sbp',
        ]);
        DB::transaction(function () use ($request, $data) {
            $client = $request->user();
            $car = $client->cars()->firstOrCreate(['mark' => $data['mark'], 'model' => $data['model']]);
            $client->applications()->create([
                'car_id' => $car->id, 'branch_id' => $data['branch_id'], 'service_id' => $data['service_id'],
                'starts_at' => $data['starts_at'], 'payment_method' => $data['payment_method'],
            ]);
        });

        return redirect('/applications')->with('success', 'Заявка создана');
    }
}
