<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cv extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'applicant_id',
        'file_path',
        'disk',
        'mime_type',
        'size',
        'original_name',
        'extracted_text',
        'cleaned_text',
        'analysis_json',
        'score',
    ];

    /**
     * CV مرفوع من مستخدم (HR أو Admin)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * CV مرفوع من Applicant
     */
    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    /**
     * المهارات المستخرجة من الـ CV
     */
    public function skills()
    {
        return $this->hasMany(CvSkill::class);
    }

    /**
     * إعادة صياغة الخبرات
     */
    public function rewrittenExperiences()
    {
        return $this->hasMany(CvExperienceRewrite::class);
    }
}

