<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PipelineStage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'order',
    ];

    /**
     * علاقة المرحلة مع حالات التقديم
     */
    public function applicationStatuses()
    {
        return $this->hasMany(ApplicationStatus::class, 'stage_id');
    }
}

