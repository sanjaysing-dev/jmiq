<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassSubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $subjects = ['Math', 'English', 'Science', 'Social Studies', 'Computer'];

        $data = [];

        for ($classroomId = 1; $classroomId <= 12; $classroomId++) {
            foreach ($subjects as $subject) {
                $data[] = [
                    'classroom_id' => $classroomId,
                    'name' => $subject,
                ];
            }
        }

        DB::table('class_subjects')->insert($data);
    }
}
