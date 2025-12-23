<?php

namespace App\Http\Controllers\Api;

use App\Facades\CharityProjectService;
use App\Http\Controllers\Controller;
use App\Http\Resources\PublicCharityProjectDetailResource;
use App\Http\Resources\PublicCharityProjectResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CharityProjectController extends Controller
{
    /**
     * Метод 1: Получение списка проектов благотворительности (публичный API)
     */
    public function index(): AnonymousResourceCollection
    {
        $filters = [
            'status' => request('status', 'active'),
            'start_date_from' => request('start_date_from'),
            'start_date_to' => request('start_date_to'),
            'sort_by' => request('sort_by', 'sort_order'),
            'sort_direction' => request('sort_direction', 'asc'),
            'per_page' => request('per_page', 3),
        ];

        $projects = CharityProjectService::getPublicProjects($filters);

        return PublicCharityProjectResource::collection($projects);
    }

    /**
     * Метод 2: Получение одного проекта благотворительности по SLUG (публичный API)
     */
    public function show(string $slug): JsonResponse
    {
        $project = CharityProjectService::getBySlug($slug);

        if (!$project) {
            return response()->json([
                'message' => 'Проект не найден',
            ], 404);
        }

        // Не показываем черновики в публичном API
        if ($project->status === 'draft') {
            return response()->json([
                'message' => 'Проект не найден',
            ], 404);
        }

        return response()->json([
            'data' => new PublicCharityProjectDetailResource($project),
        ]);
    }
}
