<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('classrooms')->insert([
            ['name' => 'Class 1'],
            ['name' => 'Class 2'],
            ['name' => 'Class 3'],
            ['name' => 'Class 4'],
            ['name' => 'Class 5'],
            ['name' => 'Class 6'],
            ['name' => 'Class 7'],
            ['name' => 'Class 8'],
            ['name' => 'Class 9'],
            ['name' => 'Class 10'],
            ['name' => 'Class 11'],
            ['name' => 'Class 12'],
        ]);
    }
}
