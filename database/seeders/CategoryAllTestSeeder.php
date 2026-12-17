<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CategoryAllTest;

class CategoryAllTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define your category groups
      $subjects = [
            'Mathematics', 'Applied Mathematics', 'Physics', 'Chemistry', 'Biology',
            'Computer Science', 'Information Technology', 'Data Science', 'Artificial Intelligence',
            'Environmental Science', 'Life Sciences', 'Zoology', 'Botany', 'Microbiology',
            'Genetics', 'Biotechnology', 'Engineering Physics', 'Electronics',
            'Mechanical Engineering', 'Civil Engineering', 'Electrical Engineering',
            'Architecture', 'Aeronautical Engineering', 'Chemical Engineering',
            'Materials Science', 'Medicine', 'Dental Science', 'Pharmacy', 'Nursing',
            'Physiotherapy', 'Business Studies', 'Commerce', 'Accountancy', 'Economics',
            'Finance', 'Marketing', 'Human Resource Management', 'Management Studies',
            'Law', 'Political Science', 'International Relations', 'Sociology', 'Psychology',
            'Anthropology', 'Philosophy', 'History', 'Geography', 'Civics', 'Social Studies',
            'Education', 'Physical Education', 'Sports Science', 'Arts', 'Fine Arts',
            'Visual Arts', 'Performing Arts', 'Music', 'Dance', 'Theatre', 'Film Studies',
            'Languages', 'English', 'Hindi', 'Sanskrit', 'French', 'German', 'Spanish',
            'Chinese', 'Japanese', 'Arabic', 'Media Studies', 'Mass Communication',
            'Journalism', 'Photography', 'Graphic Design', 'Fashion Design', 'Interior Design',
            'Architecture Design', 'Culinary Arts', 'Hospitality Management', 'Tourism Studies',
            'Agricultural Science', 'Forestry', 'Fisheries', 'Veterinary Science',
            'Marine Biology', 'Geology', 'Meteorology', 'Astronomy', 'Statistics',
            'Actuarial Science', 'Logistics and Supply Chain Management', 'Entrepreneurship',
            'Robotics', 'Cyber Security', 'Information Systems', 'Health Education',
            'Environmental Studies', 'Ethics', 'Religious Studies', 'Library Science',
            'Urban Planning', 'Public Policy', 'Mass Media', 'Biochemistry', 'Nanotechnology',
            'Public Administration', 'Criminology', 'Linguistics', 'Creative Writing',
            'Communication Studies', 'Industrial Design', 'Product Design',
            'Artificial Life', 'Astronautical Engineering', 'Biomedical Engineering',
            'Forensic Science', 'Oceanography', 'Cognitive Science', 'Theology',
            'Gender Studies', 'Cultural Studies','Math','Science','English','Computers','Arts'
        ];
        $sports   = ['Cricket', 'Football', 'Badminton', 'Basketball', 'Volleyball', 'Tennis', 'Athletics'];
        $hobbies  = ['Music', 'Dance', 'Drawing', 'Coding'];
        $careerTargets = ['IIT Engineer','Doctor','Artist','Sportsperson','Entrepreneur','Scientist','Lawyer','Teacher','Designer','Civil Servant'];
        $Learningmodes=['Reading','Watching Videos','Practicing','Listening'];
        $language =['English','Hindi','French','German'];
        // Merge all into one array
        foreach ($subjects as $name) {
            CategoryAllTest::updateOrCreate(
                ['name' => $name],
                ['type' => 'subject']
            );
        }

        foreach ($sports as $name) {
            CategoryAllTest::updateOrCreate(
                ['name' => $name],
                ['type' => 'sport']
            );
        }

        foreach ($hobbies as $name) {
            CategoryAllTest::updateOrCreate(
                ['name' => $name],
                ['type' => 'hobby']
            );

        }

         foreach ($careerTargets as $name) {
            CategoryAllTest::updateOrCreate(
                ['name' => $name],
                ['type' => 'career']
            );
        }

        foreach ($Learningmodes as $name) {
            CategoryAllTest::updateOrCreate(
                ['name' => $name],
                ['type' => 'learningmodes']
            );
        }

        foreach ($language as $name) {
            CategoryAllTest::updateOrCreate(
                ['name' => $name],
                ['type' => 'language']
            );
        }
        CategoryAllTest::whereNull('type')->delete();
        $this->command->info('✅ Default categories seeded successfully (no duplicates).');
    }
}
