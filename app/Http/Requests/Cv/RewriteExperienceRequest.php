<?php

namespace App\Http\Requests\Cv;

use Illuminate\Foundation\Http\FormRequest;

class RewriteExperienceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'cv_id'          => 'required|exists:cvs,id',
            'original_text'  => 'required|string',
        ];
    }
}
