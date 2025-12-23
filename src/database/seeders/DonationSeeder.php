<?php

namespace Database\Seeders;

use App\Models\CharityProject;
use App\Models\Donation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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

        $donations = [];

        // Пожертвования для первого проекта (Помощь детям-сиротам)
        $project1 = $projects->where('slug', 'pomoshch-detyam-sirotam')->first();
        if ($project1) {
            $donations[] = [
                'charity_project_id' => $project1->id,
                'donation_date' => now()->subDays(10),
                'amount' => 5000.00,
                'comment' => 'Хочу помочь детям получить образование',
            ];
            $donations[] = [
                'charity_project_id' => $project1->id,
                'donation_date' => now()->subDays(5),
                'amount' => 10000.00,
                'comment' => 'От всей души поддерживаю этот проект',
            ];
            $donations[] = [
                'charity_project_id' => $project1->id,
                'donation_date' => now()->subDays(2),
                'amount' => 2500.00,
                'comment' => null,
            ];
        }

        // Пожертвования для второго проекта (Поддержка пожилых людей)
        $project2 = $projects->where('slug', 'podderzhka-pozhilykh-lyudej')->first();
        if ($project2) {
            $donations[] = [
                'charity_project_id' => $project2->id,
                'donation_date' => now()->subDays(8),
                'amount' => 3000.00,
                'comment' => 'Важно помогать нашим бабушкам и дедушкам',
            ];
            $donations[] = [
                'charity_project_id' => $project2->id,
                'donation_date' => now()->subDays(3),
                'amount' => 7500.00,
                'comment' => null,
            ];
        }

        // Пожертвования для третьего проекта (Защита животных)
        $project3 = $projects->where('slug', 'zashchita-zhivotnykh')->first();
        if ($project3) {
            $donations[] = [
                'charity_project_id' => $project3->id,
                'donation_date' => now()->subDays(7),
                'amount' => 2000.00,
                'comment' => 'Люблю животных, хочу помочь',
            ];
            $donations[] = [
                'charity_project_id' => $project3->id,
                'donation_date' => now()->subDays(4),
                'amount' => 1500.00,
                'comment' => 'На корм для котиков',
            ];
            $donations[] = [
                'charity_project_id' => $project3->id,
                'donation_date' => now()->subDay(),
                'amount' => 5000.00,
                'comment' => 'Большое спасибо за вашу работу!',
            ];
        }

        // Пожертвования для четвертого проекта (Экологическая программа)
        $project4 = $projects->where('slug', 'ekologicheskaya-programma')->first();
        if ($project4) {
            $donations[] = [
                'charity_project_id' => $project4->id,
                'donation_date' => now()->subDays(6),
                'amount' => 4000.00,
                'comment' => 'За чистую планету!',
            ];
        }

        // Пожертвования для пятого проекта (Помощь беженцам)
        $project5 = $projects->where('slug', 'pomoshch-bezhentsam')->first();
        if ($project5) {
            $donations[] = [
                'charity_project_id' => $project5->id,
                'donation_date' => now()->subMonths(6),
                'amount' => 15000.00,
                'comment' => 'Помощь в трудную минуту',
            ];
            $donations[] = [
                'charity_project_id' => $project5->id,
                'donation_date' => now()->subMonths(4),
                'amount' => 8000.00,
                'comment' => null,
            ];
        }

        foreach ($donations as $donation) {
            Donation::create($donation);
        }

        // Обновляем общую сумму пожертвований для каждого проекта
        foreach ($projects as $project) {
            $total = Donation::where('charity_project_id', $project->id)->sum('amount');
            $project->update(['total_donations' => $total]);
        }
    }
}
