<?php

namespace App\Http\Resources\Matching;

use Illuminate\Http\Resources\Json\JsonResource;

class MatchReportResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'applicant_id' => $this->applicant_id ?? $this->resource['applicant_id'],
            'job_id'       => $this->job_id ?? $this->resource['job_id'],

            'match_score'  => $this->match_score ?? $this->resource['match_score'],
            'skill_match'  => $this->skill_match ?? $this->resource['skill_match'],

            'details' => [
                'embedding_similarity' => $this->resource['match_score'] ?? null,
                'skills_percentage'    => $this->resource['skill_match'] ?? null,
            ],

            'generated_at' => now()->toDateTimeString(),
        ];
    }
}
