<?php

namespace App\Http\Controllers\Site;

use App\Repositories\SectionRepository;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\NotificationBadge;
use Illuminate\Support\Facades\Auth;
use App\Models\UpcomingupdateModel;


class UpcomingupdatesController extends Controller
{
    
    protected $section;

    public function __construct(SectionRepository $section)
    {
        $this->section = $section;
    }

    public function show($id)
    {
    $section_detail = UpcomingupdateModel::find($id);
        NotificationBadge::firstOrCreate([
            'user_id'     => Auth::id(),
            'module_name' => 'upcoming-updates',
            'module_id'   => $id
        ]);
        $badgeCount = NotificationBadge::where('user_id', Auth::id())
                    ->where('module_name', 'upcoming-updates') // or whatever module
                    ->count();
        if (!$section_detail) {
            abort(404, 'Section not found.');
        }

        return view('frontend.upcoming-updates.upcomingdata', compact('section_detail'));
     
    }

    public function download($id)
    {
        $lesson = Lesson::where("status", 1)->find($id);

        if (!$lesson || !is_array($lesson->source_data)) {
            abort(404, 'Lesson or file not found.');
        }

        $last = '';
        foreach ($lesson->source_data as $file) {
            $parts = explode('/', $file);
            $last = end($parts); // get last file name
        }

        $filename = basename($last);
        $path = public_path('files/' . $filename); // Make sure this path is correct

        if (!empty($filename) && file_exists($path)) {
            return response()->download($path);
        }

        abort(404, 'File not found.');
    }

     public function upcomingDatashow($id)
    {
       $section_detail = $this->section->find($id);
        $lessons = $section_detail->lessons;
        $quizes = $section_detail->quizzes;

        return view('frontend.upcoming-updates.index', compact('section_detail', 'lessons', 'quizes'));
    }

}
