<?php

namespace App\Http\Resources\Application;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplicationCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => ApplicationResource::collection($this->collection),
        ];
    }
}
