<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mark;
use App\Models\StudentSuggestion;
use App\Models\Test;
use App\Models\User;
use App\Models\TestUserSuggestions;
use App\Models\Testattempts;
use App\Models\ManageResultCategory;
use App\DataTables\TestResultDataTable;
use DB;


class TestReportController extends Controller
{
    public function test_report(TestResultDataTable $dataTable){
        return $dataTable->render('backend.admin.test.test-report');
    }

    public function view_report($test_id)
    {
        $test = Test::findOrFail($test_id);

        $attempts = Testattempts::with('user')
                    ->where('test_id', $test_id)
                    ->orderBy('created_at', 'DESC')
                    ->paginate(10);  
        return view('backend.admin.test.test-report-users', compact('test', 'attempts', 'test_id'));
    }

    public function viewUserResult($test_id, $user_id)
    {
        $test = Test::findOrFail($test_id);
        $user = User::findOrFail($user_id);

        $sections = DB::table('testsections')
            ->where('test_id', $test_id)
            ->get();

        $sectionIds = $sections->pluck('id');

        $questions = DB::table('questions')
            ->whereIn('section_id', $sectionIds)
            ->get();

        $userAnswers = DB::table('user_answers')
            ->where('user_id', $user_id)
            ->where('test_id', $test_id)
            ->pluck('answer', 'question_id');

        $attempted = 0;
        $correct    = 0;

        foreach ($questions as $q) {
            if (isset($userAnswers[$q->id])) {
                $attempted++;

                $userAns    = trim(strtolower($userAnswers[$q->id]));
                $correctAns = trim(strtolower($q->correct_answer));

                if ($userAns == $correctAns) {
                    $correct++;
                }
            }
        }

        $totalQuestions = $questions->count();
        $percentage     = $totalQuestions > 0 ? round(($correct / $totalQuestions) * 100, 2) : 0;

        $suggestion = DB::table('test_user_suggestions')->where([
            'user_id' => $user_id,
            'test_id' => $test_id,
        ])->first();

        $categories = ManageResultCategory::orderBy('id', 'DESC')->get();

        return view('backend.admin.test.user-test-result', compact(
            'test',
            'user',
            'sections',
            'totalQuestions',
            'attempted',
            'correct',
            'percentage',
            'suggestion',
            'categories',
        ));
    }

    public function save_suggestion(Request $request)
    {
        $request->validate([
            'test_id'          => 'required|integer',
            'user_id'          => 'required|integer',
            'result_category'  => 'required|integer',
            'show_result'      => 'required|in:yes,no',
            'suggestion'       => 'required|string',
        ]);

        TestUserSuggestions::updateOrCreate(
            [
                'test_id' => $request->test_id,
                'user_id' => $request->user_id,
            ],
            [
                'result_category_id' => $request->result_category,
                'show_result'        => $request->show_result,
                'suggestion'         => $request->suggestion,
            ]
        );

        return redirect()->back()->with('success', 'Result saved successfully!');
    }




}
