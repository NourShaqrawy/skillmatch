<?php

namespace App\Http\Resources\Application;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Applicant\ApplicantResource;
use App\Http\Resources\Job\JobResource;

class ApplicationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'            => $this->id,
            'status'        => $this->status,
            'job_id'        => $this->job_id,
            'applicant_id'  => $this->applicant_id,
            'cv_id'         => $this->cv_id,

            'applicant' => new ApplicantResource(
                $this->whenLoaded('applicant')
            ),

            'job' => new JobResource(
                $this->whenLoaded('job')
            ),

            'status_history' => ApplicationStatusHistoryResource::collection(
                $this->whenLoaded('statusHistory')
            ),

            'interviews' => InterviewResource::collection(
                $this->whenLoaded('interviews')
            ),

            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
