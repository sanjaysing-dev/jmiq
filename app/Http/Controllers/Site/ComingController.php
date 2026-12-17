<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AchieveStudent;
use App\Models\CategoryAllTest;
use App\Models\CategoryTest;
use App\Models\Testresultanswers;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Auth;
use Carbon\Carbon;
use App\Models\Course;
use App\Models\Test;

class ComingController extends Controller
{
    
    public function comingSoon(){
        return view('frontend.profile.comingsoon');
    }
    public function expertadvice(){
        return view('frontend.profile.comingsoon');
    }

 public function mathematicalability()
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $testModel = Test::whereHas('sections', function ($q) {
            $q->where('title', 'mathematical-ability');
        })->first();

        if (! $testModel) {
            return view('frontend.achieve_student.chardatashow', [
                'test' => null,
                'focusData' => null,
                'message' => 'No test found containing mathematical ability section.',
            ]);
        }

        $focusData = $this->getFocusDataForSection($testModel->id, 'mathematical-ability', $user);

        return view('frontend.achieve_student.chardatashow', [
            'test' => $focusData['test'] ?? null,
            'focusData' => $focusData['focusData'] ?? null,
            'monthYear' => now()->format('F Y'),
        ]);
    }

    public function languagemastery()
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $testModel = Test::whereHas('sections', function ($q) {
            $q->where('title', 'language-mastery');
        })->first();

        if (! $testModel) {
            return view('frontend.achieve_student.chardatashow', [
                'test' => null,
                'focusData' => null,
                'message' => 'No test found containing language mastery section.',
            ]);
        }

        $focusData = $this->getFocusDataForSection($testModel->id, 'language-mastery', $user);

        return view('frontend.achieve_student.chardatashow', [
            'test' => $focusData['test'] ?? null,
            'focusData' => $focusData['focusData'] ?? null,
            'monthYear' => now()->format('F Y'),
        ]);
    }

    public function problemsolvingability()
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $testModel = Test::whereHas('sections', function ($q) {
            $q->where('title', 'problem-solving-ability');
        })->first();

        if (! $testModel) {
            return view('frontend.achieve_student.chardatashow', [
                'test' => null,
                'focusData' => null,
                'message' => 'No test found containing problem-solving ability section.',
            ]);
        }

        $focusData = $this->getFocusDataForSection($testModel->id, 'problem-solving-ability', $user);

        return view('frontend.achieve_student.chardatashow', [
            'test' => $focusData['test'] ?? null,
            'focusData' => $focusData['focusData'] ?? null,
            'monthYear' => now()->format('F Y'),
        ]);
    }

    public function iqLevel()
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $testModel = Test::whereHas('sections', function ($q) {
            $q->where('title','iqlevel');
        })->first();

        if (! $testModel) {
            return view('frontend.achieve_student.chardatashow', [
                'test' => null,
                'focusData' => null,
                'message' => 'No test found containing IQ level section.',
            ]);
        }

        $focusData = $this->getFocusDataForSection($testModel->id, 'iqlevel', $user);

        return view('frontend.achieve_student.chardatashow', [
            'test' => $focusData['test'] ?? null,
            'focusData' => $focusData['focusData'] ?? null,
            'monthYear' => now()->format('F Y'),
        ]);
    }

    public function futureReady()
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $testModel = Test::whereHas('sections', function ($q) {
            $q->where('title','future-ready');
        })->first();

        if (! $testModel) {
            return view('frontend.achieve_student.chardatashow', [
                'test' => null,
                'focusData' => null,
                'message' => 'No test found containing future-ready section.',
            ]);
        }

        $focusData = $this->getFocusDataForSection($testModel->id, 'future-ready', $user);

        return view('frontend.achieve_student.chardatashow', [
            'test' => $focusData['test'] ?? null,
            'focusData' => $focusData['focusData'] ?? null,
            'monthYear' => now()->format('F Y'),
        ]);
    }

    private function getFocusDataForSection(int $testId, string $sectionTitleLike, $user): array
    {
        $test = Test::with([
            'sections' => function ($s) use ($sectionTitleLike) {
                $s->where('title', $sectionTitleLike);
            },
            'sections.questions' => function ($q) use ($user) {
                $q->with(['userAnswer' => function ($ua) use ($user) {
                    $ua->where('user_id', $user->id)->orderBy('created_at', 'desc');
                }]);
            }
        ])->findOrFail($testId);

        $targetSection = $test->sections->first();

        if (! $targetSection) {
            return ['test' => $test, 'focusData' => null];
        }

        $correct = 0;
        $incorrect = 0;
        $notAnswered = 0;

        foreach ($targetSection->questions as $question) {
            $ua = null;
            if ($question->relationLoaded('userAnswer')) {
                $uaColl = $question->userAnswer;
                if ($uaColl instanceof \Illuminate\Support\Collection) {
                    $ua = $uaColl->first();
                } else {
                    $ua = $uaColl;
                }
            }

            $rawAnswer = $ua?->answer ?? null;

            if (is_null($rawAnswer) || $rawAnswer === '') {
                $notAnswered++;
                continue;
            }

            $normalized = null;

            if (is_string($rawAnswer)) {
                $try = json_decode($rawAnswer, true);
                if (json_last_error() === JSON_ERROR_NONE && $try !== null) {
                    if (is_array($try)) {
                        $first = null;
                        foreach ($try as $v) {
                            if ($v !== null && $v !== '') {
                                $first = $v;
                                break;
                            }
                        }
                        $normalized = $first;
                    } else {
                        $normalized = $try;
                    }
                } else {
                    $normalized = $rawAnswer;
                }
            } else {
                $normalized = $rawAnswer;
            }

            if (is_string($normalized)) {
                $normalized = trim($normalized);
                if ($normalized === '') {
                    $notAnswered++;
                    continue;
                }
            }

            $correctAnswerRaw = $question->correct_answer;
            $correctNormalized = null;

            if (is_string($correctAnswerRaw)) {
                $try2 = json_decode($correctAnswerRaw, true);
                if (json_last_error() === JSON_ERROR_NONE && $try2 !== null) {
                    if (is_array($try2)) {
                        $first = null;
                        foreach ($try2 as $v) {
                            if ($v !== null && $v !== '') {
                                $first = $v;
                                break;
                            }
                        }
                        $correctNormalized = $first;
                    } else {
                        $correctNormalized = $try2;
                    }
                } else {
                    $correctNormalized = trim($correctAnswerRaw);
                }
            } else {
                $correctNormalized = $correctAnswerRaw;
            }

            $isCorrect = false;
            if (is_numeric($normalized) && is_numeric($correctNormalized)) {
                $isCorrect = ((int)$normalized === (int)$correctNormalized);
            } else {
                $isCorrect = (strtolower((string)$normalized) === strtolower((string)$correctNormalized));
            }

            if ($isCorrect) {
                $correct++;
            } else {
                $incorrect++;
            }
        }

        $total = $correct + $incorrect + $notAnswered;

        $percent = $total > 0 ? [
            'Correct' => round(($correct / $total) * 100, 1),
            'Incorrect' => round(($incorrect / $total) * 100, 1),
            'Not Answered' => round(($notAnswered / $total) * 100, 1),
        ] : ['Correct' => 0, 'Incorrect' => 0, 'Not Answered' => 0];

        $focusData = [
            'section_id' => $targetSection->id,
            'section_title' => $targetSection->title,
            'counts' => [
                'Correct' => $correct,
                'Incorrect' => $incorrect,
                'Not Answered' => $notAnswered,
            ],
            'percent' => $percent,
            'total' => $total,
        ];

        return ['test' => $test, 'focusData' => $focusData];
    }

    public function globalRank(){
        return view('frontend.profile.comingsoon');
    }

public function monthlyTest()
{
    checkModuleSubscription('Achieve 360 Full Package');
    $userId = auth()->id();

    // ✅ Fetch all achievement months for this user
    $studentMonths = AchieveStudent::where('user_id', $userId)
        ->whereNotNull('month_year')
        ->get();

    $incompleteMonths = collect();

    foreach ($studentMonths as $student) {
        $monthYear = $student->month_year;

        // Convert JSON fields to arrays
        $favoriteSubjects = (array) $student->interested_subject;
        $hobbies = (array) $student->hobbies;
        $favoriteSports = (array) $student->favorite_sport;
        $knownLanguages = (array) $student->known_languages;
        $careerTargets = (array) $student->career_target;
        $learningModes = (array) $student->learning_modes;

        // Merge interests
        $interests = array_filter(Arr::flatten(array_merge(
            $favoriteSubjects,
            $hobbies,
            $favoriteSports,
            $knownLanguages,
            $careerTargets,
            $learningModes
        )));

        // ✅ Get all test categories this student should take for this month
        $matchingCategories = CategoryAllTest::whereIn('name', $interests)->pluck('id');

        // ✅ Count total available tests for this month
        $totalTests = CategoryTest::whereIn('category', $matchingCategories)->count();

        // ✅ Count how many already submitted
        $completedTests = Testresultanswers::where('achievestudent_id', $student->id)
            ->where('month_year', $monthYear)
            ->distinct('category_test_id')
            ->count('category_test_id');

        // ✅ Include month only if there are still pending tests
        if ($completedTests < $totalTests && $totalTests > 0) {
            $incompleteMonths->push($monthYear);
        }
    }

    // ✅ Sort months descending by date
    $availableMonths = $incompleteMonths
        ->unique()
        ->sortByDesc(function ($m) {
            try {
                return Carbon::createFromFormat('M Y', $m);
            } catch (\Exception $e) {
                return null;
            }
        })
        ->values();

    return view('frontend.achieve_student.selectmonth', compact('availableMonths'));
}

   
   public function selectMonthBeforeTest(Request $request)
{
    checkModuleSubscription('Achieve 360 Full Package');
    $monthYear = $request->input('month_year') ?? now()->format('M Y');
    $userId = auth()->id();

     $student = AchieveStudent::where('user_id', $userId)
        ->where('month_year', $monthYear)
        ->first();

   if (!$student) {
    return redirect()
        ->route('achieve.student.history')
        ->with('error', '⚠️ Please fill out your achievement form first before attempting the test.');
}


    // Convert JSON fields to arrays
    $favoriteSubjects = (array) $student->interested_subject;
    $hobbies = (array) $student->hobbies;
    $favoriteSports = (array) $student->favorite_sport;
    $favoriteknownlanguages = (array) $student->known_languages;
    $favoritecareertarget = (array) $student->career_traget;
     $favoritelearningmodes = (array) $student->learning_modes;

    // ✅ Merge all interests into one flat array
    $interests = array_merge($favoriteSubjects, $hobbies, $favoriteSports,$favoriteknownlanguages,$favoritecareertarget,$favoritelearningmodes);

    // ✅ Remove nested arrays & empty values
    $interests = array_filter(Arr::flatten($interests));

    // Find matching category IDs
    
    $matchingCategories = CategoryAllTest::whereIn('name', $interests)->pluck('id');

    // Get IDs of completed tests for the current month
    $completedTests = Testresultanswers::where('achievestudent_id', $student->id)
        ->where('month_year', $monthYear)
        ->pluck('category_test_id')
        ->toArray();

    // ✅ Filter before pagination
    $tests = CategoryTest::with('categoryData')
        ->whereIn('category', $matchingCategories)
        ->whereNotIn('id', $completedTests)
        ->paginate(6); 

    return view('frontend.achieve_student.testavailable', [
        'tests' => $tests,
        'student' => $student,
        'monthYear' => $monthYear
    ]);
}


public function start($studentId, $testId,$monthYear)
{
    checkModuleSubscription('Achieve 360 Full Package');
    $student = \App\Models\AchieveStudent::findOrFail($studentId);
    $test = \App\Models\CategoryTest::with('questions')->findOrFail($testId);

    $alreadyTaken = \App\Models\Testresultanswers::where('achievestudent_id', $student->id)
        ->where('category_test_id', $testId)
        ->where('month_year', $monthYear)
        ->exists();

    if ($alreadyTaken) {
        \Brian2694\Toastr\Facades\Toastr::info('You have already completed this test this month.');
        return redirect()->route('monthly-test');
    }

    return view('frontend.achieve_student.teststart', compact('student', 'test', 'monthYear'));
}

public function submit(Request $request, $studentId, $testId)
{
    checkModuleSubscription('Achieve 360 Full Package');
    $student = \App\Models\AchieveStudent::findOrFail($studentId);
    $monthYear = $request->input('month_year') ?? now()->format('M Y');
    $answers = $request->input('answers'); // array: question_id => rating

    if (!$answers || count($answers) == 0) {
        \Brian2694\Toastr\Facades\Toastr::error('Please answer all questions before submitting.');
        return redirect()->back();
    }

    // Check if the student already submitted this test for this month
    $alreadyTaken = \App\Models\Testresultanswers::where('achievestudent_id', $student->id)
        ->where('category_test_id', $testId)
        ->where('month_year', $monthYear)
        ->exists();

    if ($alreadyTaken) {
        \Brian2694\Toastr\Facades\Toastr::info('You have already completed this test this month.');
        return redirect()->route('monthly-test');
    }

    // Calculate average rating (out of 5)
    $averageRating = collect($answers)->avg();
    $averageScore = $averageRating * 20; // Convert to percentage

    // Save each question’s answer
    foreach ($answers as $questionId => $rating) {
        \App\Models\Testresultanswers::create([
            'achievestudent_id' => $student->id,
            'category_test_id'  => $testId,
            'question_id'       => $questionId,
            'month_year'        => $monthYear,
            'rating'            => $rating,
            'average_score'     => $averageScore,
        ]);
    }

    \Brian2694\Toastr\Facades\Toastr::success(__('Test submitted successfully!'));
    return redirect()->route('monthly-test');
}

public function index()
    {
        checkModuleSubscription('Achieve 360 Full Package');
        $userId = Auth::id();

        // Get distinct months from user's test results
        $records = Testresultanswers::whereHas('achievestudent', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->select('month_year')
            ->groupBy('month_year')
            ->orderByDesc('id')
            ->get();

        return view('frontend.achieve_student.testindex', compact('records'));
    }

    /**
     * Show detailed results for a selected month.
     */
    public function view($month_year)
{
    checkModuleSubscription('Achieve 360 Full Package');
    $userId = auth()->id();
    $decodedMonth = str_replace('+', ' ', urldecode($month_year));

    // Fetch results for this user + month
    $results = Testresultanswers::whereHas('achievestudent', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->where('month_year', $decodedMonth)
        ->with(['question', 'categoryTest'])
        ->get()
        ->groupBy('category_test_id'); // ✅ Group by category

    if ($results->isEmpty()) {
        return redirect()
            ->route('test.results.history')
            ->with('error', 'No test results found for ' . $decodedMonth);
    }

    return view('frontend.achieve_student.testresultview', [
        'results' => $results,
        'decodedMonth' => $decodedMonth
    ]);
}
}