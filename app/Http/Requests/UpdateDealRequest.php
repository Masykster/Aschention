<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('deal'));
    }

    public function rules(): array
    {
        return [
            'name'        => 'sometimes|required|string|max:200',
            'amount'      => 'nullable|numeric|min:0',
            'currency'    => 'nullable|string|size:3',
            'close_date'  => 'nullable|date',
            'pipeline_id' => 'sometimes|required|exists:pipelines,id',
            'stage_id'    => 'sometimes|required|exists:pipeline_stages,id',
            'contact_id'  => 'nullable|exists:contacts,id',
            'company_id'  => 'nullable|exists:companies,id',
            'owner_id'    => 'nullable|exists:users,id',
            'probability' => 'nullable|integer|min:0|max:100',
            'status'      => 'nullable|in:open,won,lost',
            'lost_reason' => 'nullable|required_if:status,lost|string',
        ];
    }
}
