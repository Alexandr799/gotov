<?php

namespace Database\Seeders;

use App\Models\CharityProject;
use App\Models\Donation;
use Illuminate\Database\Seeder;

class DonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = CharityProject::all();

        if ($projects->isEmpty()) {
            $this->command->warn('Нет проектов для создания пожертвований. Сначала запустите CharityProjectSeeder.');
            return;
        }

        foreach ($projects as $project) {
            // Создаем несколько пожертвований для каждого активного проекта
            if ($project->status === 'active') {
                $donations = [
                    [
                        'charity_project_id' => $project->id,
                        'donation_date' => now()->subDays(rand(1, 30)),
                        'amount' => rand(500, 5000),
                        'comment' => 'Спасибо за вашу работу!',
                    ],
                    [
                        'charity_project_id' => $project->id,
                        'donation_date' => now()->subDays(rand(31, 60)),
                        'amount' => rand(1000, 10000),
                        'comment' => 'Хочу помочь нуждающимся',
                    ],
                    [
                        'charity_project_id' => $project->id,
                        'donation_date' => now()->subDays(rand(61, 90)),
                        'amount' => rand(2000, 15000),
                        'comment' => null,
                    ],
                ];

                foreach ($donations as $donation) {
                    Donation::create($donation);
                }
            }

            // Для закрытого проекта создаем больше пожертвований
            if ($project->status === 'closed') {
                for ($i = 0; $i < 10; $i++) {
                    Donation::create([
                        'charity_project_id' => $project->id,
                        'donation_date' => now()->subDays(rand(100, 365)),
                        'amount' => rand(1000, 20000),
                        'comment' => $i % 3 === 0 ? 'Благодарю за помощь!' : null,
                    ]);
                }
            }
        }
    }
}
