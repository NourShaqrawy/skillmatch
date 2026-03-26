<?php

namespace App\Http\Resources\Job;

use Illuminate\Http\Resources\Json\JsonResource;

class JobResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'company_id'  => $this->company_id,

            'skills' => JobSkillResource::collection(
                $this->whenLoaded('skills')
            ),

            'views' => $this->whenLoaded('views', function () {
                return [
                    'count' => $this->views->count(),
                ];
            }),

            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
