<?php
namespace App\Http\Controllers\Site;

use App\DataTables\UpcomeingExamDataTable;
use App\Http\Controllers\Controller;
use App\Models\UpcomingExam;
use App\Models\ExamFaq;
use App\Repositories\CountryRepository;
use App\Repositories\ExamCategoryRepository;
use App\Repositories\UpcomingExamRepository;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\UpcomingExamRequest;

class ExamController extends Controller
{

    public function examAllData(){
        $exams = UpcomingExam::latest()->paginate(10); // 12 items per page
    return view('frontend.exam.exam', compact('exams'));
    }

    
     public function examDetails($slug)
{
    $exam = UpcomingExam::where('seo_title', $slug)->with('faqs')->firstOrFail();
    return view('frontend.exam.show', compact('exam'));
}
}
