<?php

namespace App\Services\Job;

use App\Models\AtsJob;

class JobViewService
{
    public function recordView(AtsJob $job, $userId = null, $ip = null)
    {
        return $job->views()->create([
            'user_id' => $userId,
            'ip_address' => $ip,
        ]);
    }

    public function countViews(AtsJob $job)
    {
        return $job->views()->count();
    }

    public function listViews(AtsJob $job)
    {
        return $job->views()->latest()->get();
    }
}
