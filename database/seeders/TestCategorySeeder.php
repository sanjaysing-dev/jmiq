<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CategoryAllTest;

class TestCategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            // 🏏 Sports
            'Cricket', 'Football', 'Basketball', 'Baseball', 'Tennis', 'Badminton', 'Table Tennis', 'Volleyball',
            'Hockey', 'Golf', 'Rugby', 'Swimming', 'Boxing', 'Wrestling', 'Athletics', 'Cycling', 'Gymnastics',
            'Skating', 'Chess', 'Carrom',

            // 📚 Academic Subjects
            'Mathematics', 'Physics', 'Chemistry', 'Biology', 'Computer Science', 'General Knowledge', 'History',
            'Geography', 'Political Science', 'Economics', 'Civics', 'Environmental Studies', 'Social Studies',
            'Current Affairs', 'Astronomy', 'Engineering Basics',

            // 🗣️ Languages
            'English', 'French', 'Spanish', 'German', 'Italian', 'Portuguese', 'Chinese', 'Japanese', 'Korean',
            'Arabic', 'Hindi', 'Urdu', 'Tamil', 'Telugu', 'Bengali', 'Gujarati', 'Malayalam', 'Marathi', 'Punjabi',

            // 🎭 Arts & Performing
            'Singing', 'Dancing', 'Acting', 'Drawing', 'Painting', 'Photography', 'Sculpting', 'Instrumental Music',
            'Creative Writing', 'Filmmaking', 'Fashion Design', 'Interior Design',

            // 💻 Technology & Professional
            'Software Development', 'Web Development', 'Mobile App Development', 'UI/UX Design', 'Artificial Intelligence',
            'Machine Learning', 'Cybersecurity', 'Data Science', 'Cloud Computing', 'Blockchain', 'Digital Marketing',
            'Business Management', 'Entrepreneurship', 'Finance', 'Accounting', 'Human Resources',

            // 💡 Personality & Life Skills
            'Leadership', 'Public Speaking', 'Time Management', 'Critical Thinking', 'Emotional Intelligence',
            'Teamwork', 'Creativity', 'Problem Solving', 'Mindfulness', 'Career Development', 'Communication Skills',

            // 🌿 Lifestyle & Health
            'Yoga', 'Meditation', 'Nutrition', 'Fitness', 'Healthy Living', 'Travel', 'Cooking', 'Gardening', 'Pet Care',
            'Sustainability',

            // 🎮 Entertainment & Fun
            'Gaming', 'Movies', 'TV Shows', 'Comics', 'Anime', 'Trivia', 'Quizzes', 'Puzzles',

            // 🧠 Miscellaneous
            'Ethics', 'Philosophy', 'Psychology', 'Sociology', 'Education', 'Law', 'Medicine', 'Nursing', 'First Aid',
        ];

        foreach ($names as $name) {
            CategoryAllTest::firstOrCreate(['name' => $name]);
        }

       
    }
}
