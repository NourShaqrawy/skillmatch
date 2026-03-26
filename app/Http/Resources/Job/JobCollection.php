<?php

namespace App\Http\Resources\Job;

use Illuminate\Http\Resources\Json\ResourceCollection;

class JobCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => JobResource::collection($this->collection),
        ];
    }
}
