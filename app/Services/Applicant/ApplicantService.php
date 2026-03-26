<?php

namespace App\Services\Applicant;

use App\Models\Applicant;

class ApplicantService
{
    public function list($filters = [])
    {
        return Applicant::query()
            ->when(isset($filters['search']), function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%");
            })
            ->paginate(20);
    }

    public function create(array $data)
    {
        return Applicant::create($data);
    }

    public function update(Applicant $applicant, array $data)
    {
        $applicant->update($data);
        return $applicant;
    }

    public function delete(Applicant $applicant)
    {
        return $applicant->delete();
    }

    public function find($id)
    {
        return Applicant::findOrFail($id);
    }
}
