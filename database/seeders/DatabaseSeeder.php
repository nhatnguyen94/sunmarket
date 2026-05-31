<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo user demo — credentials đọc từ .env để không hardcode trong source code
        User::factory()->create([
            'name'     => env('DEMO_USER_NAME', 'Demo User'),
            'email'    => env('DEMO_USER_EMAIL', 'demo@sunmarket.vn'),
            'password' => \Illuminate\Support\Facades\Hash::make(env('DEMO_USER_PASSWORD', 'password')),
        ]);

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
