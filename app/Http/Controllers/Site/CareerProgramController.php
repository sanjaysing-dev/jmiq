<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SkillDevelopmentCourse; 
use App\Models\CareerLanguageTraining; 
use App\Models\SkillCategory;
use App\Models\Course;
use App\Models\LectureChatUser;
use App\Models\SubscriptionModule;
use App\Models\PurchasedLecture;
use App\Models\Tranningmessage;
use App\Models\User;
use App\Models\JobPost;
use App\Models\Industry;
use App\Models\JobApplication;
use App\Models\SkillDevelopmentDiscussion;
use App\Models\SkillDevelopmentFaq;
use App\Models\SkillDevelopmentQuery;
use App\Models\SkillDevelopmentDocuments;
use App\Models\LanguageTrainingDocuments;
use Vimeo\Vimeo;
use Carbon\Carbon;
use App\Models\LectureChatUserCareer;
use App\Models\Tranningmessagecareer;
use Illuminate\Support\Facades\Http;


class CareerProgramController extends Controller
{   
    
    public function skillDevelopment($data=null)
    {
        checkModuleSubscription('Career 360 Full Package');
        if(!empty($data)){
          $skills = SkillDevelopmentCourse::whereJsonContains('category', (string) $data)->paginate(20);   
        }else{
        $skills = SkillDevelopmentCourse::latest()->paginate(20);
        }
        $categories = SkillCategory::where('status', 1)->get();

        
        $industries = Industry::orderBy('name')->get();
        $appliedJobIds=[];
         $jobs=[];
        if (auth()->check()) {
            $appliedJobIds = JobApplication::where('user_id', auth()->id())
                ->pluck('job_id')
                ->toArray();
         $jobs = JobPost::where('status', true)
    ->where('application_deadline', '>=', Carbon::now())
    ->whereNotIn('id', $appliedJobIds)
    ->latest()
    ->take(5)
    ->get();
        }

        return view('frontend.career-program.skill-development.index', compact('skills', 'categories', 'jobs', 'industries','appliedJobIds'));
    }
    
    public function courseDetails($slug)
    {
        checkModuleSubscription('Career 360 Full Package');
        $course = SkillDevelopmentCourse::where('slug', $slug)->firstOrFail();
        // Extract Vimeo ID
        preg_match('/vimeo\.com\/(\d+)/', $course->video_url, $matches);
        $vimeoId  = $matches[1] ?? null;
        
        $skillDiscussion = SkillDevelopmentDiscussion::latest()->paginate(10);
        $skillFAQ = SkillDevelopmentFaq::latest()->paginate(10);

        $query = JobPost::where('status', true)->where('application_deadline', '>=', Carbon::now());
        
        $appliedJobIds=[];
        if (auth()->check()) {
            $appliedJobIds = JobApplication::where('user_id', auth()->id())
                ->pluck('job_id')
                ->toArray();
            
            $query->whereNotIn('id', $appliedJobIds);
        }

        $jobs       = $query->latest()->take(5)->get();
        $industries = Industry::orderBy('name')->get();
        $course_id = $course->id;
        $user_id = auth()->id();

        $documents = SkillDevelopmentDocuments::latest()->first();
        $query = '';
        $query = SkillDevelopmentQuery::where('user_id', $user_id)
                ->where('skill_id', $course_id)
                ->first();

        return view('frontend.career-program.skill-development.details', 
                compact('course','vimeoId', 'skillDiscussion', 'skillFAQ', 'jobs', 
                        'industries', 'appliedJobIds','course_id', 'slug', 'query', 'documents'));
    }

    public function submit_query(Request $request)
    {
        
        $request->validate([
            'user_id'       => 'required',
            'skill_id'      => 'required',
            'query'         => 'required', 
        ]);

        $slug = $request->skill_slug;
        SkillDevelopmentQuery::create([
            'user_id'       => $request->user_id,
            'skill_id'      => $request->skill_id,
            'query'         => $request->input('query'),
        ]);

        return redirect()->route('skill.details', $slug)
                 ->with('success', __('Query submitted successfully'));
    }

    public function languageTraining()
    {
        checkModuleSubscription('Career 360 Full Package');
        $modules = CareerLanguageTraining::latest()->paginate(20);

        return view('frontend.career-program.skill-development.training', compact('modules'));
    }
    
     public function moduleDetails($slug)
    {
       checkModuleSubscription('Career 360 Full Package');
        $user    = auth()->user();
        $lecture = CareerLanguageTraining::where('slug', $slug)->firstOrFail();
        $id=$lecture->id;
        $module  = SubscriptionModule::firstWhere('module_name', 'Career 360 Full Package');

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

        $chatMembership = LectureChatUserCareer::firstWhere([
            'lecture_id' => $id,
            'user_id'    => $user->id,
            'status'     => 'joined',
        ]);
        $chatAccess = boolval($chatMembership);

        $participants = collect();
        $messages     = collect();
        if ($chatAccess) {
            $groupId = $chatMembership->group_id;
            $members = LectureChatUserCareer::where('lecture_id', $id)
                ->where('group_id', $groupId)
                ->where('status', 'joined')
                ->with('user')->get();
            $participants = $members->pluck('user');
            $messages     = Tranningmessagecareer::where('training_id', $id)
                ->whereIn('user_id', $participants->pluck('id'))
                ->with('user')->latest()->limit(50)->get()->reverse();
        if (!empty($module) && !empty($module->course_id)) {
          $availableUsers =User::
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
if (isset($module) && !empty($module->course_id)) {
          $availableUsers = User::
    join('checkouts', 'users.id', '=', 'checkouts.user_id')
    ->join('enrolls', 'checkouts.id', '=', 'enrolls.checkout_id')
    ->where('users.id', '!=', $user->id)
    ->where('checkouts.status', 1)
    ->where('enrolls.enrollable_id', $module->course_id)
    ->select('users.*')
    ->distinct()
    ->get();
}else{
    $availableUsers = collect();
}

        }

       
        $groupId = $chatMembership?->group_id;
        $document = LanguageTrainingDocuments::latest()->first();

        return view('frontend.career-program.skill-development.training_details', compact(
            'lecture', 'chatAccess',
            'participants', 'messages',
            'availableUsers', 'vimeoId', 'groupId','document'
        ));
    }

    // public function moduleDetails($slug)
    // {
    //     checkModuleSubscription('Career 360 Full Package');
    //     $user    = auth()->user();
    //     $lecture = CareerLanguageTraining::where('slug', $slug)->firstOrFail();
    //     $id = $lecture->id;
    //     $module  = SubscriptionModule::firstWhere('module_name', 'Career 360 Full Package');

    //     preg_match('/vimeo\.com\/(\d+)/', $lecture->video_path, $matches);
    //     $vimeoId  = $matches[1] ?? null;
    //     $duration = null;
        
    //     $document = LanguageTrainingDocuments::latest()->first();


    //     $chatMembership = LectureChatUser::firstWhere([
    //         'lecture_id' => $id,
    //         'user_id'    => $user->id,
    //         'status'     => 'joined',
    //     ]);
    //     $chatAccess = boolval($chatMembership);

    //     $participants = collect();
    //     $messages     = collect();

    //     if ($chatAccess) {
    //         $groupId = $chatMembership->group_id;
    //         $members = LectureChatUser::where('lecture_id', $module->id)
    //         ->where('group_id', $groupId)
    //         ->where('status', 'joined')
    //         ->with('user')->get();
    //         $participants = $members->pluck('user');
    //         $messages     = Tranningmessage::where('training_id', $id)
    //         ->whereIn('user_id', $participants->pluck('id'))
    //         ->with('user')->latest()->limit(50)->get()->reverse();
    //         if (!empty($module) && !empty($module->course_id)) {
    //             $availableUsers =User::
    //             join('checkouts', 'users.id', '=', 'checkouts.user_id')
    //             ->join('enrolls', 'checkouts.id', '=', 'enrolls.checkout_id')
    //             ->where('users.id', '!=', $user->id)
    //             ->where('checkouts.status', 1)
    //             ->where('enrolls.enrollable_id', $module->course_id)
    //             ->when($chatAccess, function ($query) use ($id, $groupId) {
    //             return $query->whereNotIn('users.id', function ($sub) use ($id, $groupId) {
    //             $sub->select('user_id')
    //             ->from('lecture_chat_users')
    //             ->where('lecture_id', $module->id)
    //             ->where('group_id', $groupId)
    //             ->where('status', 'joined');
    //             });
    //             })
    //             ->select('users.*')
    //             ->distinct()
    //             ->get();
    //         } else {
    //             $availableUsers = collect();
    //         }
    //     } else {
    //         if (isset($module) && !empty($module->course_id)) {
    //             $availableUsers = User::
    //             join('checkouts', 'users.id', '=', 'checkouts.user_id')
    //             ->join('enrolls', 'checkouts.id', '=', 'enrolls.checkout_id')
    //             ->where('users.id', '!=', $user->id)
    //             ->where('checkouts.status', 1)
    //             ->where('enrolls.enrollable_id', $module->course_id)
    //             ->select('users.*')
    //             ->distinct()
    //             ->get();
    //         }else{
    //             $availableUsers = collect();
    //         }

    //     }

    //     $groupId = $chatMembership?->group_id;

    //     return view('frontend.career-program.skill-development.training_details', compact(
    //         'lecture', 'chatAccess',
    //         'participants', 'messages',
    //         'availableUsers', 'vimeoId', 'groupId', 'document'
    //     ));

    // }

    public function systemLogTesting()
    {
        try {
            // Intentionally causing an error (e.g., missing method)
            $skills = SkillDevelopmentCourse::nonExistentMethod();
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );

            return response()->json(['status' => 'error logged']);
        }
    }

  public function sendMessage(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $user = auth()->user();

        $group = LectureChatUserCareer::where('lecture_id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'joined')
            ->first();

        if (! $group) {
            // Join a new group if not already joined
            $group = LectureChatUserCareer::create([
                'lecture_id' => $id,
                'user_id'    => $user->id,
                'group_id'   => uniqid(),
                'status'     => 'joined',
            ]);
        }

        $message = Tranningmessagecareer::create([
            'training_id' => $id,
            'user_id'     => $user->id,
            'group_id'    => $group->group_id,
            'message'     => $request->message,
        ]);

        return response()->json(['success' => true]);
    }

     public function addParticipant(Request $request, $id)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $inviter = auth()->user();

        $existingJoin = LectureChatUserCareer::where('lecture_id', $id)
            ->where('user_id', $inviter->id)
            ->where('status', 'joined')->first();
        if ($existingJoin) {
            $groupId = $existingJoin->group_id;
        } else {
            $groupId = uniqid();
            LectureChatUserCareer::updateOrCreate(
                ['lecture_id' => $id, 'user_id' => $inviter->id],
                ['group_id' => $groupId, 'status' => 'joined']
            );
        }

        $invite =  LectureChatUserCareer::updateOrCreate(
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

    public function checkInvitation()
    {
        $user = auth()->user();

        $invitations = LectureChatUserCareer::with(['lecture'])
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
       
     public function respondInvite(Request $request)
    {
        $request->validate([
            'action' => 'required',
        ]);

        $invite = LectureChatUserCareer::findOrFail($request->invite_id);
        $user   = auth()->user();

        if ($request->action == 'accept') {

            LectureChatUserCareer::where('user_id', $user->id)
                ->where('lecture_id', $invite->lecture_id)
                ->delete();
            Tranningmessagecareer::where('user_id', $user->id)
                ->where('training_id', $invite->lecture_id)
                ->delete();

            LectureChatUserCareer::updateOrCreate(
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

        LectureChatUserCareer::where('user_id', $user->id)
            ->where('lecture_id', $invite->lecture_id)
            ->where('group_id', $invite->group_id)
            ->delete();

        return response()->json(['success' => false]);
    }
}
