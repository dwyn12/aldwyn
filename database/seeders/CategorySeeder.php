<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Food' => '🍽', 'Transportation' => '🚌', 'Bills' => '📄', 'Shopping' => '🛍', 'Education' => '📚', 'Health' => '💚', 'Entertainment' => '🎬', 'Household' => '🏠', 'Personal' => '👤', 'Other' => '•'] as $name => $icon) {
            DB::table('categories')->updateOrInsert(['name' => $name], ['icon' => $icon, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
}
