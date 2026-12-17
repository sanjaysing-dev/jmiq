<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\HomeScreen;
use App\Models\Lesson;
use App\Models\Rating;
use App\Models\Subscriber;
use App\Models\User;
use App\Repositories\BlogRepository;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\CourseRepository;
use App\Repositories\LessonRepository;
use App\Repositories\LevelRepository;
use App\Repositories\OrganizationRepository;
use App\Repositories\PageRepository;
use App\Repositories\SettingRepository;
use App\Repositories\SubjectRepository;
use App\Repositories\SuccessStoryRepository;
use App\Repositories\TagRepository;
use App\Repositories\TestimonialRepository;
use App\Repositories\UserRepository;
use App\Traits\SendMailTrait;
use Brian2694\Toastr\Facades\Toastr;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Wishlist;

class FrontendController extends Controller
{
    use SendMailTrait;

    public function index(
        UserRepository $userRepository,
        SubjectRepository $subjectRepository,
        LessonRepository $lessonRepository,
        CourseRepository $courseRepository,
        TestimonialRepository $testimonialRepository,
        SuccessStoryRepository $successStoriesRepository,
        CategoryRepository $categoryRepository,
        BlogRepository $blogRepository,
        BrandRepository $brandRepository
    ): View|
    Factory|
    JsonResponse|
    Application {
        try {
            $sections             = HomeScreen::where('type', 'home_page')->where('version', 1)->orderBy('position')->get();

            $instructors          = $subjects = $lessons = $courses = $featured_courses = [];
            $total_students       = User::where('role_id', 3)->where('status', 1)->where('is_deleted', 0)->where('is_user_banned', 0)->count();
              $wishlistCourseIds = [];
       if (auth()->check()) {
        $wishlistCourseIds = Wishlist::where('user_id', auth()->id())->pluck('wishable_id')->toArray();
         }

            $data                 = [
                'sections'          => $sections,
                'total_instructors' => User::where('role_id', 2)->where('status', 1)->where('is_deleted', 0)->where('is_user_banned', 0)->count(),
                'total_students'    => $total_students,
                'wishlistCourseIds'  => $wishlistCourseIds,
            ];

            foreach ($sections as $key => $section) {
                if (arrayCheck('ids', $section->contents)) {
                    if ($section->section == 'instructors') {
                        $instructors               = array_merge($instructors, $section->contents['ids']);
                        $data['instructors_'.$key] = $userRepository->findUsers(['role_id' => 2, 'ids' => $instructors], ['instructor']);
                    }
                    if ($section->section == 'subject') {
                        $subjects               = array_merge($subjects, $section->contents['ids']);
                        $data['subjects_'.$key] = $subjectRepository->activeSubject(['ids' => $subjects]);
                    }
                    if ($section->section == 'lesson_with_mentor') {
                        $lessons               = array_merge($lessons, $section->contents['ids']);
                        $data['lessons_'.$key] = $lessonRepository->activeLesson(['ids' => $lessons]);
                    }
                    if ($section->section == 'single_course') {
                        $courses               = array_merge($courses, $section->contents['ids']);
                        $data['courses_'.$key] = $courseRepository->findCourses($courses, ['category.language']);
                    }
                    if ($section->section == 'featured_course') {
                        $featured_courses               = array_merge($featured_courses, $section->contents['ids']);
                        $data['featured_courses_'.$key] = $courseRepository->findCourses($featured_courses, ['category.language']);
                    }
                }
                if ($section->section == 'blog_news') {
                    $data['blogs'] = $blogRepository->activeBlogs(['take' => 3]);
                }
                if ($section->section == 'success_story') {
                    $data['success_stories'] = $successStoriesRepository->activeStories();
                }
                if ($section->section == 'top_courses') {
                    $data['top_course_categories'] = $categoryRepository->activeCategories([
                        'take'       => 4,
                        'top_course' => 1,
                        'type'       => 'course',
                        'parent_id'  => 1,
                    ], ['activeCourses.category.language']);
                }

                if ($section->section == 'counter_section') {
                    $total_rating            = Rating::where('status', 1)->where('commentable_type', Course::class)->sum('rating');
                    $data['total_course']    = Course::where('status', 'approved')->count();
                    $data['total_students']  = $total_students;
                    $data['total_rating']    = $total_rating;
                    $data['total_satisfies'] = $total_students ? ($total_rating / ($total_students * 5) * 100) : 0;
                }

                if ($section->section == 'fun_fact') {
                    $data['total_videos'] = Lesson::where('lesson_type', 'video')->count();
                }
                $instructors = $subjects = $lessons = $courses = $featured_courses = [];
            }

            $data['testimonials'] = $testimonialRepository->activeTestimonials();
            $data['partners']     = $brandRepository->activeBrands();

            // dd($data);

            return view('frontend.home', $data);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function home2(
        UserRepository $userRepository,
        SubjectRepository $subjectRepository,
        LessonRepository $lessonRepository,
        CourseRepository $courseRepository,
        TestimonialRepository $testimonialRepository,
        SuccessStoryRepository $successStoriesRepository,
        CategoryRepository $categoryRepository,
        BlogRepository $blogRepository
    ): View|Factory|JsonResponse|Application {
        try {
            $sections             = HomeScreen::where('type', 'home_page')->where('version', 1)->get();

            $instructors          = $subjects = $lessons = $courses = $featured_courses = [];

            $data                 = [
                'sections' => $sections,
            ];

            foreach ($sections as $section) {
                if (arrayCheck('ids', $section->contents)) {
                    if ($section->section == 'instructors') {
                        $instructors         = array_merge($instructors, $section->contents['ids']);
                        $data['instructors'] = $userRepository->findUsers(['role_id' => 2, 'ids' => $instructors], ['instructor']);
                    }
                    if ($section->section == 'subject') {
                        $subjects         = array_merge($subjects, $section->contents['ids']);
                        $data['subjects'] = $subjectRepository->activeSubject(['ids' => $subjects]);
                    }
                    if ($section->section == 'lesson_with_mentor') {
                        $lessons         = array_merge($lessons, $section->contents['ids']);
                        $data['lessons'] = $lessonRepository->activeLesson(['ids' => $lessons]);
                    }
                    if ($section->section == 'single_course') {
                        $courses         = array_merge($courses, $section->contents['ids']);
                        $data['courses'] = $courseRepository->findCourses($courses, ['category.language']);
                    }
                    if ($section->section == 'featured_course') {
                        $featured_courses         = array_merge($featured_courses, $section->contents['ids']);
                        $data['featured_courses'] = $courseRepository->findCourses($featured_courses, ['category.language']);
                    }
                }
                if ($section->section == 'blog_news') {
                    $data['blogs'] = $blogRepository->activeBlogs(['take' => 3]);
                }
                if ($section->section == 'success_story') {
                    $data['success_stories'] = $successStoriesRepository->activeStories();
                }
                if ($section->section == 'top_courses') {
                    $data['top_course_categories'] = $categoryRepository->activeCategories([
                        'take'       => 4,
                        'top_course' => 1,
                        'type'       => 'course',
                    ], ['activeCourses.category.language']);
                }

                if ($section->section == 'counter_section') {
                    $total_rating              = Rating::where('status', 1)->where('commentable_type', Course::class)->sum('rating');
                    $total_students            = User::where('role_id', 3)->where('status', 1)->where('is_deleted', 0)->where('is_user_banned', 0)->count();
                    $data['total_course']      = Course::where('status', 1)->count();
                    $data['total_instructors'] = User::where('role_id', 2)->where('status', 1)->where('is_deleted', 0)->where('is_user_banned', 0)->count();
                    $data['total_students']    = $total_students;
                    $data['total_rating']      = $total_rating;
                    $data['total_satisfies']   = $total_rating / ($total_students * 5) * 100;
                }
            }

            $data['testimonials'] = $testimonialRepository->activeTestimonials();

            return view('frontend.home2', $data);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function home3(
        UserRepository $userRepository,
        SubjectRepository $subjectRepository,
        LessonRepository $lessonRepository,
        CourseRepository $courseRepository,
        TestimonialRepository $testimonialRepository,
        SuccessStoryRepository $successStoriesRepository,
        CategoryRepository $categoryRepository,
        BlogRepository $blogRepository
    ): View|Factory|JsonResponse|Application {
        try {
            $sections             = HomeScreen::where('type', 'home_page')->where('version', 1)->get();

            $instructors          = $subjects = $lessons = $courses = $featured_courses = [];

            $data                 = [
                'sections' => $sections,
            ];

            foreach ($sections as $section) {
                if (arrayCheck('ids', $section->contents)) {
                    if ($section->section == 'instructors') {
                        $instructors         = array_merge($instructors, $section->contents['ids']);
                        $data['instructors'] = $userRepository->findUsers(['role_id' => 2, 'ids' => $instructors], ['instructor']);
                    }
                    if ($section->section == 'subject') {
                        $subjects         = array_merge($subjects, $section->contents['ids']);
                        $data['subjects'] = $subjectRepository->activeSubject(['ids' => $subjects]);
                    }
                    if ($section->section == 'lesson_with_mentor') {
                        $lessons         = array_merge($lessons, $section->contents['ids']);
                        $data['lessons'] = $lessonRepository->activeLesson(['ids' => $lessons]);
                    }
                    if ($section->section == 'single_course') {
                        $courses         = array_merge($courses, $section->contents['ids']);
                        $data['courses'] = $courseRepository->findCourses($courses, ['category.language']);
                    }
                    if ($section->section == 'featured_course') {
                        $featured_courses         = array_merge($featured_courses, $section->contents['ids']);
                        $data['featured_courses'] = $courseRepository->findCourses($featured_courses, ['category.language']);
                    }
                }
                if ($section->section == 'blog_news') {
                    $data['blogs'] = $blogRepository->activeBlogs(['take' => 3]);
                }
                if ($section->section == 'success_story') {
                    $data['success_stories'] = $successStoriesRepository->activeStories();
                }
                if ($section->section == 'top_courses') {
                    $data['top_course_categories'] = $categoryRepository->activeCategories([
                        'take'       => 4,
                        'top_course' => 1,
                        'type'       => 'course',
                    ], ['activeCourses.category.language']);
                }

                if ($section->section == 'counter_section') {
                    $total_rating              = Rating::where('status', 1)->where('commentable_type', Course::class)->sum('rating');
                    $total_students            = User::where('role_id', 3)->where('status', 1)->where('is_deleted', 0)->where('is_user_banned', 0)->count();
                    $data['total_course']      = Course::where('status', 1)->count();
                    $data['total_instructors'] = User::where('role_id', 2)->where('status', 1)->where('is_deleted', 0)->where('is_user_banned', 0)->count();
                    $data['total_students']    = $total_students;
                    $data['total_rating']      = $total_rating;
                    $data['total_satisfies']   = $total_rating / ($total_students * 5) * 100;
                }
            }

            $data['testimonials'] = $testimonialRepository->activeTestimonials();

            return view('frontend.home3', $data);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function subscribe(Request $request): JsonResponse
    {
        $request->validate(
            [
                'email' => ['required', 'string', 'email', 'max:255', 'unique:subscribers'],
            ],
            [
                'email.unique' => __('email_already_subscribed'),
            ]
        );
        if ($request->dont_show_this) {
            session()->put('dont_show', $request->dont_show_this);
        }

        try {
            Subscriber::create($request->all());

            return response()->json(['success' => __('successfully_subscribed')]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function headerSearch(
        Request $request,
        CourseRepository $courseRepository,
        CategoryRepository $categoryRepository,
        UserRepository $userRepository,
        OrganizationRepository $organizationRepository,
        SubjectRepository $subjectRepository,
        LevelRepository $levelRepository,
        TagRepository $tagRepository
    ): JsonResponse {
        $request->validate([
            'q' => 'required',
        ]);

        try {
            $courses       = $courseRepository->activeCourses([
                'search'   => $request->q,
                'paginate' => 5,
            ]);

            $categories    = $categoryRepository->activeCategories([
                'q'          => $request->q,
                'parent_id'  => 1,
                'take'       => 10,
                'type'       => 'course',
                'top_course' => '1',
            ], ['language']);

            $instructors   = $userRepository->findUsers([
                'role_id' => 2,
                'q'       => $request->q,
                'status'  => 1,
                'take'    => 10,
            ], ['instructor']);

            $organizations = $organizationRepository->activeOrganization([
                'q'        => $request->q,
                'paginate' => 10,
            ]);

            $subjects      = $subjectRepository->activeSubject([
                'q'    => $request->q,
                'take' => setting('api_paginate'),
            ]);

            $tags          = $tagRepository->activeTags([
                'q'    => $request->q,
                'take' => setting('api_paginate'),
            ]);

            $levels        = $levelRepository->activeLevels([
                'q'    => $request->q,
                'take' => setting('api_paginate'),
            ]);

            $results       = [
                'courses'       => $courses,
                'categories'    => $categories,
                'instructors'   => $instructors,
                'organizations' => $organizations,
                'subjects'      => $subjects,
                'tags'          => $tags,
                'levels'        => $levels,
            ];

            $data          = [
                'html'    => view('frontend.header-search', $results)->render(),
                'success' => true,
            ];

            return response()->json($data);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function UpdateWebsiteSetting(Request $request, SettingRepository $setting): JsonResponse
    {
        if (config('app.demo_mode')) {
            $data = [
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ];

            return response()->json($data);
        }

        try {

            $setting->update($request);
            $response = [
                'status'  => 'success',
                'title'   => 'success',
                'message' => __('update_successful'),
            ];
            Toastr::success(__('update_successful'));

            return response()->json($response);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            Toastr::error($e->getMessage());
            $data = [
                'message' => __($e->getMessage()),
            ];

            return response()->json($data);
        }
    }

    public function page($link, PageRepository $pageRepository)
    {
        $page      = $pageRepository->findByLink($link);
        $lang      = $request->lang ?? app()->getLocale();
        $page_info = $pageRepository->getByLang($page->id, $lang);

        return view('frontend.page', compact('page_info'));
    }
    
      public function about_us()
    {

        return view('frontend.about');
    }

    public function business_policies()
    {

        return view('frontend.business-policies');
    }
    
    public function services_detailn()
    {

        return view('frontend.services-detailn');
    }
    
     public function contact_us()
    {

        return view('frontend.contact-us');
    }
    public function submitContactForm(Request $request)
    {
        if (config('app.demo_mode')) {
            return response()->json([
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ]);
        }

          $rules = [
            'name'    => 'required|string|max:255',
            'phone'   => 'required|numeric|min:0',
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ];
 
       

         if (setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret')) {
                $rules['recaptcha'] = 'required';
        }

         $validated = $request->validate($rules);
 
        try {
            $admins = User::where('user_type', 'admin')->get();

            $emailData = [
                'name'    => $validated['name'],
                'email'   => $validated['email'],
                'phone'   => $validated['phone'],
                'subject' => $validated['subject'],
                'user_message' => $validated['message'],
            ];

           // Send email to each admin
           foreach ($admins as $admin) {
                $adminEmail = $admin->email; 

                Mail::send('emails.contact-form.submit-form', $emailData, function ($message) use ($adminEmail) {
                    $message->to($adminEmail)
                            ->subject('New Contact Form Message');
                });
            }

            // Send confirmation email to the user
            $userEmail = $validated['email'];

            Mail::send('emails.contact-form.confirm-user', $emailData, function ($message) use ($userEmail) {
                $message->to($userEmail)
                        ->subject('Thanks for contacting Just My IQ');
            });

            \Toastr::success(__('Your message has been sent to our admin team.'));
            return redirect()->back();

        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            Log::error('Contact form email failed: ' . $e->getMessage());

            \Toastr::error(__('Something went wrong. Please try again later.'));
            return redirect()->back();
        }
    }

    
    public function privacy_policy()
    {

        return view('frontend.privacy-policy');
    }

    
    public function cancellation_and_refund_policy()
    {

        return view('frontend.cancellation-and-refund-policy');
    }

    public function terms_and_conditions()
    {

        return view('frontend.terms-and-conditions');
    }
}
