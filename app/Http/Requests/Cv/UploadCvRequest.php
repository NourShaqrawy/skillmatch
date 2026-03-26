<?php

namespace App\Http\Requests\Cv;

use Illuminate\Foundation\Http\FormRequest;

class UploadCvRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'applicant_id' => 'required|exists:applicants,id',
            'file'         => 'required|file|mimes:pdf,txt,doc,docx|max:5000',
        ];
    }
}
