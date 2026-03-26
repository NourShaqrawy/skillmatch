<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleInterviewRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'date'  => 'required|date',
            'type'  => 'required|string|max:255',
            'notes' => 'nullable|string',
        ];
    }
}
