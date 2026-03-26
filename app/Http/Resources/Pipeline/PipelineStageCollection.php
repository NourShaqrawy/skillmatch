<?php

namespace App\Http\Resources\Pipeline;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PipelineStageCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => PipelineStageResource::collection($this->collection),
        ];
    }
}
