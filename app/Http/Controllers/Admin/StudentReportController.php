<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mark;
use App\Models\StudentSuggestion;
use App\Models\Test;
use App\Models\Testattempts;
use App\Models\User;
use Illuminate\Http\Request;
use DB;
use App\DataTables\Achieve360ReportDatatable;

class StudentReportController extends Controller
{
    public function show($id)
    {
        // Fetch user
        $user = User::findOrFail($id);

        $attempts = Testattempts::where('user_id', $id)
            ->with('test')
            ->get()
            ->map(function ($attempt) use ($id) {
                $test = $attempt->test;

                // Get sections for the test
                $sections = DB::table('testsections')
                    ->where('test_id', $test->id)
                    ->get();

                $sectionIds = $sections->pluck('id');

                // Get all questions for these sections
                $questions = DB::table('questions')
                    ->whereIn('section_id', $sectionIds)
                    ->get()
                    ->keyBy('id');

                // Get all answers by user for this test
                $userAnswers = DB::table('user_answers')
                    ->where('user_id', $id)
                    ->where('test_id', $test->id)
                    ->pluck('answer', 'question_id');

                $correct = 0;
                foreach ($questions as $q) {
                    $userAnswer    = trim(strtolower($userAnswers[$q->id] ?? ''));
                    $correctAnswer = trim(strtolower($q->correct_answer));
                    if ($userAnswer === $correctAnswer) {
                        $correct++;
                    }
                }

                return [
                    'test'       => $test->title,
                    'score'      => $correct,
                    'total'      => $questions->count(),
                    'percentage' => $questions->count() > 0
                    ? round(($correct / $questions->count()) * 100, 2)
                    : 0,
                ];
            });

        // Total test scores and average
        $totalTestScore        = $attempts->sum('score');
        $totalTestQuestions    = $attempts->sum('total');
        $averageTestPercentage = $totalTestQuestions > 0
        ? round(($totalTestScore / $totalTestQuestions) * 100, 2)
        : 0;

        // Fetch marks grouped by class
        $marks = Mark::with('subject', 'classroom')
            ->where('user_id', $id)
            ->get()
            ->groupBy('classroom_id')
            ->sortKeys();

        // Flatten marks and calculate class average
        $allMarks          = $marks->flatten();
        $totalClassMarks   = $allMarks->sum('mark');
        $totalSubjects     = $allMarks->count();
        $averageClassMarks = $totalSubjects > 0
        ? round($totalClassMarks / $totalSubjects, 2)
        : 0;

        // Final combined average (test + class marks)
        $combinedAverage = round(($averageTestPercentage + $averageClassMarks) / 2, 2);
        $suggestion      = StudentSuggestion::firstOrNew(['user_id' => $id]);

        return view('backend.admin.student.report', compact(
            'user',
            'attempts',
            'marks',
            'totalTestScore',
            'totalTestQuestions',
            'averageTestPercentage',
            'totalClassMarks',
            'averageClassMarks',
            'combinedAverage',
            'suggestion',
        ));
    }

    public function updateSuggestion(Request $request, $id)
    {
        $request->validate([
            'suggestion' => 'nullable|string|max:5000',
        ]);

        $suggestion = StudentSuggestion::updateOrCreate(
            ['user_id' => $id],
            ['suggestion' => $request->suggestion]
        );

        return redirect()->back()->with('success', 'Suggestion saved successfully.');
    }

    public function showUser(Achieve360ReportDatatable $dataTable)
{

    return $dataTable->render('backend.admin.student.student_report'); 
}

}
