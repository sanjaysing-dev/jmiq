<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Resources\SectionResource;
use App\Models\Course;
use App\Models\HomeScreen;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\Book;
use App\Models\User;
use App\Models\Test;
use App\Models\Wishlist;
use App\Models\Meeting;
use App\Models\SubscriptionModule;
use App\Models\Lecture;
use App\Models\PreRecordedLecture;
use App\Models\LectureSubscription;
use App\Repositories\CategoryRepository;
use App\Repositories\CourseRepository;
use App\Repositories\LessonRepository;
use App\Repositories\LevelRepository;
use App\Repositories\QuizRepository;
use App\Repositories\ResourceRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\SubjectRepository;
use App\Repositories\UserRepository;
use App\Repositories\BookRepository;
use App\Traits\PaymentTrait;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Matrix\Exception;

class ArchieveTabController extends Controller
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

    public function index(){
        
        return view('frontend.archieve_tab.archieve_360_tab');
    }

}
