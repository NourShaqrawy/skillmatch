<?php

namespace App\Http\Resources\Application;

use Illuminate\Http\Resources\Json\JsonResource;

class InterviewResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'        => $this->id,
            'date'      => $this->date,
            'type'      => $this->type,
            'notes'     => $this->notes,
            'created_at'=> $this->created_at->toDateTimeString(),
        ];
    }
}
