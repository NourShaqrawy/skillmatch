<?php

namespace App\Http\Resources\Applicant;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplicantResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,

            'skills' => ApplicantSkillResource::collection(
                $this->whenLoaded('skills')
            ),

            'notes' => ApplicantNoteResource::collection(
                $this->whenLoaded('notes')
            ),

            'cv' => $this->whenLoaded('cv', function () {
                return [
                    'id'        => $this->cv->id,
                    'file_path' => $this->cv->file_path,
                ];
            }),

            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
