<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class MoveStageRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'new_stage' => 'required|string|max:255',
        ];
    }
}
