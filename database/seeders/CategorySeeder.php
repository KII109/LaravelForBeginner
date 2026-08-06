<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ([
            [
                'name' => 'Điện thoại',
                'slug' => 'dien-thoai',
                'is_active' => true,
            ],
            [
                'name' => 'Laptop',
                'slug' => 'laptop',
                'is_active' => true,
            ],
            [
                'name' => 'Phụ kiện',
                'slug' => 'phu-kien',
                'is_active' => true,
            ],
            [
                'name' => 'Máy tính bảng',
                'slug' => 'may-tinh-bang',
                'is_active' => true,
            ],
            [
                'name' => 'Hàng thanh lý',
                'slug' => 'hang-thanh-ly',
                'is_active' => false,
            ],
        ]);

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
