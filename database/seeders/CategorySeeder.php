<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Comics',            'slug' => 'comics',          'icon' => '📖'],
            ['name' => 'Novels',            'slug' => 'novels',          'icon' => '📚'],
            ['name' => 'Story Books',       'slug' => 'story-books',     'icon' => '📝'],
            ['name' => 'General Knowledge', 'slug' => 'gk-books',        'icon' => '🧠'],
            ['name' => 'Quiz Books',        'slug' => 'quiz-books',      'icon' => '❓'],
            ['name' => 'Journals',          'slug' => 'journals',        'icon' => '📰'],
            ['name' => 'Essay Writing',     'slug' => 'essay-writing',   'icon' => '✍️'],
            ['name' => 'English Grammar',   'slug' => 'english-grammar', 'icon' => '🔤'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert($category);
        }
    }
}