<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo user mặc định
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Tạo 3 danh mục
        \App\Models\Category::factory()->count(3)->create();

        // Gọi Seeder tạo sản phẩm
        $this->call(ProductSeeder::class);
    }
}
