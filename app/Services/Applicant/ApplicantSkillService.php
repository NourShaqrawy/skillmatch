<?php

namespace App\Services\Applicant;

use App\Models\Applicant;

class ApplicantSkillService
{
    public function syncSkills(Applicant $applicant, array $skills)
    {
        // skills = [ ['name' => 'Laravel', 'level' => 'expert'], ... ]
        $applicant->skills()->delete();

        foreach ($skills as $skill) {
            $applicant->skills()->create($skill);
        }

        return $applicant->skills;
    }

    public function addSkill(Applicant $applicant, array $skill)
    {
        return $applicant->skills()->create($skill);
    }

    public function deleteSkill($skill)
    {
        return $skill->delete();
    }
}
