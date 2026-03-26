<?php

namespace App\Services\Job;

use App\Models\AtsJob;

class JobSkillService
{
    public function syncSkills(AtsJob $job, array $skills)
    {
        // skills = [ ['name' => 'Laravel', 'level' => 'expert'], ... ]
        $job->skills()->delete();

        foreach ($skills as $skill) {
            $job->skills()->create($skill);
        }

        return $job->skills;
    }

    public function addSkill(AtsJob $job, array $skill)
    {
        return $job->skills()->create($skill);
    }

    public function deleteSkill($skill)
    {
        return $skill->delete();
    }
}
