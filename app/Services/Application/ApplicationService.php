<?php

namespace App\Services\Application;

use App\Models\Application;

class ApplicationService
{
    public function list($filters = [])
    {
        return Application::query()
            ->when(isset($filters['job_id']), function ($q) use ($filters) {
                $q->where('job_id', $filters['job_id']);
            })
            ->when(isset($filters['applicant_id']), function ($q) use ($filters) {
                $q->where('applicant_id', $filters['applicant_id']);
            })
            ->paginate(20);
    }

    public function apply(array $data)
    {
        // منع التقديم المكرر
        $exists = Application::where('job_id', $data['job_id'])
            ->where('applicant_id', $data['applicant_id'])
            ->exists();

        if ($exists) {
            throw new \Exception("Applicant already applied to this job");
        }

        return Application::create([
            'job_id' => $data['job_id'],
            'applicant_id' => $data['applicant_id'],
            'cv_id' => $data['cv_id'] ?? null,
            'status' => 'applied',
        ]);
    }

    public function update(Application $application, array $data)
    {
        $application->update($data);
        return $application;
    }

    public function delete(Application $application)
    {
        return $application->delete();
    }

    public function find($id)
    {
        return Application::findOrFail($id);
    }
}
