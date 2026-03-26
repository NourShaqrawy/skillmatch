<?php

namespace App\Http\Resources\Applicant;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplicantNoteResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'note'       => $this->note,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
