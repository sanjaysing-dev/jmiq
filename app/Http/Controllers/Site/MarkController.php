<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Classroom;
use App\Models\ClassSubject;
use App\Models\Mark;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Testattempts;

class MarkController extends Controller
{

 public function index()
    {
        checkModuleSubscription('Achieve 360 Full Package');
       $classIds = Mark::where('user_id', Auth::id())
                    ->pluck('classroom_id')
                    ->unique();

    $classes = Classroom::whereIn('id', $classIds)->get();
        return view('frontend.profile.archive360.index', compact('classes'));
    }

    public function create()
{
     checkModuleSubscription('Achieve 360 Full Package');
    $classes = Classroom::all();
    return view('frontend.profile.archive360.create', compact('classes'));
}

public function getSubjects($classroomId)
{
    return response()->json(ClassSubject::where('classroom_id', $classroomId)->get());
}


public function store(Request $request)
{
    $request->validate([
    'classroom_id' => 'required',
    'marks' => 'required|array|min:1',
    'marks.*.subject_id' => 'required',
    'marks.*.mark' => 'required|numeric|min:0|max:100',
]);

// Additional logic after validation
$errors = [];
$duplicateFound = false;

foreach ($request->marks as $markData) {
    $subjectId = $markData['subject_id'];

    $alreadyExists = Mark::where('user_id', auth()->id())
        ->where('classroom_id', $request->classroom_id)
        ->where('subject_id', $subjectId)
        ->exists();

    if ($alreadyExists) {
        $duplicateFound = true;
        break; // ❌ stop checking the rest once duplicate found
    }
}

if ($duplicateFound) {
    $className =  Classroom::find($request->classroom_id)?->name ?? 'this class';
    $errors['marks'] = ["You have already submitted marks for {$className}"];
}

if (!empty($errors)) {
    return redirect()->back()->withErrors($errors)->withInput();
}

        foreach ($request->marks as $markData) {
            Mark::create([
                'classroom_id' => $request->classroom_id,
                'subject_id' => $markData['subject_id'],
                'mark' => $markData['mark'],
                'user_id'=>Auth::id(),
            ]);
        }

        return redirect()->route('marks')->with('success', 'Marks submitted successfully!');
}

public function edit($classroomId)
{
     checkModuleSubscription('Achieve 360 Full Package');
    $classroom = Classroom::findOrFail($classroomId);
    $subjects = ClassSubject::where('classroom_id', $classroomId)->get();

    $marks = Mark::where('user_id', Auth::id())
                 ->where('classroom_id', $classroomId)
                 ->get()
                 ->keyBy('subject_id');

    return view('frontend.profile.archive360.edit', compact('classroom', 'subjects', 'marks'));
}

public function update(Request $request, $classroomId)
{
    // Validate input
    $request->validate([
        'marks' => 'required|array',
        'marks.*.subject_id' => 'required',
        'marks.*.mark' => 'required|numeric|min:0|max:100',
    ]);

    foreach ($request->marks as $data) {
        Mark::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'classroom_id' => $classroomId,
                'subject_id' => $data['subject_id'],
            ],
            ['mark' => $data['mark']]
        );
    }

    return redirect()->route('marks')->with('success', 'Marks updated successfully.');
}

public function destroy($classroomId)
{
     checkModuleSubscription('Achieve 360 Full Package');
    Mark::where('user_id', Auth::id())
        ->where('classroom_id', $classroomId)
        ->delete();

    return redirect()->route('marks')->with('success', 'Marks deleted for class.');
}

public function graphicReport(Request $request)
{
     checkModuleSubscription('Achieve 360 Full Package');
    $userId = auth()->id();
    $reportType = $request->input('report_type', 'class_report');

    $classroomId = $request->classroom_id;
    $subjectName = $request->subject_name;

    // Load for both types
    $classrooms = Classroom::orderByRaw("CAST(SUBSTRING_INDEX(name, ' ', -1) AS UNSIGNED)")->get();
    $subjects = ClassSubject::select('name')->distinct()->orderBy('name')->get();

    if ($reportType === 'test_report') {
        $attempts = DB::table('user_test_attempts as uta')
            ->join('tests', 'uta.test_id', '=', 'tests.id')
            ->join('courses', 'uta.course_id', '=', 'courses.id')
            ->where('uta.user_id', $userId)
            ->select('uta.test_id', 'tests.title as test_title', 'courses.title as course_title')
            ->get();

        $testIds = $attempts->pluck('test_id')->unique();

        // Fetch user answers
        $userAnswers = DB::table('user_answers')
            ->where('user_id', $userId)
            ->whereIn('test_id', $testIds)
            ->get();

        // Fetch questions with section_id
        $questions = DB::table('questions')
            ->whereIn('section_id', function ($query) use ($testIds) {
                $query->select('id')
                    ->from('testsections')
                    ->whereIn('test_id', $testIds);
            })
            ->get()
            ->keyBy('id');

        // Fetch section titles
        $sections = DB::table('testsections')
            ->whereIn('test_id', $testIds)
            ->get()
            ->keyBy('id');

        $scoreData = []; // [course][Test Title - Section Title] = score

        foreach ($attempts as $attempt) {
            $testId = $attempt->test_id;
            $testTitle = $attempt->test_title;
            $courseTitle = $attempt->course_title;

            // Filter questions and answers for this test
            $sectionsForTest = $sections->filter(fn($s) => $s->test_id == $testId);
            $answersForTest = $userAnswers->where('test_id', $testId);

            foreach ($sectionsForTest as $section) {
                $sectionId = $section->id;
                $sectionTitle = $section->title;

                $sectionQuestions = $questions->filter(fn($q) => $q->section_id == $sectionId);
                $totalQuestions = $sectionQuestions->count();

                $correct = 0;

                foreach ($sectionQuestions as $question) {
                    $answer = $answersForTest->firstWhere('question_id', $question->id);
                    if (!$answer) continue;

                    $userAnswer = trim(strtolower($answer->answer));
                    $correctAnswer = trim(strtolower($question->correct_answer));

                    if ($userAnswer === $correctAnswer) {
                        $correct++;
                    }
                }

                $score = $totalQuestions > 0 ? round(($correct / $totalQuestions) * 100, 2) : 0;
                $label = "{$testTitle} - {$sectionTitle}";
                $scoreData[$courseTitle][$label] = $score;
            }
        }

        // Generate chart data
        $labels = collect($scoreData)->flatMap(fn($tests) => array_keys($tests))->unique()->values()->all();

        $datasets = [];
        foreach ($scoreData as $courseTitle => $tests) {
            $datasets[] = [
                'label' => $courseTitle,
                'backgroundColor' => '#' . substr(md5($courseTitle), 0, 6),
                'data' => array_map(fn($label) => $tests[$label] ?? 0, $labels),
            ];
        }

        return view('frontend.profile.archive360.report', compact(
            'classrooms',
            'subjects',
            'labels',
            'datasets',
            'classroomId',
            'subjectName'
        ));
    }

    // --- Class/Subject Report (unchanged) ---
    $query = Mark::with(['classroom', 'subject'])->where('user_id', $userId);

    if ($classroomId) {
        $query->where('classroom_id', $classroomId);
    }

    if ($subjectName) {
        $query->whereHas('subject', function ($q) use ($subjectName) {
            $q->where('name', $subjectName);
        });
    }

    $marks = $query->get();

    // Group data by class → subject → mark
    $grouped = [];
    foreach ($marks as $mark) {
        $class = $mark->classroom->name ?? 'Unknown';
        $subject = $mark->subject->name ?? 'Unknown';
        $grouped[$class][$subject] = $mark->mark;
    }

    $extractClassNumber = fn($name) => (int) filter_var($name, FILTER_SANITIZE_NUMBER_INT);
    $labels = array_keys($grouped);
    usort($labels, fn($a, $b) => $extractClassNumber($a) <=> $extractClassNumber($b));

    $allSubjects = collect($grouped)->flatMap(fn($subjects) => array_keys($subjects))->unique()->sort()->values()->all();

    $colors = [
    '#3498db', // blue
    '#e67e22', // orange
    '#9b59b6', // purple
    '#1abc9c', // teal
    '#f39c12', // yellow
    '#c0392b', // red
    '#2ecc71', // green
    '#e74c3c', // bright red
    '#8e44ad', // deep purple
    '#16a085', // dark teal
    '#2980b9', // dark blue
    '#d35400', // dark orange
    '#27ae60', // emerald
    '#f1c40f', // bright yellow
    '#7f8c8d', // gray
    '#34495e', // navy
    '#95a5a6', // light gray
    '#ff6b6b', // coral red
    '#6c5ce7', // indigo
    '#00cec9'  // aqua
];

    $datasets = [];
    $i = 0;

    foreach ($allSubjects as $subject) {
        $datasets[] = [
            'label' => $subject,
            'backgroundColor' => $colors[$i % count($colors)],
            'data' => array_map(function ($class) use ($grouped, $subject) {
                return $grouped[$class][$subject] ?? 0;
            }, $labels),
        ];
        $i++;
    }

    // GPA per class
    $gpaByClass = [];
    foreach ($marks->groupBy('classroom.name') as $class => $group) {
        $gpaByClass[$class] = round($group->avg('mark'), 2);
    }

    uksort($gpaByClass, fn($a, $b) => $extractClassNumber($a) <=> $extractClassNumber($b));
    $overallGpa = $marks->avg('mark');

    return view('frontend.profile.archive360.report', compact(
        'classrooms',
        'subjects',
        'labels',
        'datasets',
        'gpaByClass',
        'overallGpa',
        'classroomId',
        'subjectName'
    ));
}

public function tabindex(Request $request){

 return view('frontend.profile.archive360.achive360');   
}

public function newReport(Request $request){
     checkModuleSubscription('Achieve 360 Full Package');
    $userId = auth()->id();
    $reportType = $request->input('report_type', 'class_report');

    $askExpertData=\App\Models\AskExpertUser::where('user_id', $userId)->first();

     $testTimelineData = \App\Models\Testresultanswers::select(
            'month_year',
            \DB::raw('AVG(average_score) as avg_score')
        )
        ->whereHas('achievestudent', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->groupBy('month_year')
        ->orderByRaw('STR_TO_DATE(month_year, "%b %Y") ASC')
        ->get();

    // ✅ Latest month (for header)
    $latestMonthData = $testTimelineData->last();
    $upcomingTarget = $latestMonthData->month_year ?? '';

     $testTimelineDataSingle = \App\Models\Testresultanswers::select(
        'month_year',
        \DB::raw('AVG(average_score) as avg_score')
    )
    ->whereHas('achievestudent', function ($q) use ($userId) {
        $q->where('user_id', $userId);
    })
    ->groupBy('month_year')
    ->orderByRaw('STR_TO_DATE(month_year, "%b %Y") DESC')
    ->take(1)
    ->first();
    

 $student  = \App\Models\AchieveStudent::where('user_id', $userId)
            ->orderByRaw('STR_TO_DATE(month_year, "%b %Y") DESC')
            ->first();


    $classroomId = $request->classroom_id;
    $subjectName = $request->subject_name;

    // Load for both types
    $classrooms = Classroom::orderByRaw("CAST(SUBSTRING_INDEX(name, ' ', -1) AS UNSIGNED)")->get();
    $subjects = ClassSubject::select('name')->distinct()->orderBy('name')->get();

    if ($reportType === 'test_report') {
        $attempts = DB::table('user_test_attempts as uta')
            ->join('tests', 'uta.test_id', '=', 'tests.id')
            ->join('courses', 'uta.course_id', '=', 'courses.id')
            ->where('uta.user_id', $userId)
            ->select('uta.test_id', 'tests.title as test_title', 'courses.title as course_title')
            ->get();

        $testIds = $attempts->pluck('test_id')->unique();

        // Fetch user answers
        $userAnswers = DB::table('user_answers')
            ->where('user_id', $userId)
            ->whereIn('test_id', $testIds)
            ->get();

        // Fetch questions with section_id
        $questions = DB::table('questions')
            ->whereIn('section_id', function ($query) use ($testIds) {
                $query->select('id')
                    ->from('testsections')
                    ->whereIn('test_id', $testIds);
            })
            ->get()
            ->keyBy('id');

        // Fetch section titles
        $sections = DB::table('testsections')
            ->whereIn('test_id', $testIds)
            ->get()
            ->keyBy('id');

        $scoreData = []; // [course][Test Title - Section Title] = score

        foreach ($attempts as $attempt) {
            $testId = $attempt->test_id;
            $testTitle = $attempt->test_title;
            $courseTitle = $attempt->course_title;

            // Filter questions and answers for this test
            $sectionsForTest = $sections->filter(fn($s) => $s->test_id == $testId);
            $answersForTest = $userAnswers->where('test_id', $testId);

            foreach ($sectionsForTest as $section) {
                $sectionId = $section->id;
                $sectionTitle = $section->title;

                $sectionQuestions = $questions->filter(fn($q) => $q->section_id == $sectionId);
                $totalQuestions = $sectionQuestions->count();

                $correct = 0;

                foreach ($sectionQuestions as $question) {
                    $answer = $answersForTest->firstWhere('question_id', $question->id);
                    if (!$answer) continue;

                    $userAnswer = trim(strtolower($answer->answer));
                    $correctAnswer = trim(strtolower($question->correct_answer));

                    if ($userAnswer === $correctAnswer) {
                        $correct++;
                    }
                }

                $score = $totalQuestions > 0 ? round(($correct / $totalQuestions) * 100, 2) : 0;
                $label = "{$testTitle} - {$sectionTitle}";
                $scoreData[$courseTitle][$label] = $score;
            }
        }

        // Generate chart data
        $labels = collect($scoreData)->flatMap(fn($tests) => array_keys($tests))->unique()->values()->all();

        $datasets = [];
        foreach ($scoreData as $courseTitle => $tests) {
            $datasets[] = [
                'label' => $courseTitle,
                'backgroundColor' => '#' . substr(md5($courseTitle), 0, 6),
                'data' => array_map(fn($label) => $tests[$label] ?? 0, $labels),
            ];
        }

        return view('frontend.new-grapic-report.new-graphic-report', compact(
            'classrooms',
            'subjects',
            'labels',
            'datasets',
            'classroomId',
            'subjectName',
            'student',
              'testTimelineData',
              'upcomingTarget',
              'testTimelineDataSingle',
              'askExpertData'
        ));
    }

    // --- Class/Subject Report (unchanged) ---
    $query = Mark::with(['classroom', 'subject'])->where('user_id', $userId);

    if ($classroomId) {
        $query->where('classroom_id', $classroomId);
    }

    if ($subjectName) {
        $query->whereHas('subject', function ($q) use ($subjectName) {
            $q->where('name', $subjectName);
        });
    }

    $marks = $query->get();

    // Group data by class → subject → mark
    $grouped = [];
    foreach ($marks as $mark) {
        $class = $mark->classroom->name ?? 'Unknown';
        $subject = $mark->subject->name ?? 'Unknown';
        $grouped[$class][$subject] = $mark->mark;
    }

    $extractClassNumber = fn($name) => (int) filter_var($name, FILTER_SANITIZE_NUMBER_INT);
    $labels = array_keys($grouped);
    usort($labels, fn($a, $b) => $extractClassNumber($a) <=> $extractClassNumber($b));

    $allSubjects = collect($grouped)->flatMap(fn($subjects) => array_keys($subjects))->unique()->sort()->values()->all();

    $colors = [
    '#3498db', // blue
    '#e67e22', // orange
    '#9b59b6', // purple
    '#1abc9c', // teal
    '#f39c12', // yellow
    '#c0392b', // red
    '#2ecc71', // green
    '#e74c3c', // bright red
    '#8e44ad', // deep purple
    '#16a085', // dark teal
    '#2980b9', // dark blue
    '#d35400', // dark orange
    '#27ae60', // emerald
    '#f1c40f', // bright yellow
    '#7f8c8d', // gray
    '#34495e', // navy
    '#95a5a6', // light gray
    '#ff6b6b', // coral red
    '#6c5ce7', // indigo
    '#00cec9'  // aqua
];

    $datasets = [];
    $i = 0;

    foreach ($allSubjects as $subject) {
        $datasets[] = [
            'label' => $subject,
            'backgroundColor' => $colors[$i % count($colors)],
            'data' => array_map(function ($class) use ($grouped, $subject) {
                return $grouped[$class][$subject] ?? 0;
            }, $labels),
        ];
        $i++;
    }

    // GPA per class
    $gpaByClass = [];
    foreach ($marks->groupBy('classroom.name') as $class => $group) {
        $gpaByClass[$class] = round($group->avg('mark'), 2);
    }

    uksort($gpaByClass, fn($a, $b) => $extractClassNumber($a) <=> $extractClassNumber($b));
    $overallGpa = $marks->avg('mark');

    return view('frontend.new-grapic-report.new-graphic-report', compact(
        'classrooms',
        'subjects',
        'labels',
        'datasets',
        'gpaByClass',
        'overallGpa',
        'classroomId',
        'subjectName',
        'student',
         'testTimelineData',
        'upcomingTarget',
        'testTimelineDataSingle',
         'askExpertData',
    ));
   
}

public function digitalReport(){
    return view('frontend.new-grapic-report.new-graphic-report-page2');
}

public function digitalFinalReports(){
    return view('frontend.new-grapic-report.new-graphic-report-page3');
}

public function digitalFinalReport(Request $request)
{
    $userId = auth()->id();
    $monthYear = $request->query('month_year', now()->format('M Y'));

    $results = \App\Models\Testresultanswers::whereHas('achievestudent', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->where('month_year', $monthYear)
        ->with(['categoryTest.categoryData'])
        ->get();

    if ($results->isEmpty()) {
        return view('frontend.new-grapic-report.new-graphic-report-page3', [
            'focusData' => [],
            'monthYear' => $monthYear,
            'message' => 'No test data available for this month.'
        ]);
    }

    $focusGroups = [
        'Study' => ['subject'],
        'Sports' => ['sport'],
        'Extra activities' => ['hobby'],
        'Languages' => ['language'],
        'Other' => ['career', 'learningmodes']
    ];

    $focusData = [];

    foreach ($focusGroups as $label => $types) {
        $filtered = $results->filter(function ($r) use ($types) {
            return in_array(optional($r->categoryTest->categoryData)->type, $types);
        });

        $avg = $filtered->count() > 0 ? round($filtered->avg('average_score'), 1) : 0;
        $focusData[$label] = $avg;
    }

    $total = array_sum($focusData);
    if ($total > 0) {
        foreach ($focusData as &$v) {
            $v = round(($v / $total) * 100, 1);
        }
    }

    return view('frontend.new-grapic-report.new-graphic-report-page3', compact('focusData', 'monthYear'));
}

}