<?php

namespace App\Http\Resources\Pipeline;

use Illuminate\Http\Resources\Json\JsonResource;

class PipelineStageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'order'      => $this->order,
            'company_id' => $this->company_id,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
