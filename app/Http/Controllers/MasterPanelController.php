<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus as Status;
use App\Models\Application;
use App\Services\ApplicationStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MasterPanelController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->assigned()->with(['branch', 'service', 'user', 'master', 'car', 'review']);
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('applications', ['applications' => $query->orderBy('starts_at')->get()]);
    }

    public function start(Application $application, ApplicationStatusService $service)
    {
        $service->change($application, Status::InProgress);

        return back();
    }

    public function complete(Application $application, ApplicationStatusService $service)
    {
        Gate::authorize('updateStatus', $application);
        if ($application->status === Status::Assigned) {
            return back()->withErrors(['status' => 'Сначала возьмите заявку в работу']);
        }
        $service->change($application, Status::Completed);

        return back();
    }
}
