<?php

namespace App\Http\Resources\Applicant;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ApplicantCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => ApplicantResource::collection($this->collection),
        ];
    }
}
