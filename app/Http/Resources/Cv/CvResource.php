<?php

namespace App\Http\Resources\Cv;

use Illuminate\Http\Resources\Json\JsonResource;

class CvResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'file_path'  => $this->file_path,
            'text_content' => $this->text_content,

            'skills' => CvSkillResource::collection(
                $this->whenLoaded('skills')
            ),

            'experience_rewrites' => CvExperienceRewriteResource::collection(
                $this->whenLoaded('experienceRewrites')
            ),

            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
