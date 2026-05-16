<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('contact'));
    }

    public function rules(): array
    {
        return [
            'first_name'      => 'sometimes|required|string|max:100',
            'last_name'       => 'sometimes|required|string|max:100',
            'email'           => ['sometimes', 'required', 'email', Rule::unique('contacts', 'email')->ignore($this->route('contact'))],
            'phone'           => 'nullable|string|max:30',
            'mobile'          => 'nullable|string|max:30',
            'job_title'       => 'nullable|string|max:150',
            'company_id'      => 'nullable|exists:companies,id',
            'owner_id'        => 'nullable|exists:users,id',
            'lifecycle_stage' => 'nullable|in:subscriber,lead,mql,sql,opportunity,customer,evangelist',
            'lead_status'     => 'nullable|string|max:50',
            'source'          => 'nullable|string|max:50',
            'country'         => 'nullable|string|max:100',
            'city'            => 'nullable|string|max:100',
            'address'         => 'nullable|string|max:255',
            'website'         => 'nullable|url|max:255',
        ];
    }
}
