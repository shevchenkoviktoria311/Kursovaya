<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // Мойка (slug: myjka)
            ['name' => 'Экспресс-мойка кузова',           'category_slug' => 'myjka',      'price' => 350,  'duration' => 30,  'description' => 'Быстро смывает грязь без глубокой обработки.'],
            ['name' => 'Бесконтактная мойка',             'category_slug' => 'myjka',      'price' => 500,  'duration' => 40,  'description' => 'Наносят активную пену, выдерживают, смывают аппаратом.'],
            ['name' => 'Двухфазная мойка',                'category_slug' => 'myjka',      'price' => 800,  'duration' => 60,  'description' => 'Бесконтактно + ручная мойка с мягкими губками.'],
            ['name' => 'Мойка колёсных дисков и арок',    'category_slug' => 'myjka',      'price' => 300,  'duration' => 20,  'description' => 'Очистка дисков, арок и порогов от грязи и реагентов.'],
            ['name' => 'Чернение шин',                    'category_slug' => 'myjka',      'price' => 250,  'duration' => 15,  'description' => 'Нанесение состава для ухоженного вида и защиты от выгорания.'],
            ['name' => 'Сушка кузова',                    'category_slug' => 'myjka',      'price' => 150,  'duration' => 10,  'description' => 'Микрофиброй или турбинной сушкой (воздухом).'],
            ['name' => 'Очистка от сложных загрязнений',  'category_slug' => 'myjka',      'price' => 600,  'duration' => 40,  'description' => 'Удаление битума, следов насекомых, реагентов, клея.'],
            ['name' => 'Нанесение воска',                 'category_slug' => 'myjka',      'price' => 600,  'duration' => 40,  'description' => 'Даёт блеск и временную защиту.'],

            // Полировка (slug: polirovka)
            ['name' => 'Полировка кузова',                'category_slug' => 'polirovka',  'price' => 4000, 'duration' => 180, 'description' => 'Убирает мелкие царапины и усиливает блеск.'],
            ['name' => 'Полировка фар',                   'category_slug' => 'polirovka',  'price' => 1500, 'duration' => 60,  'description' => 'Восстанавливает прозрачность пластика.'],
            ['name' => 'Обработка хрома и пластика',      'category_slug' => 'polirovka',  'price' => 500,  'duration' => 30,  'description' => 'Очистка и защита от налёта и потускнения.'],

            // Химчистка (slug: himchistka)
            ['name' => 'Базовая уборка пылесосом',        'category_slug' => 'himchistka', 'price' => 500,  'duration' => 30,  'description' => 'Пол, сиденья, багажник, коврики.'],
            ['name' => 'Влажная уборка пластика',         'category_slug' => 'himchistka', 'price' => 300,  'duration' => 20,  'description' => 'Панели, дверные карты, торпедо — с антистатиком.'],
            ['name' => 'Мойка стёкол и зеркал',           'category_slug' => 'himchistka', 'price' => 200,  'duration' => 15,  'description' => 'Внутри и снаружи. Без разводов.'],
            ['name' => 'Химчистка салона',                'category_slug' => 'himchistka', 'price' => 3500, 'duration' => 150, 'description' => 'Глубокая чистка сидений, потолка, ковриков, пола.'],
            ['name' => 'Устранение запахов',              'category_slug' => 'himchistka', 'price' => 1200, 'duration' => 60,  'description' => 'Обработка кондиционера, озонирование, «сухой туман».'],

            // Дополнительные услуги (slug: dopolnitelnye)
            ['name' => 'Полимерные/кварцевые покрытия',   'category_slug' => 'dopolnitelnye', 'price' => 3000, 'duration' => 120, 'description' => 'Более долговечная защита и эффектный вид.'],
            ['name' => '«Антидождь» на стёкла',           'category_slug' => 'dopolnitelnye', 'price' => 800,  'duration' => 30,  'description' => 'Гидрофобное покрытие, чтобы вода лучше скатывалась.'],
            ['name' => 'Мойка двигателя',                 'category_slug' => 'dopolnitelnye', 'price' => 1000, 'duration' => 45,  'description' => 'Паром или щадящей химией.'],
            ['name' => 'Мойка днища',                     'category_slug' => 'dopolnitelnye', 'price' => 800,  'duration' => 40,  'description' => 'Удаление грязи, соли и реагентов, снижение риска коррозии.'],
            ['name' => 'Предпродажная подготовка',        'category_slug' => 'dopolnitelnye', 'price' => 5000, 'duration' => 240, 'description' => 'Комплексный уход, чтобы авто выглядело максимально свежо.'],
            ['name' => 'Детейлинг-услуги',                'category_slug' => 'dopolnitelnye', 'price' => 8000, 'duration' => 360, 'description' => 'Глубокая очистка и уход с акцентом на долгосрочную защиту.'],
        ];

        foreach ($services as $s) {
            $category = Category::where('slug', $s['category_slug'])->first();

            Service::updateOrCreate(
                ['name' => $s['name']],
                [
                    'category_id' => $category?->id,
                    'price'       => $s['price'],
                    'duration'    => $s['duration'],
                    'description' => $s['description'],
                    'is_active'   => true,
                ]
            );
        }
    }
}