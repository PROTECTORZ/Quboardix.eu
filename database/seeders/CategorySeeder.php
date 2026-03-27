<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            [
                'name' => 'Gaming',
                'slug' => 'gaming',
                'color' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
            ],
            [
                'name' => 'Crypto',
                'slug' => 'crypto',
                'color' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
            ],
            [
                'name' => 'Community',
                'slug' => 'community',
                'color' => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20',
            ],
            [
                'name' => 'Coding',
                'slug' => 'coding',
                'color' => 'bg-green-500/10 text-green-400 border-green-500/20',
            ],
        ]);
    }
}