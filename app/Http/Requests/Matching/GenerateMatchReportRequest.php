<?php

namespace App\Http\Requests\Matching;

use Illuminate\Foundation\Http\FormRequest;

class GenerateMatchReportRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'applicant_id' => 'required|exists:applicants,id',
            'job_id'       => 'required|exists:ats_jobs,id',
        ];
    }
}
