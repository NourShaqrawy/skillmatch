<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MatchingReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'score',
        'report_text',
        'report_json',
        'type',
    ];

    /**
     * التقرير مرتبط بطلب تقديم واحد
     */
    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}

