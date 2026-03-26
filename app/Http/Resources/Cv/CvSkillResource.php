<?php

namespace App\Http\Resources\Cv;

use Illuminate\Http\Resources\Json\JsonResource;

class CvSkillResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'level' => $this->level,
        ];
    }
}
