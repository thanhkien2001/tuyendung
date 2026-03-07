<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $phpTest = \App\Models\SkillTest::create([
            'title' => 'Bài Test Kỹ năng PHP & Laravel Cơ Bản',
            'type' => 'php_laravel',
            'duration_minutes' => 15,
            'passing_score' => 70,
        ]);

        $phpTest->questions()->createMany([
            [
                'question_text' => 'Câu lệnh nào trong Artisan để tạo ra một Controller có sẵn các hàm Resource?',
                'options' => json_encode([
                    'A' => 'php artisan make:controller --resource',
                    'B' => 'php artisan create:controller --resource',
                    'C' => 'php artisan new:controller',
                    'D' => 'php artisan controller:make --res'
                ]),
                'correct_option' => 'A',
                'points' => 25,
            ],
            [
                'question_text' => 'Hàm nào trong Eloquent dùng để lấy phần tử đầu tiên thỏa mãn điều kiện hoặc ném ra biệt lệ (exception)?',
                'options' => json_encode([
                    'A' => 'first()',
                    'B' => 'firstOrFail()',
                    'C' => 'find()',
                    'D' => 'get()'
                ]),
                'correct_option' => 'B',
                'points' => 25,
            ],
            [
                'question_text' => 'Trong hệ sinh thái Laravel, Service Container (IoC container) chủ yếu dùng để làm gì?',
                'options' => json_encode([
                    'A' => 'Quản lý các instance của Controller',
                    'B' => 'Render các View Blade HTML',
                    'C' => 'Quản lý class dependencies và thực hiện dependency injection',
                    'D' => 'Quản lý các bảng trong Database'
                ]),
                'correct_option' => 'C',
                'points' => 25,
            ],
            [
                'question_text' => 'Khai báo mối quan hệ "Một-Nhiều" (One-to-Many) trong Eloquent Model dùng hàm gì?',
                'options' => json_encode([
                    'A' => 'belongsToMany()',
                    'B' => 'hasMany()',
                    'C' => 'oneToMany()',
                    'D' => 'hasOne()'
                ]),
                'correct_option' => 'B',
                'points' => 25,
            ]
        ]);

        $reactTest = \App\Models\SkillTest::create([
            'title' => 'Bài Test Tư Duy Javascript & React',
            'type' => 'react',
            'duration_minutes' => 15,
            'passing_score' => 80,
        ]);

        $reactTest->questions()->createMany([
            [
                'question_text' => 'Cái nào sau đây KHÔNG PHẢI là một Hook trong React?',
                'options' => json_encode([
                    'A' => 'useState',
                    'B' => 'useEffect',
                    'C' => 'useFetch',
                    'D' => 'useContext'
                ]),
                'correct_option' => 'C',
                'points' => 50,
            ],
            [
                'question_text' => 'Làm sao để truyền dữ liệu từ Component cha xuống Component con?',
                'options' => json_encode([
                    'A' => 'Sử dụng State',
                    'B' => 'Sử dụng Props',
                    'C' => 'Sử dụng Redux',
                    'D' => 'Sử dụng Context'
                ]),
                'correct_option' => 'B',
                'points' => 50,
            ]
        ]);
    }
}
