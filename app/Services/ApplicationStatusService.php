<?php

namespace App\Services;

use App\Enums\ApplicationStatus as Status;
use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ApplicationStatusService
{
    public function change(Application $job, Status $target, ?int $masterId = null, ?string $comment = null): void
    {
        Gate::authorize('updateStatus', $job);
        $manual = auth()->user()->role === 'admin' && $job->status === Status::Assigned && $target === Status::Completed && filled($comment);
        if (! $manual && ! $job->status->canTransitionTo($target)) {
            throw ValidationException::withMessages(['status' => 'Недопустимый переход статуса.']);
        }
        $changes = ['status' => $target->value];
        if ($target === Status::Assigned) {
            $master = User::where('role', 'master')->where('is_active', true)->find($masterId);
            if (! $master) {
                throw ValidationException::withMessages(['master_id' => 'Выберите действующего мастера.']);
            }
            $changes['master_id'] = $master->id;
        }
        if ($target === Status::New) {
            $changes['master_id'] = null;
        }
        if ($comment !== null) {
            $changes['comment'] = $comment;
        }
        // Другая вкладка могла уже изменить эту заявку.
        $updated = Application::whereKey($job->id)->where('status', $job->status->value)->where('master_id', $job->master_id)->update($changes);
        abort_unless($updated, 409);
    }
}
