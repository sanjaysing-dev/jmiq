<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\TutionClass;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;
use App\DataTables\LectureSubscriptionDataTable;
use App\DataTables\AdminLiveTutionClassDatatable;
use App\DataTables\TutionClassSubscriptionDataTable;


class LectureSlotController extends Controller
{
    public function slotIndex(LectureSubscriptionDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.lecture-slot.index');
    }

    public function tutionClassSlotBooking(TutionClassSubscriptionDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.lecture-slot.tution-classes');
    }
    

    public function liveAdminTutionClasses(AdminLiveTutionClassDatatable $dataTable)
    {
        return $dataTable->render('backend.admin.lecture-slot.live-classes');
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

        if (empty($liveClass->booking_slots)) {
            dd('No slot information found for this class.');
        }

        $slots = json_decode($liveClass->booking_slots, true);

        if (!is_array($slots) || empty($slots)) {
            dd('Invalid slot data format.');
        }

        $now = Carbon::now();
        $allowed = false;
        $nextSlotMessage = null;
        $expiredMessage = null;

        foreach ($slots as $slot) {
            if (empty($slot['from']) || empty($slot['to'])) {
                continue;
            }

            $from = Carbon::parse($slot['from']);
            $to = Carbon::parse($slot['to']);

            $formattedFrom = $from->format('h:i A');
            $formattedTo = $to->format('h:i A');

            if ($now->between($from, $to)) {
                $allowed = true;
                break;
            }

            if ($now->lessThan($from)) {
                $nextSlotMessage = "You can start the class at {$formattedFrom} - {$formattedTo}.";
                break; 
            }

            $expiredMessage = "Slot time is over for the day ({$formattedFrom} - {$formattedTo}).";
        }

        if (!$allowed) {
            if ($nextSlotMessage) {
                dd($nextSlotMessage);
            }

            if ($expiredMessage) {
                dd($expiredMessage);
            }

            dd('No valid slot available to start the class right now.');
        }

        $role = $currentUser->user_type;
        $room = $liveClass->room_id;
        $room = trim($room);
        $username = $currentUser->name . '-' . uniqid();

        return view('backend.admin.lecture-slot.start-class', [
            'role'      => $role,
            'room'      => $room,
            'username'  => $username,
            'liveClass' => $liveClass,
        ]);
    }


}
