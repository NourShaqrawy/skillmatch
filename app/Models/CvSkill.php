<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CvSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'cv_id',
        'skill',
        'level',
    ];

    /**
     * علاقة المهارة مع الـ CV
     */
    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }
}

