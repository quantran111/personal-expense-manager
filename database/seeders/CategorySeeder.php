<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Ăn uống', 'color' => '#FF6384'],
            ['name' => 'Di chuyển', 'color' => '#36A2EB'],
            ['name' => 'Giải trí', 'color' => '#FFCE56'],
            ['name' => 'Mua sắm', 'color' => '#4BC0C0'],
            ['name' => 'Hóa đơn', 'color' => '#9966FF'],
            ['name' => 'Y tế', 'color' => '#FF9F40'],
            ['name' => 'Giáo dục', 'color' => '#FF6384'],
            ['name' => 'Nhà ở', 'color' => '#C9CBCF'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
