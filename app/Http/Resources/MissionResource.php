<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'umkm_name' => $this->umkm_name,
            'points' => (int) $this->points,
            'difficulty' => $this->difficulty,
            'complexity_level' => $this->complexity_level,
            'status' => $this->status,
            'status_label' => match ($this->status) {
                'draft' => 'Pending',
                'published' => $this->submissions_count > 0 ? 'On Progress' : 'Open',
                'archived' => 'Rejected',
                default => ucfirst((string) $this->status),
            },
            'rejection_reason' => $this->rejection_reason,
            'submissions_count' => $this->whenCounted('submissions'),
            'approved_at' => $this->approved_at?->toISOString(),
            'starts_at' => $this->starts_at?->toISOString(),
            'ends_at' => $this->ends_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
