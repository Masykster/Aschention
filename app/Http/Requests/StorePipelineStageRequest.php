<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePipelineStageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:50',
            'probability' => 'integer|min:0|max:100',
            'is_won' => 'boolean',
            'is_lost' => 'boolean',
        ];
    }
}
