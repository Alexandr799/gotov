<?php

namespace App\Services;

use App\Models\CharityProject;
use Illuminate\Pagination\LengthAwarePaginator;

class CharityProjectService
{
    public function getBySlug(string $slug): ?CharityProject
    {
        return CharityProject::with('donations')->where('slug', $slug)->first();
    }

    public function updateTotalDonations(int $projectId): void
    {
        $project = CharityProject::findOrFail($projectId);
        $total = $project->donations()->sum('amount');
        $project->update(['total_donations' => $total]);
    }

    public function getPublicProjects(array $filters = []): LengthAwarePaginator
    {
        $query = CharityProject::query();

        // Исключаем черновики из публичного API
        $query->where('status', '!=', 'draft');

        // Фильтрация по статусу (по умолчанию только активные)
        $status = $filters['status'] ?? 'active';
        if (in_array($status, ['active', 'closed'])) {
            $query->where('status', $status);
        }

        // Фильтрация по дате запуска
        if (isset($filters['start_date_from'])) {
            $query->where('start_date', '>=', $filters['start_date_from']);
        }
        if (isset($filters['start_date_to'])) {
            $query->where('start_date', '<=', $filters['start_date_to']);
        }

        // Сортировка
        $sortBy = $filters['sort_by'] ?? 'sort_order';
        $sortDirection = $filters['sort_direction'] ?? 'asc';

        if ($sortBy === 'sort_order') {
            // По умолчанию: sort_order ASC, start_date DESC (всегда)
            $query->orderBy('sort_order', 'asc')
                  ->orderBy('start_date', 'desc');
        } elseif ($sortBy === 'start_date') {
            $query->orderBy('start_date', $sortDirection);
        } elseif ($sortBy === 'total_donations') {
            $query->orderBy('total_donations', $sortDirection);
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }

        // Пагинация (по умолчанию 3, максимум 10)
        $perPage = min((int) ($filters['per_page'] ?? 3), 10);

        return $query->paginate($perPage);
    }
}

