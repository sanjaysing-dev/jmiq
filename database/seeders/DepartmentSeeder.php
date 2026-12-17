<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
       public function run(): void
    {
        // 🔑 Master list of departments
        $departments = [
            ['title' => 'Computer Science', 'status' => 1],
            ['title' => 'Mathematics', 'status' => 1],
            ['title' => 'Physics', 'status' => 1],
            ['title' => 'Chemistry', 'status' => 1],
            ['title' => 'Biology', 'status' => 1],
            ['title' => 'English Literature', 'status' => 1],
            ['title' => 'History', 'status' => 1],
            ['title' => 'Economics', 'status' => 1],
            ['title' => 'Political Science', 'status' => 1],
            ['title' => 'Philosophy', 'status' => 1],
            ['title' => 'Psychology', 'status' => 1],
            ['title' => 'Sociology', 'status' => 1],
            ['title' => 'Education', 'status' => 1],
            ['title' => 'Law', 'status' => 1],
            ['title' => 'Medicine', 'status' => 1],
            ['title' => 'Nursing', 'status' => 1],
            ['title' => 'Engineering', 'status' => 1],
            ['title' => 'Architecture', 'status' => 1],
            ['title' => 'Business Administration', 'status' => 1],
            ['title' => 'Fine Arts', 'status' => 1],
             ['title' => 'Others', 'status' => 1],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['title' => $department['title']], // condition
                ['status' => $department['status']] // update if exists
            );
        }
    }
}
