<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // one test user
        User::factory()->create([
            'name' => 'Test Member',
            'email' => 'member@example.com',
        ]);

        $this->call([
            BookCateSeeder::class,
        ]);
    }
}
