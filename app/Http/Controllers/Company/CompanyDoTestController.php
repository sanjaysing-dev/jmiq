<?php
namespace App\Http\Controllers\Company;
use App\Models\ManageTest;
use App\Models\ManageQuestion;
use App\Models\ManageQuestionOption;
use App\Models\ManageSection;
use App\Models\ManageCategory;
use App\Models\ManageTestCategory;
use App\Models\Technology;
use App\Http\Controllers\Controller;
use App\DataTables\CompanyQuizDataTable;
use App\Models\CompanyQuiz;
use App\Models\CompanySectionQuiz;
use App\Models\CompanyDetails;
use App\Services\GeminiService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\UserActivityLog;
use App\Helpers\ActivityLogger;
use PHPMailer\PHPMailer\PHPMailer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\TestInvitation;
use Illuminate\Support\Facades\Validator;




class CompanyDoTestController extends Controller
{

    public function index(CompanyQuizDataTable $dataTable)
    {
        $user    = auth()->user();
        $user_id = $user->id ;
            $activities = UserActivityLog::with('user')
            ->where('user_id', $user_id)   // filter by created_by
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
         $tests = \App\Models\ManageTest::with(['sections.questions.question', 'creator'])
            ->where('created_by', $user_id)
            ->where('is_canceled', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->through(function ($test) {

        $sections = $test->sections;

        $totalQuestionPoints = $sections->sum(function ($section) {
            return $section->questions->sum(function ($mq) {
                return $mq->question->marks ?? 0;
            });
        });

        // Test-wise invitation count
        $totalStudents = \App\Models\TestInvitation::where('test_id', $test->id)->count();
        
        return [
            'test_id'        => $test->id,
            'test_name'      => $test->name,
            'duration'       => $test->duration,
            'cutoff'         => $test->cutoff,
            'difficulty'     => $test->difficulty,
            'tags'           => $test->tags,
            'test_status'     => $test->status,
            'is_canceled'     => $test->is_canceled,
            'instructions'   => $test->instructions,
            'total_points'   => $totalQuestionPoints,
            'total_students' => $totalStudents, 
            'created_by'     => $test->creator->first_name.' '.$test->creator->last_name,

            'sections' => $sections->map(function ($section) {
                return [
                    'section_id'   => $section->id,
                    'section_name' => $section->name,
                    'questions'    => $section->questions->map(function ($mq) {
                        return [
                            'pivot_id'   => $mq->id,
                            'marks'      => $mq->marks,
                            'order'      => $mq->order,
                            'question'   => [
                                'id'          => $mq->question->id,
                                'title'       => $mq->question->title,
                                'type'        => $mq->question->type,
                                'option_type' => $mq->question->option_type,
                                'difficulty'  => $mq->question->difficulty,
                                'duration'    => $mq->question->time_limit,
                                'points'      => $mq->question->marks,
                            ],
                        ];
                    }),
                ];
            }),

            'total_sections'  => $sections->count(),
            'total_questions' => $sections->sum(fn($s) => $s->questions->count()),
        ];
    });


return view('backend.company.recruitd.index', [
    'data' => $tests,
    'activities' => $activities,
]);
   
    }

    public function all(CompanyQuizDataTable $dataTable)
    {
        $user    = auth()->user();
        $user_id = $user->id ;
        $userId = $user->id; // current logged in user ka id
        $tests = \App\Models\ManageTest::with(['sections.questions.question', 'creator'])
        ->where('created_by', $userId)
        ->orderBy('created_at', 'desc')
        ->paginate(10)
        ->through(function ($test) {

            $sections = $test->sections;

            $totalQuestionPoints = $sections->sum(function ($section) {
                return $section->questions->sum(function ($mq) {
                    return $mq->question->marks ?? 0;
                });
            });

            // Test-wise invitation count
            $totalStudents = \App\Models\TestInvitation::where('test_id', $test->id)->count();
            
            return [
                'test_id'        => $test->id,
                'test_name'      => $test->name,
                'duration'       => $test->duration,
                'cutoff'         => $test->cutoff,
                'difficulty'     => $test->difficulty,
                'tags'           => $test->tags,
                'test_status'     => $test->status,
                'test_category'   => $test->category_id,
                'is_canceled'     => $test->is_canceled,
                'instructions'   => $test->instructions,
                'total_points'   => $totalQuestionPoints,
                'total_students' => $totalStudents, 
                'created_by'     => $test->creator->first_name.' '.$test->creator->last_name,

                'sections' => $sections->map(function ($section) {
                    return [
                        'section_id'   => $section->id,
                        'section_name' => $section->name,
                        'questions'    => $section->questions->map(function ($mq) {
                            return [
                                'pivot_id'   => $mq->id,
                                'marks'      => $mq->marks,
                                'order'      => $mq->order,
                                'question'   => [
                                    'id'          => $mq->question->id,
                                    'title'       => $mq->question->title,
                                    'type'        => $mq->question->type,
                                    'option_type' => $mq->question->option_type,
                                    'difficulty'  => $mq->question->difficulty,
                                    'duration'    => $mq->question->time_limit,
                                    'points'      => $mq->question->marks,
                                ],
                            ];
                        }),
                    ];
                }),

                'total_sections'  => $sections->count(),
                'total_questions' => $sections->sum(fn($s) => $s->questions->count()),
            ];
        });

        $categories = ManageCategory::all();
        $technologies = Technology::orderBy('name')->get();
        $manageTestcategory = ManageTestCategory::orderBy('name', 'asc')->get();
        return view('backend.company.recruitd.all', [
            'data' => $tests,
            'categories' => $categories,
            'technologies' => $technologies,
            'manageTestcategory' => $manageTestcategory,
        ]);
    }

    public function store(Request $request)
   {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'duration' => 'required|integer|min:1|max:180',
    ]);
    $user    = auth()->user();
    $user_id = $user->id ;
    $test = ManageTest::create([
        'name' => $validated['name'],
        'duration' => $validated['duration'],
        'created_by' => $user_id, // or any user_id
    ]);
    ActivityLogger::log('created_test', 'Created test by you');
   
    return redirect()->route('company.dotest.problems',$test->id);
   }


public function problems($id)
{
    $test = \App\Models\ManageTest::findOrFail($id);

    // ✅ Invitations + Attempts Join using email -> user_id mapping
    $invitations = \App\Models\TestInvitation::from('test_invitations as ti')
        ->leftJoin('users as u', 'u.email', '=', 'ti.email')
        ->leftJoin('test_attempts as ta', function ($join) use ($id) {
            $join->on('ta.user_id', '=', 'u.id')
                 ->where('ta.test_id', '=', DB::raw($id));
        })
        ->where('ti.test_id', $id)
        ->select(
            'ti.id',
            'ti.email',
            'ti.name',
            'ti.token',
            'ti.created_at',
            'ti.status as invite_status',
            'u.id as user_id',
            'ta.is_submitted',
            'ta.submitted_at',
            'ta.total_attempted',
            'ta.score'
        )
        ->orderBy('ti.created_at', 'desc')
        ->paginate(5);

    // ✅ Sections + Questions
    $sections = \App\Models\ManageSection::where('test_id', $test->id)
        ->with(['questions.question'])
        ->get();

    // ✅ Base Data
    $data = [
        'test_id' => $test->id,
        'test_name' => $test->name,
        'duration' => $test->duration,
        'cutoff' => $test->cutoff,
        'tq' => $test->total_questions,
        'difficulty' => $test->difficulty,
        'tags' => $test->tags,
        'instructions' => $test->instructions,
        'start_time' => $test->start_time,
        'end_time' => $test->end_time,
        'status' => $test->status,
        'is_canceled'     => $test->is_canceled,
        'total_points' => $test->total_points,
        'sections' => $sections->map(function ($section) {
            return [
                'section_id' => $section->id,
                'section_name' => $section->name,
                'questions' => $section->questions->map(function ($mq) {
                    return [
                        'pivot_id' => $mq->id,
                        'marks' => $mq->marks,
                        'order' => $mq->order,
                        'question' => [
                            'id' => $mq->question->id ?? null,
                            'title' => $mq->question->title ?? null,
                            'type' => $mq->question->type ?? null,
                            'option_type' => $mq->question->option_type ?? null,
                            'difficulty' => $mq->question->difficulty ?? null,
                            'duration' => $mq->question->time_limit ?? null,
                            'points' => $mq->question->marks ?? null,
                            'qname'=> $mq->question->question_text ?? null,
                        ],
                    ];
                }),
            ];
        }),
    ];

    // ✅ Totals
    $data['total_sections'] = $data['sections']->count();
    $data['total_questions'] = $data['sections']->sum(fn($s) => $s['questions']->count());
    $data['total_marks'] = $data['sections']->sum(fn($s) => $s['questions']->sum(fn($q) => $q['marks'] ?? 0));
    $data['total_invitations'] = $invitations->total();

    $questionMarks = DB::table('manage_questions')
    ->pluck('marks', 'id'); // key = question_id

// Total marks for test
$data['total_marks'] = $questionMarks->sum();

    // ✅ Map Invitations + Calculate Scores
$data['invitations'] = $invitations->map(function ($inv) use ($id, $questionMarks) {
    $status     = 'pending';
    $totalScore = 0;

    if (!empty($inv->user_id)) {

        // All answers for this user in this test
        $answers = DB::table('test_answers')
            ->where('test_id', $id)
            ->where('user_id', $inv->user_id)
            ->get();

        foreach ($answers as $ans) {

            // If this question is not part of this test, skip it
            if (!isset($questionMarks[$ans->question_id])) {
                continue;
            }

            $marksForThisQuestion = (float) $questionMarks[$ans->question_id];

            // 1️⃣ Subjective/manual marks (override everything)
            if (!is_null($ans->marks)) {
                $totalScore += (float) $ans->marks;
                continue;
            }

            // 2️⃣ Objective – check selected option vs correct
            $correctOption = DB::table('manage_question_options')
                ->where('question_id', $ans->question_id)
                ->where('is_correct', 1)
                ->value('option_text');

            if (
                $correctOption &&
                trim(strtolower($correctOption)) === trim(strtolower($ans->selected_option))
            ) {
                $totalScore += $marksForThisQuestion;
            }
        }
    }

    // 🧩 Determine Status
    if ($inv->is_submitted) {
        $status = 'completed';

        $testinviteData = \App\Models\TestInvitation::find($inv->id);
        if ($testinviteData && $testinviteData->status !== 'accepted') {
            $testinviteData->status = 'accepted';
            $testinviteData->save();
        }

    } elseif (!$inv->is_submitted && $inv->total_attempted > 0) {
        $status = 'currently-taking';
    } elseif ($inv->invite_status === 'expired') {
        $status = 'expired';
    }

    return [
        'id'          => $inv->user_id,
        'email'       => $inv->email,
        'name'        => $inv->name,
        'token'       => $inv->token,
        'status'      => $status,
        'score'       => $totalScore,
        'submitted_at'=> $inv->submitted_at ?? null,
        'created_at'  => $inv->created_at,
        'inviteid'    => $inv->id,
    ];
});


    // ✅ Pagination Info
    $data['current_page'] = $invitations->currentPage();
    $data['last_page'] = $invitations->lastPage();
    $data['per_page'] = $invitations->perPage();
    $data['links'] = $invitations->links('pagination::simple-bootstrap-5')->render();

    return view('backend.company.recruitd.problems', compact('data'));
}


public function addProblem($id,$sid)
{ 
    $invitations = \App\Models\TestInvitation::where('test_id', $id)->get();
    $test = \App\Models\ManageTest::findOrFail($id);
    $section_id = $sid;

    $ManageCategory = ManageCategory::get();
     
    $totalQuestions = \App\Models\ManageQuestion::count();
    $perPage = ($totalQuestions > 10) ? 10 : $totalQuestions;

    $technologies = \App\Models\Technology::pluck('name', 'id')->toArray();


    $questions = \App\Models\ManageQuestion::with('options', 'category')->paginate($perPage);
    $attachedIds = $test->questions()->pluck('manage_questions.id')->toArray();

    foreach ($questions as $question) {
        $rawTech = $question->technology_ids;

        if (is_string($rawTech)) {
            $techIds = json_decode($rawTech, true) ?? [];
        } elseif (is_array($rawTech)) {
            $techIds = $rawTech;
        } else {
            $techIds = [];
        }

        $techNames = array_intersect_key($technologies, array_flip($techIds));
        $question->technology_names = implode(', ', $techNames);

        $rawTags = $question->tags;
        if (is_string($rawTags)) {
            $tagArray = json_decode($rawTags, true) ?? [];
        } elseif (is_array($rawTags)) {
            $tagArray = $rawTags;
        } else {
            $tagArray = [];
        }

        $question->tags_list = implode(', ', $tagArray);
    }

    ActivityLogger::log('add problem', 'Problems added by you');

        return view('backend.company.recruitd.add-problem', compact('test', 'ManageCategory', 'section_id', 'questions', 'attachedIds', 'technologies'));
}

public function filterQuestions(Request $request, $testId)
{
    $categoryId = $request->category_id;

    $query = ManageQuestion::query();

    if ($categoryId !== null && $categoryId !== "") {
        $query->where('category_id', $categoryId);
    }

    $questions = $query->get();

    return response()->json($questions);
}



  public function addSection(Request $request, $testId)
{
    // validate input
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    // test exist check
    $test = ManageTest::findOrFail($testId);

    // create section
    $section = ManageSection::create([
        'test_id' => $test->id,
        'name'    => $request->name,
    ]);
     
    ActivityLogger::log('add section', 'Section added by you');


       return redirect()
        ->route('company.dotest.problems', $test->id) 
        ->with('success', 'Section created successfully!');
    
}

public function attachQuestion(Request $request, $testId)
{
    $request->validate(['question_id' => 'required|integer|exists:manage_questions,id']);

    $test = ManageTest::findOrFail($testId);
    $qid = $request->question_id;

    // prevent duplicates
    if ($test->questions()->where('manage_questions.id', $qid)->exists()) {
        return response()->json(['status' => 'exists']);
    }

    // attach to pivot (you can pass marks/section if needed)
    $test->questions()->attach($qid, [
        'marks' => $request->marks ?? null,
        'section_id' => $request->section_id ?? null,
    ]);

    // Optionally return the attached question HTML or success
    return res0ponse()->json(['status' => 'ok', 'question_id' => $qid]);
}

public function detachQuestion(Request $request, $testId)
{
    $request->validate(['question_id' => 'required|integer|exists:manage_questions,id']);
    $test = ManageTest::findOrFail($testId);
    $test->questions()->detach($request->question_id);
    ActivityLogger::log('remove question', 'Question remove by you');

    return response()->json(['status' => 'ok']);
}
    
public function addQuestion($testId, $sectionId, $questionId)
{
    $test = \App\Models\ManageTest::findOrFail($testId);
    $question = ManageQuestion::findOrFail($questionId);
    $question->section_id = $sectionId;
    // agar question pehle se add nahi hai
    if (!$test->questions()->where('manage_questions.id', $questionId)->exists()) {
         $marks = $question->marks; 
        $test->questions()->attach($questionId, [
            'marks' => $marks,
            'section_id' => $question->section_id,
            'order' => $test->questions()->count() + 1,
        ]);
    }

    ActivityLogger::log('add question', 'Question added by you');


    return response()->json([
        'success' => true,
        'message' => 'Question added successfully!'
    ]);
}

public function searchQuestions(Request $request, $id) 
{
    $test = ManageTest::findOrFail($id);
    $search = $request->input('search');

    $query = ManageQuestion::query(); 

    if (!empty($search)) {
        $query->where(function($q) use ($search) {
        $q->where('title', 'like', "%{$search}%")
        ->orWhere('question_text', 'like', "%{$search}%");
        });
    }

    $questions = $query->orderBy('id', 'DESC')->limit(20)->get();

    return response()->json($questions);
}


public function update(Request $request)
{
    $request->validate([
        
        'name' => 'required|string|max:255',
        'duration' => 'required|integer|min:1|max:180',
        'cutoff' => 'required|integer|min:0|max:100',
        'total_questions' => 'required|integer',

        'difficulty' => 'nullable|string|in:easy,medium,hard',
        'tags' => 'nullable|string',
    ]);

    $test = ManageTest::findOrFail($request->id);

    $test->update([
        'name' => $request->name,
        'duration' => $request->duration,
        'cutoff' => $request->cutoff,
        'total_questions' => $request->total_questions,

        'instructions' => $request->instructions,
        'difficulty' => $request->difficulty,
        'tags' => $request->tags,
    ]);

    return response()->json(['message' => 'Test details updated successfully!']);
}
   
public function clone(Request $request, $id)
 {
    // Original test find
    $test = \App\Models\ManageTest::findOrFail($id);

    // New test banaye (replicate karke)
    $newTest = $test->replicate();
    $newTest->name = $test->name . ' (Clone)';
    $newTest->status = 'draft'; // safe side
    $newTest->created_at = now();
    $newTest->updated_at = now();
    $newTest->save();

    // Sections clone
    $sections = \App\Models\ManageSection::where('test_id', $test->id)->get();

    foreach ($sections as $section) {
        $newSection = $section->replicate();
        $newSection->test_id = $newTest->id;
        $newSection->created_at = now();
        $newSection->updated_at = now();
        $newSection->save();

        // Questions clone for this section
        $sectionQuestions = \App\Models\ManageTestQuestion::where('section_id', $section->id)
            ->where('test_id', $test->id)
            ->get();

        foreach ($sectionQuestions as $sq) {
            $newQuestion = $sq->replicate();
            $newQuestion->test_id = $newTest->id;
            $newQuestion->section_id = $newSection->id;
            $newQuestion->created_at = now();
            $newQuestion->updated_at = now();
            $newQuestion->save();
        }
    }
         ActivityLogger::log('add clone', 'Test clone added by you');

    return response()->json([
        'success' => true,
        'message' => 'Test cloned successfully!',
        'new_test_id' => $newTest->id,
        'new_test_name' => $newTest->name,
    ]);
}
 public function archive(Request $request)
{
    $test = \App\Models\ManageTest::findOrFail($request->id);

    $test->status = 'archived';
    $test->save();

    ActivityLogger::log('add archive', 'Test Archive  by you');


    return response()->json([
        'success' => true,
        'message' => 'Test archived successfully.'
    ]);
}

 public function unarchive(Request $request)
{
    $test = \App\Models\ManageTest::findOrFail($request->id);

    $test->status = 'draft';
    $test->save();

    ActivityLogger::log('add unarchive', 'Test Unarchived  by you');


    return response()->json([
        'success' => true,
        'message' => 'Test unarchived successfully.'
    ]);
}

public function getSectionDataById($sectionid){
   if($sectionid){
    $res = ManageSection::where(['id'=>$sectionid])->first();

     return response()->json([
        'data'=>$res,
        'success' => true,
        'message' => 'Section fetched successfully!',
    ]);
   } 
}

public function updateSectionById(Request $request)
{
    $sectionId = $request->input('manage_test_section_id');
    $section = ManageSection::where('id', $sectionId)
                            ->firstOrFail();
    $section->update(['name' => $request->input('name')]);

    ActivityLogger::log('update section', 'Section updated by you');

   return redirect()->back()->with('success', 'Updated Successfully!.');

}

 public function cancel(Request $request)
{
    $test = \App\Models\ManageTest::findOrFail($request->id);
    $invitations = \App\Models\TestInvitation::where('test_id', $test->id)->get(); 

    $test->is_canceled = 1;
    $test->save();

    ActivityLogger::log('cancel test', 'Test Canceled  by you');


    foreach ($invitations as $inv) {
        if (empty($inv->email)) {
            continue;
        }

        $email = $inv->email;
        $name = $inv->name ?? 'Candidate';
        $sub = 'Test Cancelled: Technical Issue';

        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
            $mail->Port       = env('MAIL_PORT');

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->addReplyTo('support@justmyiq.com', env('APP_NAME') . ' Support');
            $mail->addAddress($email, $name);

            $mail->Subject = $sub;

            $testTitle = $test->title ?? $test->test_name ?? 'the scheduled test';

            $mail->isHTML(true);
            $mail->Body = "
                <p>Hello " . htmlspecialchars($name) . ",</p>
                <p>We regret to inform you that the test <strong>" . htmlspecialchars($testTitle) . "</strong> has been cancelled due to a technical issue.</p>
                <p>Further details will be sent soon. We apologize for the inconvenience.</p>
                <p>Best regards,<br>" . htmlspecialchars(env('APP_NAME')) . "</p>
            ";

            $mail->AltBody = "Hello {$name},\n\n"
                . "We regret to inform you that the test \"{$testTitle}\" has been cancelled due to a technical issue.\n\n"
                . "Further details will be sent soon.\n\n"
                . "Best regards,\n" . env('APP_NAME');

            $mail->addCustomHeader('X-Mailer', 'PHP/' . phpversion());

            $mail->send();

            // update invitation record
            $inv->sent_at = now();
            $inv->status = 'cancelled';
            $inv->save();

            Log::info("Test cancel email sent to {$email} for test {$test->id}");
        } catch (Exception $e) {
            Log::error("Failed to send cancel email to {$email}: " . $e->getMessage());
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Test Canceled successfully.'
    ]);
}
 public function invite($testId)
{
    $test = \App\Models\ManageTest::findOrFail($testId);
    return view('backend.company.recruitd.invite', compact('test'));
}

 public function storeInvitation(Request $request, $testId)
{

    $request->validate([
        'emails'   => 'required|array',
        'emails.*' => 'required|email',
        'names'    => 'nullable|array',
        'names.*'  => 'nullable|string',
        'sub'      => 'required',
        ], [
            'emails.required'   => 'Please enter at least one email address.',
            'emails.array'      => 'Email addresses must be provided as a list.',
            'emails.*.required' => 'Each participant email is required.',
            'emails.*.email'    => 'Each participant email must be a valid email address.',
            'names.*.string'    => 'Each participant name must be a valid string.',
            'sub.required'      => 'Please enter subject of email.',
    ]);
        $test = \App\Models\ManageTest::findOrFail($testId);

    try {
        foreach ($request->emails as $index => $email) {
            $invitation = \App\Models\TestInvitation::create([
                'test_id' => $testId,
                'email'   => $email,
                'name'    => $request->names[$index] ?? null,
                'token'   => \Illuminate\Support\Str::random(40),
                'status'  => 'pending',
            ]);
            $this->sendInvitationMail(
                $invitation->email,
                $invitation->name,
                $test,
                $invitation->token,
                $request->sub
            );

        }
    
        ActivityLogger::log('add invite', 'Invitation added by you');
        return response()->json([
            'status'  => 'success',
            'message' => 'Invitations Sent Successfully!'
        ]);
    } catch (\Exception $e) {

        return response()->json([
            'status'  => 'error',
            'message' => 'Email sending failed: ' . $e->getMessage()
        ], 500);
    }
        
}

  private function sendInvitationMail($email, $name, $test, $token,$sub)
    {
        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = env('MAIL_PORT');

            $mail->CharSet = 'UTF-8'; 
            $mail->Encoding = 'base64'; 

            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->addReplyTo('support@justmyiq.com', 'Just My IQ Support');
            $mail->addAddress($email, $name);

            $mail->Subject = $sub;

            $verificationUrl = url("/test/{$test->id}/invitation?token={$token}");

            $mail->isHTML(true);
            $mail->Body = "
                <p>Hello " . htmlspecialchars($name ?? 'Candidate') . ",</p>
                <p>You are invited to take the test. <strong>{$test->title}</strong></p>
                <p>Click the link below to start:</p>
                <p><a href=\"{$verificationUrl}\">Start Test</a></p>
                <p>Best regards,<br>The Just My IQ Team</p>
            ";

            $mail->AltBody = "Hello " . ($name ?? 'Candidate') . ",\n\n"
                . "You are invited to take the test. {$test->title}\n\n"
                . "Link: " . $verificationUrl . "\n\n"
                . "Best regards,\nThe Just My IQ Team";

            $mail->addCustomHeader('X-Mailer', 'PHP/' . phpversion());

            $mail->send();
            Log::info("Invitation email sent to {$email}");
        } catch (\Exception $e) {
            Log::error("Failed to send invitation email to {$email}: " . $e->getMessage());
            throw new \Exception("Unable to send email to $email" . $e->getMessage());
        }
    }

   public function schedulesave(Request $request)
{
    $request->validate([
        'start_time' => 'required|date',
        'end_time' => 'required|date|after:start_time',
    ]);

    $test = \App\Models\ManageTest::find($request->id);

    if (!$test) {
        return response()->json([
            'status' => 'error',
            'message' => 'Test not found.'
        ], 404);
    }

    // ✅ Update the timing fields
    $test->update([
        'start_time' => $request->start_time,
        'end_time' => $request->end_time,
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Test timing updated successfully!'
    ]);
}


    public function schedulesaveas (){

    }

 public function answers($id,  Request $request)
{
   $userId = $id;
   $testId = $request->query('test_id'); // या $request->get('test_id')
   
    $answers = DB::table('test_answers as ta')
    ->join('manage_questions as mq', 'ta.question_id', '=', 'mq.id')
    ->leftJoin('manage_question_options as mqo', function($join) {
        $join->on('mq.id', '=', 'mqo.question_id')
             ->where('mqo.is_correct', 1);
    })
    ->where('ta.user_id', $userId)
    ->where('ta.test_id', $testId)
    ->select(
        'mq.id as question_id',
        'mq.question_text',
        'mq.type',
        'mq.marks as question_marks',
        'ta.marks as given_marks',
        'ta.selected_option',
        'mqo.option_text as correct_option',
        DB::raw("CASE 
                    WHEN LOWER(mq.type) = 'mcq'
                         AND ta.selected_option COLLATE utf8mb4_unicode_ci = mqo.option_text COLLATE utf8mb4_unicode_ci
                    THEN mq.marks
                    ELSE 0
                 END AS auto_marks")
    )
    ->get();

   
    // Return rendered partial view as HTML
    $html = view('backend.company.recruitd.answers_table', compact('answers'))->render();

    return response()->json(['html' => $html]);
}
   
  public function submitMarks(Request $request)
{

    $marksData = json_decode($request->input('marks'), true);
    $candidateId = $request->input('candidate_id');
    $testId = $request->input('test_id');

    if (!$marksData || !$candidateId || !$testId) {
        return response()->json(['success' => false, 'message' => 'Invalid data']);
    }

    foreach ($marksData as $questionId => $givenMarks) {
        DB::table('test_answers')
            ->where('user_id', $candidateId)
            ->where('test_id', $testId)
            ->where('question_id', $questionId)
            ->update(['marks' => $givenMarks]);
    }

    return response()->json(['success' => true]);
}


public function deleteInvitations(Request $request) {
   $ids = $request->input('ids', []);

   $pendingCount = TestInvitation::whereIn('id', $ids)
        ->where('status', 'pending')
        ->count();

    // If no matching pending invitations
    if ($pendingCount === 0) {
        return response()->json([
            'success' => false,
            'message' => 'Selected invitations cannot be deleted because none are in pending status.'
        ], 400);
    }

    TestInvitation::whereIn('id', $ids)
        ->whereIn('status', ['pending'])
        ->delete();

    return response()->json(['success' => true]);
}

public function sendReminders(Request $request)
{
    $ids = $request->input('ids', []);
    if (empty($ids)) {
        return response()->json(['success' => false, 'message' => 'No invitations selected.'], 400);
    }

    // Only remind pending invites
    $invitations = TestInvitation::whereIn('id', $ids)
        ->where('status', 'pending')
        ->get();

    if ($invitations->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'Selected invitations are not in pending status, nothing to remind.'
        ], 400);
    }

    foreach ($invitations as $inv) {
        $test = \App\Models\ManageTest::find($inv->test_id);
        if (!$test) { continue; }

        $subject = 'Reminder: Your test invitation';
        $testTitle = $test->title ?? $test->name ?? 'the test';
        $verificationUrl = url("/test/{$test->id}/invitation?token={$inv->token}");

        // Small helper inline to reuse PHPMailer setup pattern you already use
        $this->sendSimpleMail(
            $inv->email,
            $inv->name,
            $subject,
            "
                <p>Hello " . htmlspecialchars($inv->name ?? 'Candidate') . ",</p>
                <p>This is a friendly reminder to take the test: <strong>{$testTitle}</strong>.</p>
                <p>Click here to start: <a href=\"{$verificationUrl}\">Start Test</a></p>
                <p>Best regards,<br>The Just My IQ Team </p>
            "
        );

        // Optional audit fields if you have them
        $inv->updated_at = now();
        $inv->save();
    }

    return response()->json(['success' => true, 'message' => 'Reminder Send successfully.']);
}


// ========== RE-SEND INVITATION ==========
public function resendInvitation(Request $request)
{
    $ids = $request->input('ids', []);
    if (empty($ids)) {
        return response()->json(['success' => false, 'message' => 'No invitations selected.'], 400);
    }

    // Allow re-send for these statuses (tweak if needed)
    $allowed = ['pending', 'sent', 'expired', 'rejected'];

    $invitations = TestInvitation::whereIn('id', $ids)
        ->whereIn('status', $allowed)
        ->get();

    if ($invitations->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'Selected invitations are not eligible for re-sending.'
        ], 400);
    }

    $sent = 0;
    foreach ($invitations as $inv) {
        $test = \App\Models\ManageTest::find($inv->test_id);
        if (!$test) { continue; }

        // (Optional) regenerate token each time
        $inv->token = \Illuminate\Support\Str::random(40);
        $inv->status = 'pending';
        $inv->sent_at = now();
        $inv->save();

        $subject = 'Your test invitation';
        $testTitle = $test->title ?? $test->name ?? 'the test';
        $verificationUrl = url("/test/{$test->id}/invitation?token={$inv->token}");

        $this->sendSimpleMail(
            $inv->email,
            $inv->name,
            $subject,
            "
                <p>Hello " . htmlspecialchars($inv->name ?? 'Candidate') . ",</p>
                <p>You are invited to take the test: <strong>{$testTitle}</strong></p>
                <p><a href=\"{$verificationUrl}\">Start Test</a></p>
                <p>Best regards,<br>The Just My IQ Team </p>
            "
        );

        $sent++;
    }

    return response()->json([
        'success' => true,
        'message' => "{$sent} Invitation Re-Sent successfully"
    ]);
}


// ======== Small private helper to send simple HTML mail via your PHPMailer setup ========
private function sendSimpleMail(string $email, ?string $name, string $subject, string $html)
{
    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = env('MAIL_HOST');
        $mail->SMTPAuth   = true;
        $mail->Username   = env('MAIL_USERNAME');
        $mail->Password   = env('MAIL_PASSWORD');
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = env('MAIL_PORT');

        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
        $mail->addReplyTo('support@justmyiq.com', env('APP_NAME').' Support');
        $mail->addAddress($email, $name ?? 'Candidate');

        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body = $html;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $html));

        $mail->addCustomHeader('X-Mailer', 'PHP/'.phpversion());
        $mail->send();
    } catch (\Exception $e) {
        \Log::error("Email send failed to {$email}: ".$e->getMessage());
    }
}

public function extendDuration(Request $request)
{
    $request->validate([
        'test_id' => 'required|exists:manage_tests,id',
        'extra_minutes' => 'required|integer|min:1',
    ]);

    $test = \App\Models\ManageTest::findOrFail($request->test_id);

    // Add extra minutes to current duration
    $test->duration = $request->extra_minutes;
    $test->save();

    return response()->json([
        'success' => true,
        'message' => 'Test duration update succesfully'
    ]);
}

    public function uploadCSV(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'csv_file' => 'required|mimes:csv,txt|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid CSV file uploaded.',
            ]);
        }

        $path = $request->file('csv_file')->getRealPath();
        $rows = array_map('str_getcsv', file($path));
        $header = array_map('trim', array_shift($rows));

        $requiredColumns = [
            'category_name', 'title', 'question_text', 'type', 'difficulty',
            'marks', 'time_limit', 'technology_name', 'tags',
            'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer'
        ];

        foreach ($requiredColumns as $col) {
            if (!in_array($col, $header)) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Missing required column: $col",
                ]);
            }
        }

        $insertedCount = 0;
        $errorRecords = [];
        $validRows = [];

        foreach ($rows as $index => $row) {
            $row = array_combine($header, $row);
            if (!$row || empty($row['question_text'])) continue;

            $line = $index + 2; 
            $category = ManageCategory::where('name', trim($row['category_name']))->first();
            if (!$category) {
                $errorRecords[] = [
                    'line' => $line,
                    'error' => "Category not found: {$row['category_name']}"
                ];
                continue;
            }

            $techNames = explode(',', $row['technology_name']);
            $techIds = [];
            $techErrors = [];
            foreach ($techNames as $techName) {
                $tech = Technology::where('name', trim($techName))->first();
                if (!$tech) {
                    $techErrors[] = trim($techName);
                } else {
                    $techIds[] = $tech->id;
                }
            }

            if (!empty($techErrors)) {
                $errorRecords[] = [
                    'line' => $line,
                    'error' => "Technology not found: " . implode(', ', $techErrors)
                ];
                continue;
            }

            $validRows[] = [
                'category' => $category,
                'techIds' => $techIds,
                'data' => $row
            ];
        }

        foreach ($validRows as $item) {
            $row = $item['data'];
            $category = $item['category'];
            $techIds = $item['techIds'];

            $question = ManageQuestion::create([
                'category_id' => $category->id,
                'title' => $row['title'],
                'question_text' => $row['question_text'],
                'type' => strtolower($row['type']),
                'difficulty' => strtolower($row['difficulty']),
                'marks' => (int) $row['marks'],
                'time_limit' => (int) $row['time_limit'],
                'technology_ids' => $techIds,
                'created_by' => auth()->id(),
                'tags' => $this->formatTags($row['tags']),
            ]);

            $options = [
                'A' => $row['option_a'],
                'B' => $row['option_b'],
                'C' => $row['option_c'],
                'D' => $row['option_d'],
            ];

            foreach ($options as $key => $text) {
                ManageQuestionOption::create([
                    'question_id' => $question->id,
                    'option_text' => trim($text),
                    'is_correct' => strtoupper(trim($row['correct_answer'])) === $key,
                ]);
            }

            $insertedCount++;
        }

        $totalCount = count($rows);
        $errorCount = count($errorRecords);

        if ($insertedCount === 0) {
            return response()->json([
                'status' => 'error',
                'message' => "Upload failed. No questions were inserted. {$errorCount} errors found.",
                'errors' => $errorRecords
            ]);
        }

        if ($errorCount > 0) {
            return response()->json([
                'status' => 'partial',
                'message' => "{$insertedCount} questions inserted successfully, {$errorCount} failed.",
                'errors' => $errorRecords
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => "{$insertedCount} questions inserted successfully.",
        ]);
    }


    private function formatTags($tags)
    {
        $tags = trim($tags);

        if ($this->isJson($tags)) {
            $decoded = json_decode($tags, true);
            return is_array($decoded) ? array_map('strval', $decoded) : [];
        }

        if (str_contains($tags, ',')) {
            return array_map('trim', explode(',', $tags));
        }

        if (!empty($tags)) {
            return [(string) $tags];
        }

        return [];
    }



    private function isJson($string)
    {
        json_decode($string);
        return (json_last_error() === JSON_ERROR_NONE);
    }

    public function generateAIQuestion(Request $request, GeminiService $gemini)
    {
        $validator = \Validator::make($request->all(), [
            'topic' => 'required|string|max:255',
            'category' => 'required|string',
            'technology' => 'required|string',
            'difficulty' => 'required|string',
            'type' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $count = $request->input('count', 10);

        $result = $gemini->generateQuestions(
            $request->topic,
            $count,
            $request->difficulty,
            $request->type
        );

        if ($result['error']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
                'details' => $result['details'] ?? null,
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'AI successfully generated questions for topic: ' . ucfirst($request->topic),
            'data' => $result['questions'],
        ]);
    }

    public function saveAIQuestions(Request $request)
    {
        $questions = $request->input('questions', []);

        if (empty($questions)) {
            return response()->json([
                'status' => 'error',
                'message' => 'No questions received for saving.',
            ]);
        }

        $inserted = 0;
        $errors = [];

        foreach ($questions as $index => $q) {
            if (empty($q['question']) || empty($q['category']) || empty($q['technology'])) {
                $errors[] = [
                    'line' => $index + 1,
                    'error' => 'Missing required question, category or technology field.'
                ];
                continue;
            }

            $category = \App\Models\ManageCategory::whereRaw('LOWER(name) = ?', [strtolower(trim($q['category']))])->first();
            if (!$category) {
                $errors[] = [
                    'line' => $index + 1,
                    'error' => "Category not found: {$q['category']}"
                ];
                continue;
            }

            $techNames = is_array($q['technology']) ? $q['technology'] : explode(',', $q['technology']);
            $techIds = [];
            $missingTechs = [];

            foreach ($techNames as $techName) {
                $tech = \App\Models\Technology::whereRaw('LOWER(name) = ?', [strtolower(trim($techName))])->first();
                if ($tech) {
                    $techIds[] = $tech->id;
                } else {
                    $missingTechs[] = trim($techName);
                }
            }

            if (!empty($missingTechs)) {
                $errors[] = [
                    'line' => $index + 1,
                    'error' => 'Technology not found: ' . implode(', ', $missingTechs)
                ];
                continue;
            }

            try {
                $question = \App\Models\ManageQuestion::create([
                    'category_id' => $category->id,
                    'title' => $q['topic'] ?? 'AI Generated Question',
                    'question_text' => $q['question'],
                    'type' => strtolower($q['type'] ?? 'mcq'),
                    'difficulty' => strtolower($q['difficulty'] ?? 'medium'),
                    'marks' => (int) ($q['marks'] ?? 10),
                    'time_limit' => (int) ($q['time_limit'] ?? 10),
                    'technology_ids' => $techIds,
                    'created_by' => auth()->id(),
                    'tags' => $q['tags'],
                ]);

                foreach (['option_a', 'option_b', 'option_c', 'option_d'] as $key) {
                    \App\Models\ManageQuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $q[$key] ?? '',
                        'is_correct' => strtoupper($q['correct_answer']) === strtoupper(substr($key, -1)),
                    ]);
                }

                $inserted++;
            } catch (\Exception $e) {
                $errors[] = [
                    'line' => $index + 1,
                    'error' => 'Error saving question: ' . $e->getMessage()
                ];
                continue;
            }
        }

        if ($inserted > 0 && empty($errors)) {
            return response()->json([
                'status' => 'success',
                'message' => "$inserted AI-generated questions inserted successfully!",
            ]);
        } elseif ($inserted > 0 && !empty($errors)) {
            return response()->json([
                'status' => 'partial',
                'message' => "$inserted questions inserted successfully. Some failed.",
                'errors' => $errors,
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'No questions inserted due to validation or lookup failures.',
                'errors' => $errors,
            ]);
        }
    }


  public function storeInvitationFromQuery(Request $request, $testId)
{
    // ✅ Get query parameters (instead of request body)
    $emails = (array) $request->query('emails', []);
    $names  = (array) $request->query('names', []);
    $sub    = $request->query('sub', null);

    // ✅ Manual validation since we’re working with query params
    $validator = \Validator::make(
        [
            'emails' => $emails,
            'names'  => $names,
            'sub'    => $sub,
        ],
        [
            'emails'   => 'required|array',
            'emails.*' => 'required|email',
            'names'    => 'nullable|array',
            'names.*'  => 'nullable|string',
            'sub'      => 'required|string',
        ],
        [
            'emails.required'   => 'Please enter at least one email address.',
            'emails.array'      => 'Email addresses must be provided as a list.',
            'emails.*.required' => 'Each participant email is required.',
            'emails.*.email'    => 'Each participant email must be a valid email address.',
            'names.*.string'    => 'Each participant name must be a valid string.',
            'sub.required'      => 'Please enter subject of email.',
        ]
    );

    if ($validator->fails()) {
        return response()->json([
            'status'  => 'error',
            'message' => $validator->errors()->first(),
        ], 422);
    }

    $test = \App\Models\ManageTest::findOrFail($testId);

        foreach ($emails as $index => $email) {
            $invitation = \App\Models\TestInvitation::create([
                'test_id' => $testId,
                'email'   => $email,
                'name'    => $names[$index] ?? null,
                'token'   => \Illuminate\Support\Str::random(40),
                'status'  => 'pending',
            ]);

            // ✅ Send the email
            $this->sendInvitationMail(
                $invitation->email,
                $invitation->name,
                $test,
                $invitation->token,
                $sub
            );
        }

        ActivityLogger::log('add invite', 'Invitation added by you');

        return response()->json([
            'status'  => 'success',
            'message' => 'Invitations Sent Successfully!',
        ]);
   
}

}