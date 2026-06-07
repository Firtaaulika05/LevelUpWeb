<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'xp' => (int) ($this->xp ?? 0),
            'nib' => $this->when($this->role === 'masyarakat', $this->nib),
            'province' => $this->when($this->role === 'masyarakat', $this->province),
            'city' => $this->when($this->role === 'masyarakat', $this->city),
            'district' => $this->when($this->role === 'masyarakat', $this->district),
            'status_verification' => $this->when($this->role === 'masyarakat', $this->status_verification),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
