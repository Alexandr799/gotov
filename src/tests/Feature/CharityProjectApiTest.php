<?php

namespace Tests\Feature;

use App\Models\CharityProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CharityProjectApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест получения списка проектов (по умолчанию только активные)
     */
    public function test_can_get_list_of_active_projects(): void
    {
        // Создаем тестовые проекты
        $activeProject = CharityProject::factory()->create([
            'status' => 'active',
            'name' => 'Активный проект',
            'slug' => 'active-project',
        ]);

        $closedProject = CharityProject::factory()->create([
            'status' => 'closed',
            'name' => 'Закрытый проект',
            'slug' => 'closed-project',
        ]);

        $draftProject = CharityProject::factory()->create([
            'status' => 'draft',
            'name' => 'Черновик',
            'slug' => 'draft-project',
        ]);

        $response = $this->getJson('/api/charity-projects');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['name', 'slug', 'short_description', 'status', 'start_date']
                ],
                'links',
                'meta'
            ]);

        // Проверяем, что возвращаются только активные проекты
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.name', 'Активный проект');
    }

    /**
     * Тест получения списка проектов с фильтрацией по статусу
     */
    public function test_can_filter_projects_by_status(): void
    {
        CharityProject::factory()->create(['status' => 'active']);
        CharityProject::factory()->create(['status' => 'closed']);

        $response = $this->getJson('/api/charity-projects?status=closed');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.status', 'closed');
    }

    /**
     * Тест получения списка проектов с фильтрацией по дате
     */
    public function test_can_filter_projects_by_date(): void
    {
        $project1 = CharityProject::factory()->create([
            'status' => 'active',
            'start_date' => '2024-01-01 00:00:00',
        ]);

        $project2 = CharityProject::factory()->create([
            'status' => 'active',
            'start_date' => '2024-06-01 00:00:00',
        ]);

        $response = $this->getJson('/api/charity-projects?start_date_from=2024-05-01');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    /**
     * Тест сортировки проектов
     */
    public function test_can_sort_projects(): void
    {
        CharityProject::factory()->create([
            'status' => 'active',
            'sort_order' => 2,
            'name' => 'Проект 2',
        ]);

        CharityProject::factory()->create([
            'status' => 'active',
            'sort_order' => 1,
            'name' => 'Проект 1',
        ]);

        $response = $this->getJson('/api/charity-projects?sort_by=sort_order');

        $response->assertStatus(200);
        $response->assertJsonCount(2, 'data');
        $response->assertJsonPath('data.0.name', 'Проект 1');
        $response->assertJsonPath('data.1.name', 'Проект 2');
    }

    /**
     * Тест пагинации
     */
    public function test_pagination_works(): void
    {
        CharityProject::factory()->count(5)->create(['status' => 'active']);

        $response = $this->getJson('/api/charity-projects?per_page=2');

        $response->assertStatus(200);
        $response->assertJsonCount(2, 'data');
        $response->assertJsonPath('meta.per_page', 2);
    }

    /**
     * Тест ограничения пагинации (максимум 10)
     */
    public function test_pagination_max_limit(): void
    {
        CharityProject::factory()->count(15)->create(['status' => 'active']);

        $response = $this->getJson('/api/charity-projects?per_page=20');

        $response->assertStatus(200);
        $response->assertJsonPath('meta.per_page', 10);
    }

    /**
     * Тест получения проекта по slug
     */
    public function test_can_get_project_by_slug(): void
    {
        $project = CharityProject::factory()->create([
            'status' => 'active',
            'name' => 'Тестовый проект',
            'slug' => 'test-project',
            'total_donations' => 15000.50,
        ]);

        $response = $this->getJson('/api/charity-projects/test-project');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'name',
                    'slug',
                    'short_description',
                    'status',
                    'start_date',
                    'total_donations',
                    'full_description'
                ]
            ]);

        $response->assertJsonPath('data.name', 'Тестовый проект');
        $response->assertJsonPath('data.slug', 'test-project');
        $response->assertJsonPath('data.total_donations', 15001); // Округлено до целых
    }

    /**
     * Тест получения несуществующего проекта
     */
    public function test_returns_404_for_nonexistent_project(): void
    {
        $response = $this->getJson('/api/charity-projects/nonexistent-slug');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Проект не найден']);
    }

    /**
     * Тест что черновики не показываются в публичном API
     */
    public function test_draft_projects_not_shown_in_public_api(): void
    {
        $project = CharityProject::factory()->create([
            'status' => 'draft',
            'slug' => 'draft-project',
        ]);

        $response = $this->getJson('/api/charity-projects/draft-project');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Проект не найден']);
    }
}
