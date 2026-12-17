<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Meeting;
use App\Models\NotificationBadge;
use App\Models\PreRecordedLecture;
use App\Models\Test;
use App\Models\User;
use App\Models\Wishlist;
use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\CourseRepository;
use App\Repositories\UserRepository;
use App\Traits\PaymentTrait;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseTabController extends Controller
{
    use PaymentTrait;

    protected $course;

    protected $book;

    protected $user;

    public function __construct(CourseRepository $course, BookRepository $book, UserRepository $user, CategoryRepository $categoryRepository)
    {
        $this->course       = $course;
        $this->book         = $book;
        $this->user         = $user;
        $this->catRepositry = $categoryRepository;
    }

    public function index($slug = "")
{
    $user                 = auth()->user();
    $course               = $this->course->findBySlug($slug);
    $courseDetail         = $this->course->findBySlug($slug)->toArray();
    $purchasedCourseIds[] = ($courseDetail['id']) ?? '';
    $course_section       = $this->course->find($courseDetail['id']);
    $courseByslug         = $this->course->findBySlug($slug);

    // Pre-recorded lectures
    $lectures = PreRecordedLecture::with('course')
        ->whereIn('course_id', $purchasedCourseIds)
        ->paginate(10);

    $courses          = Course::whereIn('id', $purchasedCourseIds)->get();
    $purchased_course = $this->course->activeCourses([
        'my_course' => 1,
        'user_id'   => Auth::user()->id,
        'paginate'  => 6,
    ]);

    $courceId         = $purchasedCourseIds;
    $notpuchaseCourse = $this->course->notbuyCource([$courceId]);

    $categories = $this->catRepositry->activeCategories([
        'parent_id'  => 1,
        'take'       => 10,
        'type'       => 'course',
        'top_course' => '1',
    ], ['language']);

    $ids     = collect($courceId)->flatten()->toArray();
    $user_id = Auth::user()->id;

    // ================= Upcoming Lectures =================
       $now = Carbon::now();
    $upcoming_Lectures = Lecture::with('course')
    ->whereIn('course_id', $ids)
    ->where(function ($q) use ($now) {
        $q->whereNull('end_date')
          ->where('scheduled_at', '>=', $now->subHour()) // handle default +1h case
          ->orWhere('end_date', '>=', $now);
    })
    ->paginate(10);
    $upcoming_Lectures->getCollection()->transform(function ($lecture) use ($now) {
        $start = Carbon::parse($lecture->scheduled_at);
        $end   = !empty($lecture->end_date)
            ? Carbon::parse($lecture->end_date)
            : $start->copy()->addHour();

        if ($now->greaterThan($end)) {
            $lecture->status = 'expired';
        } elseif ($now->between($start, $end)) {
            $lecture->status = 'ongoing';
        } else {
            $lecture->status = 'upcoming';
        }
        return $lecture;
    });

    // ================= Tests =================
    $testdata = Test::with(['cdata', 'sections.questions'])
        ->withSum('sections', 'duration')
        ->whereIn('course_id', $ids)
        ->where('audience', Auth::user()->education)
        ->whereHas('sections.questions')
        ->where(function ($q) {
            $now = Carbon::now();
            $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
        })
        ->paginate(10);

    // ================= Badge Counts =================

    // Upcoming lectures badge
    $usr_read_count_upcoming_lectures = NotificationBadge::where([
        'user_id'     => $user_id,
        'module_name' => 'upcoming-lecture',
    ])->whereIn('module_id', $upcoming_Lectures->pluck('id'))->count();

    $upcoming_update_badge_ulectures = $upcoming_Lectures->count() - $usr_read_count_upcoming_lectures;

    // Pre-recorded lectures badge
    $usr_read_count_upcoming_pletures = NotificationBadge::where([
        'user_id'     => $user_id,
        'module_name' => 'pre-record-lectures',
    ])->whereIn('module_id', $lectures->pluck('id'))->count();

    $upcoming_pletures_badge = $lectures->count() - $usr_read_count_upcoming_pletures;

    // Assigned test badge
    $usr_read_count_atest = NotificationBadge::where([
        'user_id'     => $user_id,
        'module_name' => 'assignes-test',
    ])->whereIn('module_id', $testdata->pluck('id'))->count();

    $upcoming_atest_badge = $testdata->count() - $usr_read_count_atest;

    // Upcoming updates badge
    $usr_read_count_upcoming_update = NotificationBadge::where([
        'user_id'     => $user_id,
        'module_name' => 'upcoming-updates',
    ])->whereIn('module_id', $course_section->upcomingUpdates->pluck('id'))->count();

    $upcoming_update_badge = $course_section->upcomingUpdates->count() - $usr_read_count_upcoming_update;

    // ================= Data Return =================
    $data = [
        'purchased_course'                => $courseByslug,
        'purchased_courseData'            => $purchased_course,
        'lectures'                        => $lectures,
        'upcoming_Lectures'               => $upcoming_Lectures,
        'sections'                        => $course_section->upcomingUpdates,
        'upcomingsections'                => $course_section->sections,
        'courses'                         => $courses,
        'course'                          => $course,
        'notpuchaseCourse'                => $notpuchaseCourse,
        'categories'                      => $categories,
        'tests'                           => $testdata,
        'purchased_book'                  => 0,
        'course_wishlist'                 => Wishlist::where('user_id', auth()->id())->where('wishable_type', Course::class)->count(),
        'book_wishlist'                   => addon_is_activated('book_store') ? Wishlist::where('user_id', auth()->id())->where('wishable_type', Book::class)->count() : 0,
        'assignment'                      => 0,
        'balance'                         => auth()->user()->balance,
        'slug'                            => $slug,
        'upcoming_update_badge'           => $upcoming_update_badge,
        'upcoming_pletures_badge'         => $upcoming_pletures_badge,
        'upcoming_update_badge_ulectures' => $upcoming_update_badge_ulectures,
        'upcoming_atest_badge'            => $upcoming_atest_badge,
        'total_meeting'                   => Meeting::whereJsonContains('invitation_ids', (string) auth()->id())->count(),
    ];

    return view('frontend.course_tab.course_tab', $data);
}


           public function showtestlist($slug = "")
    {
        $user                 = auth()->user();
        $course               = $this->course->findBySlug($slug);
        $courseDetail         = $this->course->findBySlug($slug)->toArray();
        $purchasedCourseIds[] = ($courseDetail['id']) ?? '';
        $course_section       = $this->course->find($courseDetail['id']);
        $courseByslug         = $this->course->findBySlug($slug);
        $lectures             = PreRecordedLecture::with('course')
            ->whereIn('course_id', $purchasedCourseIds)
            ->paginate(10);
        $courses          = Course::whereIn('id', $purchasedCourseIds)->get();
        $purchased_course = $this->course->activeCourses([
            'my_course' => 1,
            'user_id'   => Auth::user()->id,
            'paginate'  => 6,
        ]);
        $courceId         = $purchasedCourseIds;
        $notpuchaseCourse = $this->course->notbuyCource([
            $courceId,
        ]);
        $categories = $this->catRepositry->activeCategories([
            'parent_id'  => 1,
            'take'       => 10,
            'type'       => 'course',
            'top_course' => '1',
        ], ['language']);
        $ids                            = collect($courceId)->flatten()->toArray();
        $user_id                        = Auth::user()->id;
        $usr_read_count_upcoming_update = NotificationBadge::where(['user_id' => $user_id, 'module_name' => 'upcoming-updates'])->count();
        $upcoming_Lectures              = Lecture::with('course')
            ->whereIn('course_id', $ids)
            ->paginate(10);
        $now = Carbon::now();
        $upcoming_Lectures->getCollection()->transform(function ($lecture) use ($now) {
            $start = Carbon::parse($lecture->scheduled_at);
            $end   = ! empty($lecture->end_date)
            ? Carbon::parse($lecture->end_date)
            : $start->copy()->addHour();
            if ($now->greaterThan($end)) {
                $lecture->status = 'expired';
            } elseif ($now->between($start, $end)) {
                $lecture->status = 'ongoing';
            } else {
                $lecture->status = 'upcoming';
            }
            return $lecture;
        });


        $testdata = Test::with(['cdata', 'sections.questions'])
            ->where('course_id', $ids)
            ->where('audience', Auth::user()->education)
            ->whereHas('sections.questions')
            
            ->where(function ($q) {
                $now = Carbon::now();
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->paginate(10);

        $user_id                          = Auth::user()->id;
     
        $data                 = [
            'purchased_course'                => $courseByslug,
            'purchased_courseData'            => $purchased_course,
            'lectures'                        => $lectures,
            'upcoming_Lectures'               => $upcoming_Lectures,
            'sections'                        => $course_section->upcomingUpdates,
            'upcomingsections'                => $course_section->sections,
            'courses'                         => $courses,
            'course'                          => $course,
            'notpuchaseCourse'                => $notpuchaseCourse,
            'categories'                      => $categories,
            'tests'                           => $testdata,
            'purchased_book'                  => 0,
            'course_wishlist'                 => Wishlist::where('user_id', auth()->id())->where('wishable_type', Course::class)->count(),
            'book_wishlist'                   => addon_is_activated('book_store') ? Wishlist::where('user_id', auth()->id())->where('wishable_type', Book::class)->count() : 0,
            'assignment'                      => 0,
            'balance'                         => auth()->user()->balance,
            
        ];
        return view('frontend.profile.testlist', $data);
    }


    public function updateBadges(Request $request)
    {

        $post     = $request->all();
        $isupdate = NotificationBadge::firstOrCreate([
            'user_id'     => ($post['user_id']) ?? '',
            'module_name' => ($post['module_name']) ?? '',
            'module_id'   => ($post['module_id']),
        ]);

        if ($isupdate) {

            return response()->json(
                ['success' => true,
                    'msg'      => 'updated successfully.',
                ]
            );
        }

    }

}
