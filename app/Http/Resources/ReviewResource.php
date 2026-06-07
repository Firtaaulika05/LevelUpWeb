<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'submission_id' => $this->mission_submission_id,
            'reviewer' => new UserResource($this->whenLoaded('reviewer')),
            'score' => $this->score,
            'rating' => $this->rating,
            'feedback' => $this->feedback,
            'status' => $this->status,
            'reviewed_at' => $this->reviewed_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
