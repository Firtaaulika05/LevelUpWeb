<?php

namespace App\Repositories\Contracts;

use App\Models\Mission;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface MissionRepositoryInterface
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function publishedForExplore(array $filters, int $perPage = 9): LengthAwarePaginator;

    public function createdBy(User $user): Collection;

    public function findWithRelations(Mission $mission): Mission;
}
