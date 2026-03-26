<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class ApplyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'job_id'       => 'required|exists:ats_jobs,id',
            'applicant_id' => 'required|exists:applicants,id',
            'cv_id'        => 'nullable|exists:cvs,id',
        ];
    }
}
