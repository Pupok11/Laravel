<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    public function index()
    {
        return view('masters', ['masters' => User::with('services')->where('role', 'master')->get(), 'services' => Service::all()]);
    }

    public function create()
    {
        return view('add-master', ['services' => Service::all()]);
    }

    public function store(RegisterRequest $request)
    {
        $ids = $this->specialties($request);
        $master = User::create($request->validated() + ['role' => 'master']);
        $master->services()->sync($ids);

        return redirect('/admin/masters');
    }

    public function toggle(User $master)
    {
        abort_unless($master->role === 'master', 403);
        $master->update(['is_active' => ! $master->is_active]);

        return back();
    }

    public function sync(Request $request, User $master)
    {
        abort_unless($master->role === 'master', 403);
        $master->services()->sync($this->specialties($request));

        return back()->with('success', 'Специализации сохранены');
    }

    private function specialties(Request $request)
    {
        $data = $request->validate(['services' => 'array', 'services.*' => 'integer|distinct|exists:services,id']);

        return $data['services'] ?? [];
    }
}
