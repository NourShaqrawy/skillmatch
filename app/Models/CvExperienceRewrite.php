<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CvExperienceRewrite extends Model
{
    use HasFactory;

    protected $table = 'cv_experience_rewrite';

    protected $fillable = [
        'cv_id',
        'original_text',
        'rewritten_text',
    ];

    /**
     * علاقة الخبرة المعاد صياغتها مع الـ CV
     */
    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }
}

