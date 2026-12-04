<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

class ActivityLogObserver
{
    public function created($model): void
    {
        $this->log('create', $model);
    }

    public function updated($model): void
    {
        $this->log('update', $model);
    }

    public function deleted($model): void
    {
        $this->log('delete', $model);
    }

    protected function log(string $action, $model): void
    {
        $user = auth()->user();
        if (!$user) {
            return;
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'table_name' => $model->getTable(),
            'record_id' => $model->id,
            'old_values' => null,
            'new_values' => $model->toArray(),
            'ip_address' => Request::ip(),
        ]);
    }
}