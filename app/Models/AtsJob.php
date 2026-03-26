<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AtsJob extends Model
{
    use HasFactory;

    protected $table = 'ats_jobs';

    protected $fillable = [
        'title',
        'description',
        'requirements',
        'salary',
        'location',
        'created_by',
    ];

    /**
     * الوظيفة مرتبطة بالمستخدم الذي أنشأها
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * المهارات المطلوبة للوظيفة
     */
    public function skills()
    {
        return $this->hasMany(JobPostSkill::class, 'job_post_id');
    }

    /**
     * طلبات التقديم على الوظيفة
     */
    public function applications()
    {
        return $this->hasMany(Application::class, 'job_post_id');
    }
}

