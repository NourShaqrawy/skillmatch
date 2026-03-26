<?php

namespace App\Services\Cv;

use App\Models\Cv;

class CvSkillService
{
    public function syncSkills(Cv $cv, array $skills)
    {
        // skills = [ ['name' => 'Laravel', 'level' => 'expert'], ... ]
        $cv->skills()->delete();

        foreach ($skills as $skill) {
            $cv->skills()->create($skill);
        }

        return $cv->skills;
    }

    public function addSkill(Cv $cv, array $skill)
    {
        return $cv->skills()->create($skill);
    }

    public function deleteSkill($skill)
    {
        return $skill->delete();
    }
}
