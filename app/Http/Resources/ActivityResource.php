<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'subject' => $this->subject,
            'body' => $this->body,
            'due_date' => $this->due_date?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'is_completed' => $this->completed_at !== null,
            'is_overdue' => $this->due_date && !$this->completed_at && $this->due_date->isPast(),
            'contact' => $this->whenLoaded('contact', fn() => [
                'id' => $this->contact->id,
                'full_name' => $this->contact->first_name . ' ' . $this->contact->last_name,
            ]),
            'company' => $this->whenLoaded('company', fn() => [
                'id' => $this->company->id,
                'name' => $this->company->name,
            ]),
            'deal' => $this->whenLoaded('deal', fn() => [
                'id' => $this->deal->id,
                'name' => $this->deal->name,
            ]),
            'owner' => $this->whenLoaded('owner', fn() => [
                'id' => $this->owner->id,
                'name' => $this->owner->name,
            ]),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
