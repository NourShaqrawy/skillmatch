<?php

namespace App\Services\Matching;

use App\Models\Applicant;
use App\Models\AtsJob;

class MatchingService
{
    protected EmbeddingService $embeddingService;

    public function __construct(EmbeddingService $embeddingService)
    {
        $this->embeddingService = $embeddingService;
    }

    public function generateMatchReport(Applicant $applicant, AtsJob $job)
    {
        $cvText = optional($applicant->cv)->text_content;

        $jobDescription = $job->description;

        $cvEmbedding = $this->embeddingService->generateEmbedding($cvText);
        $jobEmbedding = $this->embeddingService->generateEmbedding($jobDescription);

        $score = $this->embeddingService->cosineSimilarity($cvEmbedding, $jobEmbedding);

        $skillMatch = $this->calculateSkillMatch($applicant, $job);

        return [
            'match_score'   => round($score * 100, 2), 
            'skill_match'   => $skillMatch,           
            'applicant_id'  => $applicant->id,
            'job_id'        => $job->id,
        ];
    }

    private function calculateSkillMatch(Applicant $applicant, AtsJob $job)
    {
        $applicantSkills = $applicant->skills->pluck('name')->map(fn($s) => strtolower($s))->toArray();
        $jobSkills = $job->skills->pluck('name')->map(fn($s) => strtolower($s))->toArray();

        if (count($jobSkills) === 0) {
            return 0;
        }

        $matched = array_intersect($jobSkills, $applicantSkills);

        return round((count($matched) / count($jobSkills)) * 100, 2);
    }
}
