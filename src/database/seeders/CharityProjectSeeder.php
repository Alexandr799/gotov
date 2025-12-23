<?php

namespace Database\Seeders;

use App\Models\CharityProject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CharityProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Помощь детям-сиротам',
                'slug' => 'pomoshch-detyam-sirotam',
                'short_description' => '<p>Проект направлен на оказание помощи детям-сиротам в получении образования, медицинской помощи и социальной поддержки.</p>',
                'status' => 'active',
                'start_date' => now()->subMonths(3),
                'full_description' => '<p>Данный проект создан для оказания всесторонней помощи детям-сиротам. Мы предоставляем:</p><ul><li>Финансовую поддержку для получения образования</li><li>Медицинскую помощь и лечение</li><li>Психологическую поддержку</li><li>Организацию досуга и культурных мероприятий</li></ul><p>Наша цель - дать каждому ребенку шанс на счастливое будущее.</p>',
                'total_donations' => 0,
                'sort_order' => 1,
            ],
            [
                'name' => 'Поддержка пожилых людей',
                'slug' => 'podderzhka-pozhilykh-lyudej',
                'short_description' => '<p>Оказание помощи одиноким пожилым людям: покупка продуктов, лекарств, организация досуга.</p>',
                'status' => 'active',
                'start_date' => now()->subMonths(2),
                'full_description' => '<p>Проект направлен на улучшение качества жизни пожилых людей, которые остались без поддержки близких. Мы помогаем с:</p><ul><li>Покупкой продуктов питания и лекарств</li><li>Организацией медицинских консультаций</li><li>Проведением времени и общением</li><li>Помощью в бытовых вопросах</li></ul>',
                'total_donations' => 0,
                'sort_order' => 2,
            ],
            [
                'name' => 'Защита животных',
                'slug' => 'zashchita-zhivotnykh',
                'short_description' => '<p>Спасение и содержание бездомных животных, поиск им новых хозяев, ветеринарная помощь.</p>',
                'status' => 'active',
                'start_date' => now()->subMonth(),
                'full_description' => '<p>Наш проект занимается спасением бездомных животных и поиском для них любящих хозяев. Мы предоставляем:</p><ul><li>Временное содержание животных в приюте</li><li>Ветеринарную помощь и лечение</li><li>Стерилизацию и вакцинацию</li><li>Поиск новых хозяев через социальные сети</li></ul>',
                'total_donations' => 0,
                'sort_order' => 3,
            ],
            [
                'name' => 'Экологическая программа',
                'slug' => 'ekologicheskaya-programma',
                'short_description' => '<p>Озеленение городов, уборка мусора, экологическое просвещение населения.</p>',
                'status' => 'draft',
                'start_date' => now()->addDays(7),
                'full_description' => '<p>Программа направлена на улучшение экологической обстановки в городе. Мы проводим:</p><ul><li>Посадку деревьев и кустарников</li><li>Организацию субботников по уборке мусора</li><li>Экологические лекции и мастер-классы</li><li>Раздельный сбор мусора</li></ul>',
                'total_donations' => 0,
                'sort_order' => 4,
            ],
            [
                'name' => 'Помощь беженцам',
                'slug' => 'pomoshch-bezhentsam',
                'short_description' => '<p>Оказание гуманитарной помощи беженцам: продукты, одежда, медицинская помощь, помощь в адаптации.</p>',
                'status' => 'closed',
                'start_date' => now()->subYear(),
                'full_description' => '<p>Проект был создан для оказания помощи беженцам, прибывшим в наш регион. Мы предоставляли:</p><ul><li>Гуманитарную помощь (продукты, одежда, предметы первой необходимости)</li><li>Медицинскую помощь</li><li>Помощь в оформлении документов</li><li>Языковые курсы и помощь в адаптации</li></ul><p>Проект завершен, но мы продолжаем поддерживать тех, кому помогли.</p>',
                'total_donations' => 0,
                'sort_order' => 5,
            ],
        ];

        foreach ($projects as $project) {
            CharityProject::create($project);
        }
    }
}
