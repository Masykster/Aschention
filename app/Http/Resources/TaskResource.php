<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'status'      => $this->status,
            'priority'    => $this->priority,
            'due_date'    => $this->due_date,
            'assigned_to' => $this->whenLoaded('assignedTo', fn () => [
                'id'         => $this->assignedTo->id,
                'name'       => $this->assignedTo->name,
                'avatar_url' => $this->assignedTo->avatar_url,
            ]),
            'contact_id'  => $this->contact_id,
            'deal_id'     => $this->deal_id,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
