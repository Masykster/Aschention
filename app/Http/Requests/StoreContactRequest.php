<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Contact::class);
    }

    public function rules(): array
    {
        return [
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'required|string|max:100',
            'email'           => 'required|email|unique:contacts,email',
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
