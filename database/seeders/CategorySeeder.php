<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Giày Thể Thao',   'slug' => 'giay-the-thao',   'description' => 'Giày thể thao cho mọi môn thể thao'],
            ['name' => 'Giày Chạy Bộ',    'slug' => 'giay-chay-bo',    'description' => 'Giày chuyên dụng cho chạy bộ'],
            ['name' => 'Giày Sneaker',     'slug' => 'giay-sneaker',    'description' => 'Sneaker thời trang nam nữ'],
            ['name' => 'Giày Cao Gót',     'slug' => 'giay-cao-got',    'description' => 'Giày cao gót thời trang'],
            ['name' => 'Dép & Sandal',     'slug' => 'dep-sandal',      'description' => 'Dép và sandal các loại'],
            ['name' => 'Giày Công Sở',     'slug' => 'giay-cong-so',    'description' => 'Giày lịch sự cho công sở'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
