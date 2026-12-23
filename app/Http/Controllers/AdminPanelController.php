<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus as Status;
use App\Models\Application;
use App\Models\Service;
use App\Models\User;
use App\Services\ApplicationStatusService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPanelController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with(['branch', 'service', 'user', 'master', 'car', 'review']);
        foreach (['status', 'service_id', 'master_id', 'user_id'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->input($field));
            }
        }
        if ($request->filled('from')) {
            $query->whereDate('starts_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('starts_at', '<=', $request->input('to'));
        }

        return view('applications', [
            'applications' => $query->latest('id')->get(),
            'masters' => User::where('role', 'master')->get(),
            'clients' => User::where('role', 'client')->get(),
            'services' => Service::all(),
        ]);
    }

    public function assign(Request $request, Application $application, ApplicationStatusService $service)
    {
        $data = $request->validate(['master_id' => 'required|integer']);
        $service->change($application, Status::Assigned, $data['master_id']);

        return back();
    }

    public function status(Request $request, Application $application, ApplicationStatusService $service)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['New', 'InProgress', 'Completed'])], 'comment' => 'nullable|string|max:1000']);
        $service->change($application, Status::from($data['status']), null, $data['comment'] ?? null);

        return back();
    }
}
