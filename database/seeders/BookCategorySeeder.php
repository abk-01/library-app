<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BookCategory;

class BookCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Fiction', 'Science', 'History', 'Biography', 'Technology'];

        foreach ($categories as $name) {
            BookCategory::create(['name' => $name]);
        }
    }
}
