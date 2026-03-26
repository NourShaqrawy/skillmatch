<?php

namespace App\Services\Application;

use App\Models\Application;

class ApplicationStatusService
{
    public function moveStage(Application $application, string $newStage)
    {
        $oldStage = $application->status;

        // تحديث الحالة
        $application->update([
            'status' => $newStage
        ]);

        // حفظ السجل
        $application->statusHistory()->create([
            'old_status' => $oldStage,
            'new_status' => $newStage,
        ]);

        return $application;
    }

    public function history(Application $application)
    {
        return $application->statusHistory()->latest()->get();
    }
}
