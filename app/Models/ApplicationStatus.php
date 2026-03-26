<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplicationStatus extends Model
{
    use HasFactory;

    protected $table = 'application_status';

    protected $fillable = [
        'application_id',
        'stage_id',
        'changed_by',
        'note',
    ];

    /**
     * الطلب المرتبط
     */
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * المرحلة التي انتقل إليها المتقدم
     */
    public function stage()
    {
        return $this->belongsTo(PipelineStage::class, 'stage_id');
    }

    /**
     * المستخدم الذي قام بالتغيير
     */
    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

