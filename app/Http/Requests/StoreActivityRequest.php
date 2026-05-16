<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Activity::class);
    }

    public function rules(): array
    {
        return [
            'type'        => 'required|in:call,email,task,note,meeting',
            'subject'     => 'required|string|max:255',
            'body'        => 'nullable|string',
            'due_date'    => 'nullable|date|required_if:type,task,call,meeting',
            'contact_id'  => 'nullable|exists:contacts,id',
            'company_id'  => 'nullable|exists:companies,id',
            'deal_id'     => 'nullable|exists:deals,id',
            'owner_id'    => 'nullable|exists:users,id',
        ];
    }
}
