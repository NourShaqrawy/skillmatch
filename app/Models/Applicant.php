<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'city',
        'country',
        'linkedin_url',
        'portfolio_url',
    ];

    /**
     * علاقة المتقدم مع الـ CVs
     */
    public function cvs()
    {
        return $this->hasMany(Cv::class);
    }

    /**
     * علاقة المتقدم مع طلبات التقديم
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * علاقة المتقدم مع مهاراته
     */
    public function skills()
    {
        return $this->hasMany(ApplicantSkill::class);
    }
}
