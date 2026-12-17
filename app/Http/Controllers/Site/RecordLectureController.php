<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Checkout;
use App\Models\Course;
use App\Models\Enroll;
use App\Models\LectureChatUser;
use App\Models\Mark;
use App\Models\NotificationBadge;
use App\Models\PreRecordedLecture;
use App\Models\PreRecordedTranning;
use App\Models\PurchasedLecture;
use App\Models\StudentSuggestion;
use App\Models\SubscriptionModule;
use App\Models\Test;
use App\Models\Testattempts;
use App\Models\Tranningmessage;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;
use Vimeo\Vimeo;

class RecordLectureController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('preRecordedLectures')
            ->whereHas('enrolls.checkout', function ($query) {
                $query->where('status', 1)
                    ->where('user_id', auth()->id());
            })
            ->where('is_private', 0)
            ->active()
            ->paginate(setting('paginate'));
        return view('frontend.profile.prereordlecture.index', compact('courses'));
    }

    public function recoredLectures()
    {
        checkModuleSubscription('Achieve 360 Full Package');
        $user = auth()->user();

        $purchasedCourseIds = Course::whereHas('enrolls.checkout', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->where('status', 1);
        })->pluck('id')->toArray();

        $lectures = PreRecordedLecture::with('course')
            ->whereIn('course_id', $purchasedCourseIds)
            ->paginate(10);

        $courses = Course::whereIn('id', $purchasedCourseIds)->get();

        return view('frontend.profile.prereordlecture.record-lectures', compact('lectures', 'courses'));
    }

    public function show($courseId)
    {
        checkModuleSubscription('Achieve 360 Full Package');
        $course   = Course::with('preRecordedLectures')->findOrFail($courseId);
        $lectures = $course->preRecordedLectures;

        $user      = auth()->user();
        $purchased = [];

        if ($user) {
            $purchased = PurchasedLecture::where('user_id', $user->id)
                ->where('payment_status', 'success')
                ->pluck('lecture_id')
                ->toArray();
        }
        $userdata = User::with('country')->where('id', $user->id)->first();
        return view('frontend.profile.prereordlecture.show', compact('course', 'lectures', 'purchased', 'userdata'));
    }

    public function moduleList()
    {
        $modules = SubscriptionModule::where('end_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->get();

        return view('frontend.profile.prereordlecture.subscription', compact('modules'));
    }

    public function buy(Request $request, $id)
    {
        $mid           = SubscriptionModule::findOrFail($id);
        $coursedata    = Course::find($mid->course_id);
        $user          = auth()->user();
        $walletBalance = $user->balance;
        $userdata      = User::with('country')->where('id', $user->id)->first();
        $years         = (int) $request->input('years', 1);

        $alreadySubscribed = PurchasedLecture::where('user_id', $user->id)
            ->where('lecture_id', $mid->id)
            ->where('payment_status', 'success')
            ->whereDate('start_date', '<=', Carbon::now())
            ->whereDate('end_date', '>=', Carbon::now())
            ->exists();

        if ($alreadySubscribed) {
            return redirect()->back()->with('error', 'You are already subscribed to this module.');
        }

        if (isset($userdata->country)) {
            if ($userdata->country->name == "India") {
                $currency = 'INR';
                $amount   = $coursedata->price * $years;
            } else {
                $currency = 'USD';
                $amount   = $coursedata->coursePriceusd * $years;
            }
        } else {
            $currency = 'USD';
            $amount   = $coursedata->coursePriceusd * $years;
        }

        $startDate = Carbon::now(); // or a fixed module start date
        $endDate   = $startDate->copy()->addYears($years);

        $payableAmount = $amount;

        // CASE 1: Full wallet payment
        if ($walletBalance >= $amount) {
            // Deduct from wallet
            $user->balance -= $amount;
            $user->save();

            // Mark lecture as purchased
            $purchase = PurchasedLecture::create([
                'user_id'        => $user->id,
                'lecture_id'     => $mid->id,
                'amount_paid'    => $amount,
                'payment_method' => 'wallet',
                'payment_status' => 'success',
                'currency'       => $currency,
                'order_id'       => null,
                'wallet_used'    => $amount,
                'start_date'     => $startDate,
                'end_date'       => $endDate,
            ]);

            return redirect()->route('my-profile')->with('success', 'Payment successful!');

        }

        // CASE 2: Partial Wallet + Razorpay
        if ($walletBalance > 0) {
            $method = "wallet+razorpay";
        } else {
            $method = "razorpay";
        }
        $remainingAmount = $amount - $walletBalance;
        $razorpayAmount  = $remainingAmount; // Razorpay uses paise/cents

        // Save initial purchase record
        $purchase = PurchasedLecture::create([
            'user_id'        => $user->id,
            'lecture_id'     => $mid->id,
            'amount_paid'    => $walletBalance, // only wallet part for now
            'payment_method' => $method,
            'payment_status' => 'pending',
            'currency'       => $currency,
            'order_id'       => null,
            'wallet_used'    => $walletBalance,
            'start_date'     => $startDate,
            'end_date'       => $endDate,
        ]);

        // Create Razorpay order for the remaining amount
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $order = $api->order->create([
            'receipt'         => 'lecture_' . $mid->id . '_' . time(),
            'amount'          => $razorpayAmount * 100,
            'currency'        => $currency,
            'payment_capture' => 1,
        ]);

        // Update order ID on purchase
        $purchase->update([
            'order_id' => $order['id'],
        ]);

        return view('frontend.profile.prereordlecture.razorpay', [
            'order'       => $order,
            'lecture'     => $mid,
            'currency'    => $currency,
            'amount'      => $remainingAmount,
            'user'        => $user,
            'purchase'    => $purchase,
            'razorpayKey' => env('RAZORPAY_KEY'),
            'ramount'     => $razorpayAmount,
        ]);
    }

    public function watch($id)
    {
        $lecture = PreRecordedLecture::findOrFail($id);
        $user    = auth()->user();

        $hasPurchasedCourse = Course::where('id', $lecture->course_id)
            ->whereHas('enrolls.checkout', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', 1);
            })->exists();
        NotificationBadge::firstOrCreate([
            'user_id'     => Auth::id(),
            'module_name' => 'pre-record-lectures',
            'module_id'   => $id,
        ]);
        $badgeCount1 = NotificationBadge::where('user_id', Auth::id())
            ->where('module_name', 'upcoming-updates') // or whatever module
            ->count();
        if (! $hasPurchasedCourse) {
            return redirect()->back()->with('error', 'You are not authorized for this lecture.');
        }

        // Extract Vimeo ID
        preg_match('/vimeo\.com\/(\d+)/', $lecture->video_path, $matches);
        $vimeoId  = $matches[1] ?? null;
        $duration = null;

        if ($vimeoId) {
            $vimeo = new Vimeo(
                env('VIMEO_CLIENT_ID'),
                env('VIMEO_CLIENT_SECRET'),
                env('VIMEO_ACCESS_TOKEN')
            );

            $response = $vimeo->request("/videos/$vimeoId?fields=duration");

            if (! empty($response['body']['duration'])) {
                $durations = $response['body']['duration']; // in seconds
            }

            if ($durations !== null) {
                $hours     = floor($durations / 3600);
                $minutes   = floor(($durations % 3600) / 60);
                $durations = $durations % 60;
                $duration  = ($hours > 0 ? $hours . ':' : '') . sprintf('%02d:%02d', $minutes, $durations);
            }
        }

        return view('frontend.profile.prereordlecture.watch', compact('lecture', 'vimeoId', 'duration', 'badgeCount1'));
    }

    public function paymentSuccess(Request $request)
    {
        $purchase = PurchasedLecture::findOrFail($request->purchase_id);
        $lecture  = SubscriptionModule::find($purchase->lecture_id);

        // Verify Razorpay signature (optional but recommended)
        $api        = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $attributes = [
            'razorpay_order_id'   => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature'  => $request->razorpay_signature,
        ];

        try {
            $api->utility->verifyPaymentSignature($attributes);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            $purchase->update([
                'payment_status'   => 'failed',
                'amount_paid'      => $request->amount,
                'payment_id'       => $request->razorpay_payment_id,
                'payment_response' => $request->razorpay_signature,

            ]);
            return back()->withErrors('Payment verification failed.');
        }

        $user          = auth()->user();
        $user->balance = 0;
        $user->save();

        // Update purchase record
        $purchase->update([
            'payment_status'   => 'success',
            'amount_paid'      => $request->amount,
            'payment_id'       => $request->razorpay_payment_id,
            'payment_response' => $request->razorpay_signature,

        ]);

        $data = [
            'user_id'                 => auth()->user()->id,
            'billing_address'         => $user->address,
            'shipping_address'        => $user->address,
            'trx_id'                  => $request->razorpay_payment_id,
            'sub_total'               => $request->amount,
            'tax'                     => 0,
            'discount'                => 0,
            'shipping_cost'           => 0,
            'coupon_discount'         => 0,
            'system_commission'       => 0,
            'organization_commission' => 0,
            'total_amount'            => $request->amount,
            'payable_amount'          => $request->amount,
            'invoice_no'              => 'INV-001',
            'invoice_date'            => now(),
            'payment_type'            => 'online',
            'payment_details'         => 'Paid via Razorpay',
            'offline_method_id'       => null,
            'status'                  => 1,
        ];
        $choutdata = Checkout::create($data);

        $checkout = [
            'checkout_id'             => $choutdata->id,
            'price'                   => $request->amount,
            'quantity'                => 1,
            'coupon_discount'         => 0,
            'discount'                => 0,
            'tax'                     => 0,
            'shipping_cost'           => 0,
            'sub_total'               => 0,
            'enrollable_id'           => $lecture->course_id,
            'complete_details'        => 'Some extra data',
            'complete_count'          => 1,
            'enrollable_type'         => 'App\Models\Course',
            'organization_commission' => 0,
            'system_commission'       => 0,
        ];
        Enroll::insert($checkout);

        return redirect()->route('my-profile')->with('success', 'Payment successful and lecture unlocked!');
    }

    public function languageTranning()
    {
        checkModuleSubscription('Achieve 360 Full Package');
        $lectures = PreRecordedTranning::all();
        return view('frontend.profile.prerecordTranning.index', compact('lectures'));
    }

    public function showTranning($id)
    {
        checkModuleSubscription('Achieve 360 Full Package');
        $user    = auth()->user();
        $lecture = PreRecordedTranning::findOrFail($id);
        $module  = SubscriptionModule::firstWhere('module_name', 'Achieve 360 Full Package');

        preg_match('/vimeo\.com\/(\d+)/', $lecture->video_path, $matches);
        $vimeoId  = $matches[1] ?? null;
        $duration = null;

        if ($vimeoId) {
            $vimeo = new Vimeo(
                env('VIMEO_CLIENT_ID'),
                env('VIMEO_CLIENT_SECRET'),
                env('VIMEO_ACCESS_TOKEN')
            );

            $response = $vimeo->request("/videos/$vimeoId?fields=duration");

            if (! empty($response['body']['duration'])) {
                $durations = $response['body']['duration']; // in seconds
            }

            if ($durations !== null) {
                $hours     = floor($durations / 3600);
                $minutes   = floor(($durations % 3600) / 60);
                $durations = $durations % 60;
                $duration  = ($hours > 0 ? $hours . ':' : '') . sprintf('%02d:%02d', $minutes, $durations);
            }
        }

        $chatMembership = LectureChatUser::firstWhere([
            'lecture_id' => $id,
            'user_id'    => $user->id,
            'status'     => 'joined',
        ]);
        $chatAccess = boolval($chatMembership);

        $participants = collect();
        $messages     = collect();
        if ($chatAccess) {
            $groupId = $chatMembership->group_id;
            $members = LectureChatUser::where('lecture_id', $id)
                ->where('group_id', $groupId)
                ->where('status', 'joined')
                ->with('user')->get();
            $participants = $members->pluck('user');
            $messages     = Tranningmessage::where('training_id', $id)
                ->whereIn('user_id', $participants->pluck('id'))
                ->with('user')->latest()->limit(50)->get()->reverse();
            if (! empty($module) && ! empty($module->course_id)) {
                $availableUsers = User::
                    join('checkouts', 'users.id', '=', 'checkouts.user_id')
                    ->join('enrolls', 'checkouts.id', '=', 'enrolls.checkout_id')
                    ->where('users.id', '!=', $user->id)
                    ->where('checkouts.status', 1)
                    ->where('enrolls.enrollable_id', $module->course_id)
                    ->when($chatAccess, function ($query) use ($id, $groupId) {
                        return $query->whereNotIn('users.id', function ($sub) use ($id, $groupId) {
                            $sub->select('user_id')
                                ->from('lecture_chat_users')
                                ->where('lecture_id', $id)
                                ->where('group_id', $groupId)
                                ->where('status', 'joined');
                        });
                    })
                    ->select('users.*')
                    ->distinct()
                    ->get();
            } else {
                $availableUsers = collect();
            }
        } else {
            if (isset($module) && ! empty($module->course_id)) {
                $availableUsers = User::
                    join('checkouts', 'users.id', '=', 'checkouts.user_id')
                    ->join('enrolls', 'checkouts.id', '=', 'enrolls.checkout_id')
                    ->where('users.id', '!=', $user->id)
                    ->where('checkouts.status', 1)
                    ->where('enrolls.enrollable_id', $module->course_id)
                    ->select('users.*')
                    ->distinct()
                    ->get();
            } else {
                $availableUsers = collect();
            }

        }

        $groupId = $chatMembership?->group_id;

        return view('frontend.profile.prerecordTranning.watch', compact(
            'lecture', 'chatAccess',
            'participants', 'messages',
            'availableUsers', 'vimeoId', 'groupId'
        ));
    }

    public function addParticipant(Request $request, $id)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $inviter = auth()->user();

        $existingJoin = LectureChatUser::where('lecture_id', $id)
            ->where('user_id', $inviter->id)
            ->where('status', 'joined')->first();
        if ($existingJoin) {
            $groupId = $existingJoin->group_id;
        } else {
            $groupId = uniqid();
            LectureChatUser::updateOrCreate(
                ['lecture_id' => $id, 'user_id' => $inviter->id],
                ['group_id' => $groupId, 'status' => 'joined']
            );
        }

        $invite =LectureChatUser::updateOrCreate(
            ['lecture_id' => $id, 'user_id' => $request->user_id],
            ['group_id' => $groupId, 'status' => 'pending']
        );

         return response()->json([
            'success' => true,
            'invite_id' => $invite->id,
            'group_id' => $groupId,
            'lecture_title' => $request->lecturetitle,
        ]);
    

    }

    public function respondInvite(Request $request)
    {
        $request->validate([
            'action' => 'required',
        ]);

        $invite = LectureChatUser::findOrFail($request->invite_id);
        $user   = auth()->user();

        if ($request->action == 'accept') {

            LectureChatUser::where('user_id', $user->id)
                ->where('lecture_id', $invite->lecture_id)
                ->delete();
            Tranningmessage::where('user_id', $user->id)
                ->where('training_id', $invite->lecture_id)
                ->delete();

            LectureChatUser::updateOrCreate(
                [
                    'user_id'    => $user->id,
                    'lecture_id' => $invite->lecture_id,
                    'group_id'   => $invite->group_id, // This can be a TEXT field
                ],
                [
                    'status' => 'joined',
                ]
            );

            return response()->json(['success' => true]);
        }

        LectureChatUser::where('user_id', $user->id)
            ->where('lecture_id', $invite->lecture_id)
            ->where('group_id', $invite->group_id)
            ->delete();

        return response()->json(['success' => false]);
    }

    public function sendMessage(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $user = auth()->user();

        $group = LectureChatUser::where('lecture_id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'joined')
            ->first();

        if (! $group) {
            // Join a new group if not already joined
            $group = LectureChatUser::create([
                'lecture_id' => $id,
                'user_id'    => $user->id,
                'group_id'   => uniqid(),
                'status'     => 'joined',
            ]);
        }

        $message = Tranningmessage::create([
            'training_id' => $id,
            'user_id'     => $user->id,
            'group_id'    => $group->group_id,
            'message'     => $request->message,
        ]);

        return response()->json(['success' => true]);
    }

    public function checkInvitations($id)
    {
        $user = auth()->user();

        $invitation = LectureChatUser::where('user_id', $user->id)
            ->where('lecture_id', $id)
            ->where('status', 'pending')
            ->first();

        if ($invitation) {
            return response()->json([
                'show'       => true,
                'lecture_id' => $invitation->lecture_id,
                'group_id'   => $invitation->group_id,
            ]);
        }

        return response()->json(['show' => false]);
    }

    public function checkInvitation()
    {
        $user = auth()->user();

        $invitations = LectureChatUser::with(['lecture'])
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->get();

        $formatted = $invitations->map(function ($invite) {
            return [
                'id'            => $invite->id,
                'lecture_id'    => $invite->lecture_id,
                'lecture_title' => $invite->lecture->title ?? 'Untitled',
                'group_id'      => $invite->group_id,
            ];
        });

        return response()->json([
            'success'     => true,
            'invitations' => $formatted,
        ]);
    }

    public function showGuide($id)
    {
        checkModuleSubscription('Achieve 360 Full Package');
        // Fetch user
        $user = User::findOrFail($id);

        // Fetch all test attempts by user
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

        return view('frontend.profile.prerecordTranning.report', compact(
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
}
