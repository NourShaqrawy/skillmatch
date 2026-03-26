<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobPostSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_post_id',
        'skill',
        'importance',
    ];

    /**
     * المهارة مرتبطة بوظيفة واحدة
     */
    public function job()
    {
        return $this->belongsTo(AtsJob::class, 'job_post_id');
    }
}

