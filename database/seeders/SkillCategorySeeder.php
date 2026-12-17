<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class SkillCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            'PHP',
            'WordPress',
            'CodeIgniter',
            'Laravel',
            'Shopify',
            'Node.js',
            'React.js',
            'Vue.js',
            'Angular',
            'HTML/CSS',
            'Knowledge & Insights Lectures',
            'Industry & Technology Lectures',
        ];

       foreach ($categories as $title) {
    DB::table('skill_categories')->updateOrInsert(
        ['title' => $title], // check if this title exists
        ['status' => 1, 'updated_at' => now(), 'created_at' => now()]
    );
}

    }
}
