<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'content'    => $this->content,
            'owner'      => $this->whenLoaded('owner', fn () => [
                'id'         => $this->owner->id,
                'name'       => $this->owner->name,
                'avatar_url' => $this->owner->avatar_url,
            ]),
            'contact_id' => $this->contact_id,
            'company_id' => $this->company_id,
            'deal_id'    => $this->deal_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
