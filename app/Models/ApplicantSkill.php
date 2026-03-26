<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplicantSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id',
        'skill',
        'level',
    ];

    /**
     * المهارة مرتبطة بمتقدم واحد
     */
    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
}

