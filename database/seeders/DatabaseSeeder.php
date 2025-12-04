<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Bắt đầu tạo dữ liệu mẫu...');

        // Tạo 10 danh mục
        $this->command->info('📁 Tạo 10 danh mục...');

        Category::factory(10)->create()->each(function ($category) {
            // Mỗi danh mục có 8-15 sản phẩm
            $productCount = rand(8, 15);
            $this->command->info("   └─ {$category->name}: Tạo {$productCount} sản phẩm");

            Product::factory($productCount)->create([
                'category_id' => $category->id
            ]);
        });

        $this->command->info('');
        $this->command->info('✅ Hoàn thành! Đã tạo:');
        $this->command->info('   • ' . Category::count() . ' danh mục');
        $this->command->info('   • ' . Product::count() . ' sản phẩm');
        $this->command->info('');
    }
}
