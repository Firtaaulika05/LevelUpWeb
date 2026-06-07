<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'icon' => $this->icon,
            'badge_color' => $this->badge_color,
            'text_color' => $this->text_color,
            'missions_count' => $this->whenCounted('missions'),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
