<?php

namespace App\Services\Cv;

use App\Models\Cv;

class CvExperienceRewriteService
{
    public function rewrite(Cv $cv, array $data)
    {
        // data = ['original_text' => '...', 'rewritten_text' => '...']

        return $cv->experienceRewrites()->create([
            'original_text' => $data['original_text'],
            'rewritten_text' => $data['rewritten_text'],
        ]);
    }

    public function list(Cv $cv)
    {
        return $cv->experienceRewrites()->latest()->get();
    }

    public function delete($rewrite)
    {
        return $rewrite->delete();
    }
}
