<?php

namespace App\Http\Controllers;

use App\Models\AchieveStudent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AchieveStudentController extends Controller
{
    public function __construct()
    {
        // ensure user is authenticated
        $this->middleware('auth');
    }

    /**
     * Show the multi-step student form (prefilled if data exists)
     */
   public function showForm(Request $request)
{
     checkModuleSubscription('Achieve 360 Full Package');
    $userId = auth()->id();

    // Determine which month to show (default: current month)
    $monthYear = $request->input('month_year') ?? now()->format('M Y');

    // Try to get current month's record
    $student = AchieveStudent::where('user_id', $userId)
        ->where('month_year', $monthYear)
        ->first();

    // 🧩 If current month has no data → fetch previous month’s data
    if (!$student) {
        $previousMonth = now()->subMonth()->format('M Y');

        $previousRecord = AchieveStudent::where('user_id', $userId)
            ->where('month_year', $previousMonth)
            ->first();

        // Clone previous month's record (without saving)
        if ($previousRecord) {
            // create a copy without ID or timestamps
            $student = $previousRecord->replicate();
            $student->exists = false;
            $student->month_year = $monthYear; // update to current month
        }
    }

    return view('frontend.achieve_student.form', compact('student', 'monthYear'));
}


    /**
     * Store or update student data step-by-step
     */
   public function store(Request $request)
{
     checkModuleSubscription('Achieve 360 Full Package');
    $userId = auth()->id();
    if (!$userId) {
        return response()->json(['error' => 'User not authenticated.'], 403);
    }

    $step = (int) $request->input('step');

    // ==================== VALIDATION RULES ====================
    if ($step === 1) {
        $rules = [
            'full_name' => 'required|string|max:255',
            'class_grade' => ['required', Rule::in(['3','4','5','6','7','8','9','10','11','12'])],
            'school_name' => 'required|string|max:255',
            'dob' => 'required|date|before:today',
            'gender' => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'parent_name' => 'required|string|max:255',
            'parent_contact' => 'required|digits_between:10,15',
            'email' => 'required|email|max:255',
            'city_state' => 'required|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png',
        ];
    } 
   elseif ($step === 2) {
    $rules = [
        // General
        'month_year' => 'required|string|max:20',

        // 📘 Subjects
        'favorite_subjects' => 'required|array|min:1',
        'favorite_subjects.*' => 'string|max:100',
        'interested_subject' => 'required|array|min:1',
        'interested_subject.*' => 'string|max:100',
        'subject_hours' => 'required|array|min:1',
        'subject_hours.*' => 'required|numeric|min:0|max:168', // ✅ per week hours

        // 🗣️ Languages
        'known_languages' => 'required|array|min:1',
        'known_languages.*' => 'string|max:50',
        'language_goal' => 'required|string|max:255',

        // 🎯 Career Goals
        'career_target' => 'required|array|min:1',
        'career_interest_level' => 'required|integer|min:1|max:10',

        // 🏃 Sports
        'favorite_sport' => 'required|array|min:1',
        'favorite_sport.*' => 'string|max:100',
        'sport_hours' => 'required|array|min:1',
        'sport_hours.*' => 'required|numeric|min:0|max:168', // ✅ per week hours

        // 🎨 Hobbies
        'hobbies' => 'required|array|min:1',
        'hobbies.*' => 'string|max:100',
        'hobby_hours' => 'required|array|min:1',
        'hobby_hours.*' => 'required|numeric|min:0|max:168', // ✅ per week hours

        // 💭 Motivation & Ratings
        'motivation_reason' => 'required|string|max:2000',
        'inspiration' => 'nullable|string|max:255',
        'confidence' => 'required|integer|min:1|max:10',
        'time_management' => 'required|integer|min:1|max:10',
        'stress_level' => 'required|integer|min:1|max:10',

        'least_favorite_subjects' => 'nullable|array',
        'learning_modes' => 'nullable|array',

    ];
}
    else {
        return response()->json(['error' => 'Invalid step.'], 400);
    }

    $messages = [
    // 🌟 Subjects
    'subject_hours.*.required' => 'Please enter study hours for each selected subject.',
    'subject_hours.*.min' => 'Each subject must have at least 1 hour.',
    'subject_hours.*.numeric' => 'Please enter a valid number of hours for each subject.',

    // ⚽ Sports
    'sport_hours.*.required' => 'Please enter hours for each selected sport.',
    'sport_hours.*.min' => 'Each sport must have at least 1 hour.',
    'sport_hours.*.numeric' => 'Please enter valid numeric hours for each sport.',

    // 🎨 Hobbies
    'hobby_hours.*.required' => 'Please enter hours for each selected hobby.',
    'hobby_hours.*.min' => 'Each hobby must have at least 1 hour.',
    'hobby_hours.*.numeric' => 'Please enter valid numeric hours for each hobby.',
];


    // ==================== VALIDATION ====================
    $validator = Validator::make($request->all(), $rules, $messages);
    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    // ==================== FETCH OR CREATE STUDENT ====================
    $monthYear = $request->input('month_year') ?? now()->format('M Y');

    $student = AchieveStudent::firstOrNew([
        'user_id' => $userId,
        'month_year' => $monthYear,
    ]);

    if (!$student->exists) {
        $student->student_id = 'AST' . strtoupper(Str::random(6));
    }

    // ==================== ASSIGN FIELDS ====================
    foreach ($request->except(['_token', 'step', 'profile_photo']) as $key => $value) {
    $student->{$key} = $value;
}


    // ==================== PROFILE PHOTO UPLOAD ====================
    if ($request->hasFile('profile_photo')) {
        if ($student->profile_photo && Storage::disk('public')->exists($student->profile_photo)) {
            Storage::disk('public')->delete($student->profile_photo);
        }
        $student->profile_photo = $request->file('profile_photo')->store('profiles', 'public');
    }

    // ==================== SAVE RECORD ====================
    $student->user_id = $userId;
    $student->save();

    // ==================== RETURN RESPONSE ====================
    if ($step === 1) {
        return response()->json(['next' => 2]); // go to step 2
    }

    return response()->json([
        'success' => true,
        'message' => '🎉 Student profile saved successfully for ' . $monthYear,
        'redirect' => route('achieve.student.history'),
    ]);
}


public function history()
{
     checkModuleSubscription('Achieve 360 Full Package');
    $userId = auth()->id();

    $currentMonth = now()->format('M Y'); // e.g., "Nov 2025"

    // Get all previous month records
    $records = AchieveStudent::where('user_id', $userId)
        ->orderByDesc('id')
        ->get(['month_year', 'created_at']);

    // Check if current month record exists
    $hasCurrentMonth = $records->contains('month_year', $currentMonth);

    return view('frontend.achieve_student.history', compact('records', 'currentMonth', 'hasCurrentMonth'));
}


public function viewMonth($month_year)
{
     checkModuleSubscription('Achieve 360 Full Package');
    $userId = auth()->id();

    // Decode URL-encoded month (replace + or %20 with space)
    $decodedMonth = str_replace('+', ' ', urldecode($month_year));

    $student = AchieveStudent::where('user_id', $userId)
        ->where('month_year', $decodedMonth)
        ->firstOrFail();

    return view('frontend.achieve_student.dataview', [
        'student' => $student,
        'month_year' => $decodedMonth
    ]);
}



}
