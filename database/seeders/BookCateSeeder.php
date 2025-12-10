<?php

namespace Database\Seeders;

use App\Models\BookCate;
use Illuminate\Database\Seeder;

class BookCateSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Fiction', 'Science', 'History', 'Biography', 'Technology'];

        foreach ($categories as $name) {
            BookCate::create(['name' => $name]);
        }
    }
}
