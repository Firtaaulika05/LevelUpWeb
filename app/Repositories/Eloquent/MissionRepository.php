<?php

namespace App\Repositories\Eloquent;

use App\Models\Mission;
use App\Models\User;
use App\Repositories\Contracts\MissionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MissionRepository implements MissionRepositoryInterface
{
    public function publishedForExplore(array $filters, int $perPage = 9): LengthAwarePaginator
    {
        return Mission::query()
            ->with('category')
            ->withCount('submissions')
            ->where('status', 'published')
            ->doesntHave('submissions')
            ->when($filters['search'] ?? null, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('umkm_name', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] ?? null, fn ($query, int $category) => $query->where('category_id', $category))
            ->when($filters['difficulty'] ?? null, fn ($query, string $difficulty) => $query->where('difficulty', $difficulty))
            ->latest('starts_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createdBy(User $user): Collection
    {
        return Mission::query()
            ->with(['category', 'submissions.user'])
            ->withCount('submissions')
            ->where('creator_id', $user->id)
            ->latest()
            ->get();
    }

    public function findWithRelations(Mission $mission): Mission
    {
        return $mission->load(['category', 'creator', 'submissions.user', 'submissions.reviews']);
    }
}
