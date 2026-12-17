<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TutionClass;
use App\Models\Subject;
use App\Models\StudentNotification;
use Razorpay\Api\Api;
use App\Models\ClassSubscription;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;



class StudentController extends Controller
{
    public function upcoming_classes(Request $request)
    {
        $user = auth()->user();

        $query = TutionClass::with('subject');

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('topic_title')) {
            $query->where('topic_title', 'like', '%' . $request->topic_title . '%');
        }

        $tutionClass = $query->get();

        $userSubscriptions = ClassSubscription::where('user_id', $user->id)->get();

        $bookedClassIds = $userSubscriptions->pluck('tution_class_id')->toArray();

        $bookedClasses = $userSubscriptions->mapWithKeys(function ($item) {
            $slot = str_replace(' ', '', $item->prefered_slot); // remove spaces
            [$startTime, $endTime] = explode('-', $slot);

            return [
                $item->tution_class_id => [
                    'start' => Carbon::parse($item->prefered_date . ' ' . $startTime),
                    'end'   => Carbon::parse($item->prefered_date . ' ' . $endTime),
                ]
            ];
        });

        $classes = range(1, 12);
        $subjects = Subject::where('status', 1)
                    ->orderBy('title', 'asc') 
                    ->get();

        return view('frontend.profile.student-dashboard.upcoming-classes', compact('tutionClass', 'classes', 'subjects', 'bookedClassIds', 'bookedClasses'));
    }


    public function class_details($id)
    {
        $user = auth()->user();

        $tutionClass = TutionClass::with('subject')->findOrFail($id);

        $userSubscriptions = ClassSubscription::where('user_id', $user->id)
            ->where('tution_class_id', $tutionClass->id)
            ->get(['prefered_date', 'prefered_slot', 'payment_method', 'amount_paid']);

        $bookedSlots = $userSubscriptions->map(function ($sub) {

            $slot = str_replace(' ', '', $sub->prefered_slot);
            [$startTime, $endTime] = explode('-', $slot);

            return [
                'date' => $sub->prefered_date,
                'slot' => $sub->prefered_slot,
                'payment_method' => $sub->payment_method,
                'amount_paid' => $sub->amount_paid,
                'start' => Carbon::parse($sub->prefered_date.' '.$startTime),
                'end'   => Carbon::parse($sub->prefered_date.' '.$endTime),
            ];
        });

        $slots = json_decode($tutionClass->booking_slots, true);

        return view('frontend.profile.student-dashboard.class-details',
            compact('tutionClass', 'bookedSlots', 'slots'));
    }




    public function classesSubscribe(Request $request, $id)
    {
        $user = auth()->user(); 
        $walletBalance = $user->balance;
        $userdata = User::with('country')->find($user->id);
        $tutionClass = TutionClass::findOrFail($id);

        $isIndia  = ($userdata->country->name ?? '') === 'India';
        $currency = $isIndia ? 'INR' : 'USD';
        $amount   = $isIndia ? $tutionClass->price_inr : $tutionClass->price_usd;

        $method         = 'razorpay';
        $walletUsed     = 0;
        $razorpayAmount = $amount;
        $finalAmount    = $amount;

        if ($walletBalance >= $amount) {
            $user->balance -= $amount;
            $user->save();

            ClassSubscription::create([ 
                'user_id'          => $user->id,
                'tution_class_id'  => $tutionClass->id,
                'prefered_date'    => $request->preferred_date,
                'prefered_slot'    => $request->preferred_slot,
                'payment_method'   => 'wallet',
                'amount_paid'      => $amount,
                'wallet_used'      => $amount,
                'currency'         => $currency,
                'order_id'         => null,
                'payment_status'   => 'paid',
                'payment_id'       => null,
                'payment_response' => null,
            ]);

            $preferredDate = $request->preferred_date;         
            $preferredSlot = $request->preferred_slot;  

            $formattedDate = $preferredDate ? Carbon::parse($preferredDate)->format('d M Y') : 'N/A';

            $slotParts = explode('-', $preferredSlot ?? '');
            $fromTime = $slotParts[0] ?? null;
            $toTime   = $slotParts[1] ?? null;

           $formattedFrom = $fromTime ? Carbon::parse("{$preferredDate} {$fromTime}")->format('h:i A') : 'N/A'; 
            $formattedTo   = $toTime ? Carbon::parse("{$preferredDate} {$toTime}")->format('h:i A') : null;

            if ($formattedTo) {
                $notificationMessage = "Congratulations! You have booked the \"{$tutionClass->topic_title}\" class for {$formattedDate} from {$formattedFrom} to {$formattedTo}.";
            } else {
                $notificationMessage = "Congratulations! You have booked the \"{$tutionClass->topic_title}\" class for {$formattedDate} at {$formattedFrom}.";
            }

            // send notification
            sendStudentNotification(
                $user->id,
                'Tuition Class Booked',
                $notificationMessage
            );

            return redirect()
                ->route('student.upcoming-classes')
                ->with('success', 'Slot booked successfully using wallet!');
        }

        if ($walletBalance > 0) {
            $method         = 'wallet+razorpay';
            $walletUsed     = $walletBalance;
            $razorpayAmount = $amount - $walletBalance;
            $finalAmount    = $razorpayAmount;

            $user->balance = 0;
            $user->save();
        }

        $amountInSubunits = $razorpayAmount * 100;

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $order = $api->order->create([
            'receipt'         => Str::uuid(),
            'amount'          => $amountInSubunits,
            'currency'        => $currency,
            'payment_capture' => 1,
        ]);

        return view('frontend.profile.student-dashboard.class_subscribe', [
            'tutionClass'      => $tutionClass,
            'currency'         => $currency,
            'amount'           => $amount,
            'finalAmount'      => $finalAmount,
            'amountInSubunits' => $amountInSubunits,
            'walletUsed'       => $walletUsed,
            'method'           => $method,
            'user'             => $user,
            'razorpayKey'      => env('RAZORPAY_KEY'),
            'razorpayOrderId'  => $order['id'],
            'prefered_date'    => $request->prefered_date,
            'prefered_slot'    => $request->prefered_slot,
        ]);
    }

    public function classPaymentSuccess(Request $request)
    {
        $user = auth()->user();

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature,
            ]);
        } catch (\Throwable $e) {
            Log::error('Razorpay verification failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors('Payment verification failed. Please contact support.');
        }

        $walletUsed = floatval($request->wallet_used);
        if ($walletUsed > 0 && $user->balance >= $walletUsed) {
            $user->balance -= $walletUsed;
            $user->save();
        }

        $tutionId = $request->tution_class_id ;
        $tutionClass = TutionClass::findOrFail($tutionId);

        ClassSubscription::create([
            'user_id'          => $user->id,
            'tution_class_id'  => $request->tution_class_id,
            'prefered_date'    => $request->prefered_date,
            'prefered_slot'    => $request->prefered_slot,
            'payment_method'   => $request->payment_method ?? 'razorpay',
            'amount_paid'      => $request->amount,
            'wallet_used'      => $walletUsed,
            'currency'         => $request->currency ?? 'INR',
            'order_id'         => $request->razorpay_order_id,
            'payment_status'   => 'paid',
            'payment_id'       => $request->razorpay_payment_id,
            'payment_response' => json_encode($request->all()),
        ]);

        $preferredDate = $request->prefered_date;         
        $preferredSlot = $request->prefered_slot;  

       $formattedDate = $preferredDate ? Carbon::parse($preferredDate)->format('d M Y') : 'N/A'; 

        $slotParts = explode('-', $preferredSlot ?? '');
        $fromTime = $slotParts[0] ?? null;
        $toTime   = $slotParts[1] ?? null;

        $formattedFrom = $fromTime ? Carbon::parse("{$preferredDate} {$fromTime}")->format('h:i A') : 'N/A'; 
        $formattedTo   = $toTime ? Carbon::parse("{$preferredDate} {$toTime}")->format('h:i A') : null; 

       if ($formattedTo) {
           echo  $notificationMessage = "Congratulations! You have booked the \"{$tutionClass->topic_title}\" class for {$formattedDate} from {$formattedFrom} to {$formattedTo}.";
        } else {
            echo $notificationMessage = "Congratulations! You have booked the \"{$tutionClass->topic_title}\" class for {$formattedDate} at {$formattedFrom}.";
        }

        sendStudentNotification(
            $user->id,
            'Tuition Class Booked',
            $notificationMessage
        );

        Log::info('Class payment successful', [
            'user_id' => $user->id,
            'class_id' => $request->tution_class_id,
            'payment_id' => $request->razorpay_payment_id,
        ]);

        return redirect()
            ->route('student.upcoming-classes')
            ->with('success', 'Payment successful! Class has been booked successfully.');
    }

    public function liveTutionClass(Request $request, $id)
    {
        $currentUser = auth()->user();

        if (!$currentUser) {
            dd('Please login first.');
        }

        $liveClass = TutionClass::with('subject')->where('room_id', $id)->first();

        if (!$liveClass) {
            dd('Invalid class link.');
        }

        $subscription = ClassSubscription::where('user_id', $currentUser->id)
            ->where('tution_class_id', $liveClass->id)
            ->first();

        if (!$subscription) {
            dd('You are not subscribed to this class.');
        }

        $preferredDate = $subscription->prefered_date;
        $preferredSlot = $subscription->prefered_slot;

        if (!$preferredDate || !$preferredSlot) {
            dd('Preferred class date or slot not found.');
        }

        [$fromTime, $toTime] = explode('-', $preferredSlot . '-');

        $from = Carbon::parse("$preferredDate $fromTime");
        $to = Carbon::parse("$preferredDate $toTime");
        $now = Carbon::now();

        if ($now->lessThan($from)) {
            $formattedDate = Carbon::parse($preferredDate)->format('d M Y');
            $formattedFrom = $from->format('h:i A');
            $formattedTo = $to->format('h:i A');
            dd("You can join this class only on {$formattedDate} between {$formattedFrom} - {$formattedTo}.");
        }

        if ($now->greaterThan($to)) {
            dd('This class link has expired.');
        }

        $role = $currentUser->user_type;
        $room = $liveClass->room_id;
        $username = $currentUser->name . '-' . uniqid();

        return view('frontend.profile.student-dashboard.live-classes', [
            'role'      => $role,
            'room'      => $room,
            'username'  => $username,
            'liveClass' => $liveClass,
        ]);
    }

    public function student_dashboard(){

        $purchased_course = $this->course->activeCourses([
            'my_course' => 1,
            'user_id'   => auth()->user()->id,
            'paginate'  => 6,
        ]);
        $courceId = $this->course->activeCoursesIDs([
            'my_course' => 1,
            'user_id'   => auth()->user()->id,
        ]);



        $ids      = collect($courceId)->flatten()->toArray();

        $testdata = Test::with('cdata')
                ->withSum('sections', 'duration')
            ->whereIn('course_id', $ids)->where('audience', auth()->user()->education)
            ->paginate(10);

        $currentUser = auth()->user();
        $userSubscriptions = ClassSubscription::where('user_id', $currentUser->id)->pluck('tution_class_id')->toArray();
        $tutionClass = TutionClass::with('subject')
        ->whereIn('id', $userSubscriptions)
        ->get();

        $subscriptions = ClassSubscription::with(['tutionClass.subject'])
            ->where('user_id', $currentUser->id)
            ->get();

        $data =   [
            'tests'        =>$testdata,
            'purchased_course'        =>$purchased_course,
            'tutionClass'        =>$tutionClass,
            'userSubscriptions'      =>$userSubscriptions,
            'subscriptions'      =>$subscriptions,
        ];

        return view('frontend.profile.profile_dashboard_student', $data);
    }

    public function subscribed_classes(){
        $currentUser = auth()->user();
        $userSubscriptions = ClassSubscription::where('user_id', $currentUser->id)->pluck('tution_class_id')->toArray();
        $tutionClass = TutionClass::with('subject')
            ->whereIn('id', $userSubscriptions)
            ->get();

        $subscriptions = ClassSubscription::with(['tutionClass.subject'])
                        ->where('user_id', $currentUser->id)
                        ->get();

        return view('frontend.profile.student-dashboard.subscribed-classes', compact('subscriptions'));
    }

    public function studentNotifications()
    {
        $userId = auth()->id();

        $notifications = StudentNotification::where('user_id', $userId)
            ->where('is_deleted', 'no')
            ->orderBy('created_at', 'desc')
            ->get();

        $hasUnread = StudentNotification::where('user_id', $userId)
            ->where('is_deleted', 'no')
            ->where('status', 'unread')
            ->exists(); 

        return view('frontend.profile.student-dashboard.student-notifications', compact('notifications', 'hasUnread'));
    }
    public function notifications_store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        StudentNotification::create([
            'title'       => $request->title,
            'description' => $request->description,
            'user_id'     => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Notification created successfully.');
    }

    public function notifications_changeStatus($id, $status)
    {
        $notification = StudentNotification::where('user_id', auth()->id())->findOrFail($id);

        if (!in_array($status, ['read', 'unread'])) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        $notification->update(['status' => $status]);

        return redirect()->back()->with('success', 'Notification status updated.');
    }

    public function notifications_destroy($id)
    {
        $notification = StudentNotification::where('user_id', auth()->id())->findOrFail($id);

        $notification->update(['is_deleted' => 'yes']);

        return redirect()->back()->with('success', 'Notification deleted.');
    }

    /* mark all notification as read */
    public function notifications_markAllRead()
    {
        StudentNotification::where('user_id', auth()->id())
            ->where('is_deleted', 'no')
            ->update(['status' => 'read']);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    /* mark all notification as unread */
    public function notifications_markAllUnRead()
    {
        StudentNotification::where('user_id', auth()->id())
            ->where('is_deleted', 'no')
            ->update(['status' => 'unread']);

        return redirect()->back()->with('success', 'All notifications marked as unread.');
    }

    /* delete all notification (soft delete) */
    public function notifications_deleteAll()
    {
        StudentNotification::where('user_id', auth()->id())
            ->update(['is_deleted' => 'yes']);

        return redirect()->back()->with('success', 'All notifications deleted.');
    }


}
