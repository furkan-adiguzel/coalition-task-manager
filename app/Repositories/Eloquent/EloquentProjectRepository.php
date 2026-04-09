<?php

namespace App\Repositories\Eloquent;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Support\Collection;

class EloquentProjectRepository implements ProjectRepositoryInterface
{
    public function all(): Collection
    {
        return Project::query()
            ->orderBy('name')
            ->get();
    }

    public function exists(int $id): bool
    {
        return Project::query()->whereKey($id)->exists();
    }

    public function firstId(): ?int
    {
        return Project::query()->orderBy('name')->value('id');
    }
}
