<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Illuminate\Pagination\LengthAwarePaginator getPublicProjects(array $filters = [])
 * @method static \App\Models\CharityProject|null getBySlug(string $slug)
 * @method static void updateTotalDonations(int $projectId)
 */
class CharityProjectService extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'charity_project_service';
    }
}

