<?php

namespace App\Http\Requests\Applicant;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicantSkillRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'skills' => 'required|array',
            'skills.*.name'  => 'required|string|max:255',
            'skills.*.level' => 'nullable|string|max:50',
        ];
    }
}
