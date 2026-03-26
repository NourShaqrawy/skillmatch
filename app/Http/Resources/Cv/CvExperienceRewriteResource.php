<?php

namespace App\Http\Resources\Cv;

use Illuminate\Http\Resources\Json\JsonResource;

class CvExperienceRewriteResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'original_text'  => $this->original_text,
            'rewritten_text' => $this->rewritten_text,
            'created_at'     => $this->created_at->toDateTimeString(),
        ];
    }
}
