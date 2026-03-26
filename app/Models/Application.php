<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id',
        'job_post_id',
        'cv_id',
        'match_score',
        'match_details',
        'current_stage',
    ];

    /**
     * المتقدم
     */
    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    /**
     * الوظيفة
     */
    public function job()
    {
        return $this->belongsTo(AtsJob::class, 'job_post_id');
    }

    /**
     * السيرة الذاتية المستخدمة في التقديم
     */
    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }

    /**
     * سجل انتقالات حالة الطلب
     */
    public function statuses()
    {
        return $this->hasMany(ApplicationStatus::class);
    }

    /**
     * تقارير الـ Matching
     */
    public function matchingReports()
    {
        return $this->hasMany(MatchingReport::class);
    }
}

