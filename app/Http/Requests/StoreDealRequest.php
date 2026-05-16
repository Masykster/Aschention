<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Deal::class);
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:200',
            'amount'      => 'nullable|numeric|min:0',
            'currency'    => 'nullable|string|size:3',
            'close_date'  => 'nullable|date',
            'pipeline_id' => 'required|exists:pipelines,id',
            'stage_id'    => 'required|exists:pipeline_stages,id',
            'contact_id'  => 'nullable|exists:contacts,id',
            'company_id'  => 'nullable|exists:companies,id',
            'owner_id'    => 'nullable|exists:users,id',
            'probability' => 'nullable|integer|min:0|max:100',
        ];
    }
}
