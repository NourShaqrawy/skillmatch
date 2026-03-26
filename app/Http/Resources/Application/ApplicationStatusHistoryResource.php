<?php

namespace App\Http\Resources\Application;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationStatusHistoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'old_status' => $this->old_status,
            'new_status' => $this->new_status,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
