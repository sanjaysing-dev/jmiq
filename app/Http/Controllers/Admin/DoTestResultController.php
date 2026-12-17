<?php
namespace App\Http\Controllers\Admin;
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
use App\Services\BulkEmailService;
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




class DoTestResultController extends Controller
{
protected $emailService;

    public function __construct(BulkEmailService $emailService)
    {
        $this->emailService = $emailService;
    }
    public function index(CompanyQuizDataTable $dataTable)
{
    // Admin ke liye: user_id filter hata do
    $tests = \App\Models\ManageTest::with(['sections.questions.question', 'creator'])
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

            $totalStudents = \App\Models\TestInvitation::where('test_id', $test->id)->count();

            return [
                'test_id'        => $test->id,
                'test_name'      => $test->name,
                'duration'       => $test->duration,
                'cutoff'         => $test->cutoff,
                'difficulty'     => $test->difficulty,
                'tags'           => $test->tags,
                'test_status'    => $test->status,
                'is_canceled'    => $test->is_canceled,
                'instructions'   => $test->instructions,
                'total_points'   => $totalQuestionPoints,
                'total_students' => $totalStudents,
                'created_by'     => $test->creator->first_name . ' ' . $test->creator->last_name,

                'sections' => $sections->map(function ($section) {
                    return [
                        'section_id'   => $section->id,
                        'section_name' => $section->name,
                        'questions'    => $section->questions->map(function ($mq) {
                            return [
                                'pivot_id'  => $mq->id,
                                'marks'     => $mq->marks,
                                'order'     => $mq->order,
                                'question'  => [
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

    return view('backend.admin.do-test-result.index', [
        'data' => $tests
    ]);
}

    

    

public function problems($id)
{
    // print_r("vfdgvdfg"); die;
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

    // ✅ Map Invitations + Calculate Scores
    $data['invitations'] = $invitations->map(function ($inv) use ($id) {
        $status = 'pending';
        $totalScore = 0;

        // 🧮 Get user's answers
        if (!empty($inv->user_id)) {
            $answers = DB::table('test_answers')
                ->where('test_id', $id)
                ->where('user_id', $inv->user_id)
                ->get();

            foreach ($answers as $ans) {
                // ✅ 1️⃣ If subjective marks manually given
                if (!is_null($ans->marks) && $ans->marks > 0) {
                    $totalScore += $ans->marks;
                    continue;
                }

                // ✅ 2️⃣ Otherwise check for objective correctness
                $correctOption = DB::table('manage_question_options')
                    ->where('question_id', $ans->question_id)
                    ->where('is_correct', 1)
                    ->value('option_text');

                $marks = DB::table('manage_questions')
                    ->where('id', $ans->question_id)
                    ->value('marks') ?? 0;

                if ($correctOption && trim(strtolower($correctOption)) === trim(strtolower($ans->selected_option))) {
                    $totalScore += $marks;
                }
            }
        }

        // 🧩 Determine Status
        if ($inv->is_submitted) {
            $status = 'completed';

        $testinviteData = \App\Models\TestInvitation::findOrFail($inv->id);
        $testinviteData->status = 'accepted';
        $testinviteData->save();

        } elseif (!$inv->is_submitted && $inv->total_attempted > 0) {
            $status = 'currently-taking';
        } elseif ($inv->invite_status === 'expired') {
            $status = 'expired';
        }

        return [
            'id' => $inv->user_id,
            'email' => $inv->email,
            'name' => $inv->name,
            'token' => $inv->token,
            'status' => $status,
            'score' => $totalScore,
            'submitted_at' => $inv->submitted_at ?? null,
            'created_at' => $inv->created_at,
            'inviteid' => $inv->id,
        ];
    });

    // ✅ Pagination Info
    $data['current_page'] = $invitations->currentPage();
    $data['last_page'] = $invitations->lastPage();
    $data['per_page'] = $invitations->perPage();
    $data['links'] = $invitations->links('pagination::simple-bootstrap-5')->render();

    return view('backend.admin.do-test-result.problems', compact('data'));
}





 
   

// ======== Small private helper to send simple HTML mail via your PHPMailer setup ========
private function sendSimpleMail(string $email, ?string $name, string $subject, string $html)
{
    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->SMTPDebug = 2; // SMTP connection ka detail dekhne ke liye
        $mail->Debugoutput = 'error_log';
        $mail->Host       = env('MAIL_HOST');
        $mail->SMTPAuth   = true;
        $mail->Username   = env('MAIL_USERNAME');
        $mail->Password   = env('MAIL_PASSWORD');
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS; // tls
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

public function sendExpertEmail(Request $request, BulkEmailService $mailService)
{
    $candidateIds = explode(',', $request->candidate_ids ?? '');
    $message = $request->message ?? '';
    $subject = "Message from Expert JMIQ"; // You can customize subject

    if (empty($candidateIds) || empty($message)) {
        return response()->json(['status' => 'error', 'message' => 'Candidates or message missing'], 400);
    }

    // Fetch emails & names from DB
    $candidates = \DB::table('test_invitations')
    ->whereIn('id', $candidateIds)
    ->pluck('name', 'email');

    if ($candidates->isEmpty()) {
        return response()->json(['status' => 'error', 'message' => 'No valid candidates found'], 404);
    }

    // Send bulk email
    $mailService->sendBulkEmail($candidates->toArray(), $subject, $message);

    return response()->json(['status' => 'success', 'message' => 'Email sent successfully!']);
}


}