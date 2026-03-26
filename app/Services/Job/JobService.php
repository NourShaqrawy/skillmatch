<?php

namespace App\Services\Job;

use App\Models\AtsJob;

class JobService
{
    public function list($filters = [])
    {
        return AtsJob::query()
            ->when(isset($filters['search']), function ($q) use ($filters) {
                $q->where('title', 'like', "%{$filters['search']}%");
            })
            ->when(isset($filters['company_id']), function ($q) use ($filters) {
                $q->where('company_id', $filters['company_id']);
            })
            ->paginate(20);
    }

    public function create(array $data)
    {
        return AtsJob::create($data);
    }

    public function update(AtsJob $job, array $data)
    {
        $job->update($data);
        return $job;
    }

    public function delete(AtsJob $job)
    {
        return $job->delete();
    }

    public function find($id)
    {
        return AtsJob::findOrFail($id);
    }
}
