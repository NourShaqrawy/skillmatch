<?php

namespace App\Services\Application;

use App\Models\Application;

class InterviewService
{
    public function schedule(Application $application, array $data)
    {
        return $application->interviews()->create([
            'date' => $data['date'],
            'type' => $data['type'],
            'notes' => $data['notes'] ?? null,
        ]);
    }

    public function update($interview, array $data)
    {
        $interview->update($data);
        return $interview;
    }

    public function delete($interview)
    {
        return $interview->delete();
    }

    public function list(Application $application)
    {
        return $application->interviews()->latest()->get();
    }
}
