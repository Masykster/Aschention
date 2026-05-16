<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'close_date' => $this->close_date,
            'probability' => $this->probability,
            'status' => $this->status,
            'lost_reason' => $this->lost_reason,
            'stage' => $this->whenLoaded('stage', fn() => [
                'id' => $this->stage->id,
                'name' => $this->stage->name,
                'color' => $this->stage->color ?? null,
            ]),
            'pipeline' => $this->whenLoaded('pipeline', fn() => [
                'id' => $this->pipeline->id,
                'name' => $this->pipeline->name,
            ]),
            'contact' => $this->whenLoaded('contact', fn() => [
                'id' => $this->contact->id,
                'full_name' => $this->contact->first_name . ' ' . $this->contact->last_name,
            ]),
            'company' => $this->whenLoaded('company', fn() => [
                'id' => $this->company->id,
                'name' => $this->company->name,
            ]),
            'owner' => $this->whenLoaded('owner', fn() => [
                'id' => $this->owner->id,
                'name' => $this->owner->name,
            ]),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
