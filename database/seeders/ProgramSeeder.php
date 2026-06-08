<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Program::create([
            'title' => 'Естественное омоложение 360 интенсив',
            'slug' => 'intensive-360',
            'type' => 'intensive',
            'description' => 'Получи системную методику и сформируй базовые привычки за 3 месяца',
            'target_audience' => 'Для тех, кто хочет системной методики и формирования базовых привычек',
            'included_items' => [
                '10 техник естественного омоложения',
                '3 аудиосессии',
                '8 встреч',
                'Чат-поддержка',
            ],
            'pricing' => [
                'basic' => [
                    'name' => 'Базовый',
                    'price' => 12990,
                    'features' => ['Доступ к материалам'],
                ],
                'optimal' => [
                    'name' => 'Оптимальный',
                    'price' => 15990,
                    'features' => ['Живые встречи', 'Чек-лист'],
                ],
                'premium' => [
                    'name' => 'Премиум',
                    'price' => 21990,
                    'features' => ['Мини-группа', 'Личная консультация'],
                ],
            ],
            'start_date' => '2026-04-01',
            'available_slots' => 13,
            'duration_months' => 3,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Program::create([
            'title' => 'Естественное омоложение 360 годовая',
            'slug' => 'annual-360',
            'type' => 'annual',
            'description' => 'Системные изменения для тех, кто готов к глубокой трансформации',
            'target_audience' => 'Для тех, кто готов к системным изменениям',
            'included_items' => [
                '25 техник естественного омоложения',
                '12 аудиосессий',
                'Ежемесячные встречи',
                'Сертификат по окончании',
            ],
            'pricing' => [
                'full' => [
                    'name' => 'Полная программа',
                    'price' => 77990,
                    'features' => ['Годовое сопровождение', 'Все материалы', 'Сертификат'],
                    'installment' => 'Доступна рассрочка',
                ],
            ],
            'start_date' => '2026-10-01',
            'available_slots' => null,
            'duration_months' => 12,
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }
}
