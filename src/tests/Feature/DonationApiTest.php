<?php

namespace Tests\Feature;

use App\Models\CharityProject;
use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест создания пожертвования
     */
    public function test_can_create_donation(): void
    {
        $project = CharityProject::factory()->create([
            'status' => 'active',
            'total_donations' => 0,
        ]);

        $response = $this->postJson('/api/donate', [
            'charity_project_id' => $project->id,
            'amount' => 1000.50,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'charity_project_id',
                    'amount',
                    'donation_date',
                    'comment'
                ]
            ]);

        $response->assertJsonPath('data.charity_project_id', $project->id);
        $response->assertJsonPath('data.amount', 1000.50);

        // Проверяем, что пожертвование создано в БД
        $this->assertDatabaseHas('donations', [
            'charity_project_id' => $project->id,
            'amount' => 1000.50,
        ]);

        // Проверяем, что общая сумма проекта обновилась
        $project->refresh();
        $this->assertEquals(1000.50, $project->total_donations);
    }

    /**
     * Тест создания пожертвования с комментарием
     */
    public function test_can_create_donation_with_comment(): void
    {
        $project = CharityProject::factory()->create(['status' => 'active']);

        $response = $this->postJson('/api/donate', [
            'charity_project_id' => $project->id,
            'amount' => 500.00,
            'comment' => 'Тестовый комментарий',
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('data.comment', 'Тестовый комментарий');
    }

    /**
     * Тест создания пожертвования с датой
     */
    public function test_can_create_donation_with_date(): void
    {
        $project = CharityProject::factory()->create(['status' => 'active']);

        $donationDate = '2024-01-15 10:30:00';

        $response = $this->postJson('/api/donate', [
            'charity_project_id' => $project->id,
            'amount' => 750.00,
            'donation_date' => $donationDate,
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('data.donation_date', $donationDate);
    }

    /**
     * Тест валидации: обязательное поле charity_project_id
     */
    public function test_validation_requires_charity_project_id(): void
    {
        $response = $this->postJson('/api/donate', [
            'amount' => 1000.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['charity_project_id']);
    }

    /**
     * Тест валидации: обязательное поле amount
     */
    public function test_validation_requires_amount(): void
    {
        $project = CharityProject::factory()->create(['status' => 'active']);

        $response = $this->postJson('/api/donate', [
            'charity_project_id' => $project->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }

    /**
     * Тест валидации: amount должно быть положительным
     */
    public function test_validation_amount_must_be_positive(): void
    {
        $project = CharityProject::factory()->create(['status' => 'active']);

        $response = $this->postJson('/api/donate', [
            'charity_project_id' => $project->id,
            'amount' => -100,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }

    /**
     * Тест валидации: charity_project_id должен существовать
     */
    public function test_validation_charity_project_must_exist(): void
    {
        $response = $this->postJson('/api/donate', [
            'charity_project_id' => 99999,
            'amount' => 1000.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['charity_project_id']);
    }

    /**
     * Тест валидации: дата не может быть в будущем
     */
    public function test_validation_date_cannot_be_in_future(): void
    {
        $project = CharityProject::factory()->create(['status' => 'active']);

        $futureDate = now()->addDays(1)->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/donate', [
            'charity_project_id' => $project->id,
            'amount' => 1000.00,
            'donation_date' => $futureDate,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['donation_date']);
    }

    /**
     * Тест валидации: комментарий не более 1000 символов
     */
    public function test_validation_comment_max_length(): void
    {
        $project = CharityProject::factory()->create(['status' => 'active']);

        $response = $this->postJson('/api/donate', [
            'charity_project_id' => $project->id,
            'amount' => 1000.00,
            'comment' => str_repeat('a', 1001),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['comment']);
    }

    /**
     * Тест что общая сумма проекта обновляется при создании пожертвования
     */
    public function test_project_total_donations_updates_on_donation_creation(): void
    {
        $project = CharityProject::factory()->create([
            'status' => 'active',
            'total_donations' => 0,
        ]);

        // Создаем существующее пожертвование напрямую
        Donation::factory()->create([
            'charity_project_id' => $project->id,
            'amount' => 5000.00,
        ]);

        // Обновляем total_donations вручную для начального состояния
        $project->update(['total_donations' => 5000.00]);

        $this->postJson('/api/donate', [
            'charity_project_id' => $project->id,
            'amount' => 2000.00,
        ]);

        $project->refresh();
        // Observer пересчитывает сумму из всех пожертвований
        $this->assertEquals(7000.00, $project->total_donations);
    }

    /**
     * Тест что дата пожертвования устанавливается автоматически если не передана
     */
    public function test_donation_date_set_automatically_if_not_provided(): void
    {
        $project = CharityProject::factory()->create(['status' => 'active']);

        $response = $this->postJson('/api/donate', [
            'charity_project_id' => $project->id,
            'amount' => 1000.00,
        ]);

        $response->assertStatus(201);
        $this->assertNotNull($response->json('data.donation_date'));
    }
}
