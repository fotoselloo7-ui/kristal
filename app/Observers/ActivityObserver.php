<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityObserver
{
    public function created(Model $record): void { $this->record('created', $record); }
    public function updated(Model $record): void { $this->record('updated', $record); }
    public function deleted(Model $record): void { $this->record('deleted', $record); }

    private function record(string $event, Model $subject): void
    {
        if ($id = Auth::id()) {
            ActivityLog::create([
                'actor_id' => $id, 'event' => $event,
                'subject_type' => class_basename($subject), 'subject_id' => $subject->getKey(),
            ]);
        }
    }
}
