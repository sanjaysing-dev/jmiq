<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course; // adjust if your model path differs
use Carbon\Carbon;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    // Course::create([
    //         'title' => 'Career 360',
    //         'slug' => 'career-360',
    //         'short_description' => 'A complete career development course.',
    //         'user_id' => 1, // change if you want to link a specific user
    //         'organization_id' => null,
    //         'category_id' => 6, // optional category ID
    //         'course_type' => 'online',
    //         'language_id' => 1,
    //         'description' => 'Career 360 is a comprehensive program designed to help learners build skills for future success.',
    //         'is_private' => 0,
    //         'video_source' => 'vimeo',
    //         'video' =>'', // can be empty if not used
    //         'image' => ['url' => 'default-course.jpg'],
    //         'duration' => '6 weeks',
    //         'is_downloadable' => 0,
    //         'is_free' => 0,
    //         'price' => (int)199.99,
    //         'is_discountable' => 1,
    //         'discount_type' => 'percent',
    //         'discount' => 10,
    //         'discount_start_at' => Carbon::now(),
    //         'discount_end_at' => Carbon::now()->addDays(30),
    //         'is_featured' => 1,
    //         'tags' => ['career', 'development', 'skills'],
    //         'level_id' => 1,
    //         'total_enrolled' => 0,
    //         'subject_id' => null,
    //         'is_renewable' => 0,
    //         'meta_title' => 'Career 360 - Build Your Future',
    //         'meta_keywords' => 'career, growth, skills',
    //         'meta_description' => 'A course designed to guide you through every step of your career growth.',
    //         'meta_image' => ['url' => 'meta-career360.jpg'],
    //         'status' => 'active',
    //         'is_published' => 1,
    //         'total_rating' => 0,
    //         'total_lesson' => 0,
    //         'capacity' => 100,
    //         'date_course' => Carbon::now(),
    //         'mode' => 'online',
    //         'who_can_apply' => 'Students and working professionals',
    //         'last_date' => Carbon::now()->addDays(60),
    //         'breadcumb_image' => 'breadcrumb.jpg',
    //         'breadcumb_button_name' => 'Enroll Now',
    //         'breadcumb_button_link' => '/courses/career-360',
    //         'content' => 'This course helps you discover, plan, and grow your career effectively.',
    //         'button_name' => 'Join Today',
    //         'button_link' => '/register',
    //         'titles' => 'Why Choose Career 360?',
    //         'subtitle' => 'Because your future deserves it.',
    //         'content_image' => ['url' => 'content-image.jpg'],
    //         'coursePriceusd' => 249.99,
    //         'video_icon' => 'play',
    //         'video_link' => 'https://vimeo.com/example',
    //         'skill' => 'Career Growth',
    //         'level' => 'Beginner',
    //         'flexible_schedule_content' => 'Learn anytime, anywhere at your pace.',
    //         'build_toward_content' => 'Gain practical, industry-ready skills.',
    //         'subscription_duration' => 12,
    //         'template' => 'default',
    //         'payment_type' => 'one-time',
    //         'subscription_prices' => ['monthly' => 29.99, 'yearly' => 199.99],
    //     ]);

    }
}
