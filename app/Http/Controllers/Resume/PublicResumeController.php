<?php
namespace App\Http\Controllers\Resume;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\JobseekerProfile;
use App\Models\ProfileMeta;
use App\Models\Resume;
use App\Models\ResumeShareCompanyDetail;
use App\Models\User;
use App\Repositories\ResumeRepository;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Models\UserdataResume;

class PublicResumeController extends Controller
{
    protected $Country;
    public function __construct(ResumeRepository $resumeRepository)
    {
        $this->resume = $resumeRepository;
    }
    public function preview($user_id, $type = 'basic')
    {
        $user = User::with('country', 'jobseeker', 'profile_meta')
            ->where('id', $user_id)
            ->firstOrFail();
        $res = $this->resume->resumeData($type, $user_id);

        if (Auth::check()) {
            return view('frontend.resume.public_preview', $res);
        } else {
            return view('frontend.resume.shadow_resume', $res);
        }
    }

    public function viewResumePreviuos($user_id, $type = "")
    {
        try {
            $user_id = Crypt::decryptString($user_id);
        } catch (DecryptException $e) {
            abort(404, 'Invalid user id.');
        }

        if ($type !== "") {
            try {
                $type = Crypt::decryptString($type);
            } catch (DecryptException $e) {
                abort(404, 'Invalid type.');
            }
        }

        echo $user_id;
        echo "<br>";
        echo $type;exit;
    }
    public function viewResume($user_id, $type = "")
    {

        try {
            $user_id = $this->base62_decode_random($user_id);

        } catch (DecryptException $e) {
            abort(404, 'Invalid user id.');
        }

        if ($type !== "") {
            try {
                $type = $this->base62_decode_string($type);
            } catch (DecryptException $e) {
                abort(404, 'Invalid type.');
            }
        }

        $resume           = Resume::where('type', $type)->first();
        $latest_structure = $resume->latest_structure;

        $necessary_jobseeker_profiles_fields = json_decode($resume->necessary_jobseeker_profiles_fields ?? '[]', true);
        $necessary_profile_meta_fields       = json_decode($resume->necessary_profile_meta_fields ?? '[]', true);
        $necessary_additional_fields         = json_decode($resume->additional_fields ?? '[]', true);

        //$user_id = auth()->user()->id ;
        $countries    = Country::where(['status' => 1])->get();

        $user_detail  = UserdataResume::with('country', 'jobseeker', 'profile_meta')->where('user_id', $user_id)->where('resume_id',$resume->id)->first();
        if(isset($user_detail->id)){
        $user_detail  = UserdataResume::with('country', 'jobseeker', 'profile_meta')->where('user_id', $user_id)->where('resume_id',$resume->id)->first();
        }else{
         $user_detail  = User::with('country', 'jobseeker', 'profile_meta')->where(['id' =>  $user_id])->first();
        }

          $jobseeker                           = JobseekerProfile::where('user_id',  $user_id)->where('resumeid',  $resume->id)->first();
        if(isset($jobseeker->id)){
          $jobseeker                           = JobseekerProfile::where('user_id',  $user_id)->where('resumeid',  $resume->id)->first();
        }else{
         $jobseeker                           = JobseekerProfile::where('user_id',  $user_id)->first();
        }
   
        $profile_meta                        = ProfileMeta::where('user_id',  $user_id)->where('resumeid',  $resume->id)->first();
        if(isset($profile_meta->id)){
         $profile_meta                        = ProfileMeta::where('user_id',  $user_id)->where('resumeid',  $resume->id)->first();
        }else{
         $profile_meta                        = ProfileMeta::where('user_id',  $user_id)->first();
        }

        // check the missing fields
        $missingFields = [];
        foreach ($necessary_jobseeker_profiles_fields as $field) {
            if (empty($jobseeker?->$field)) {
                $missingFields[] = $field;
            }
        }

        foreach ($necessary_profile_meta_fields as $field) {
            if (empty($profile_meta?->$field)) {
                $missingFields[] = $field;
            }
        }

        $additionalData = $profile_meta && $profile_meta->additional_fields
            ? json_decode($profile_meta->additional_fields, true)
            : [];

        foreach ($necessary_additional_fields as $field) {
            if ($field == 'soft-skills') {
                $field = 'soft_skills';
            }
            if ($field == 'talent-acquisition') {
                $field = 'talent_acquisition';
            }
            if ($field == 'graphic-design') {
                $field = 'graphic_design';
            }
            if ($field == 'uiux-design') {
                $field = 'uiux_design';
            }
            if ($field == 'honors-awards') {
                $field = 'honors_awards';
            }
            if ($field == 'video-introduction') {
                $field = 'video_introduction';
            }
            if ($field == 'company-data') {
                $field = 'compant_todata';
            }
            if ($field == 'reference') {
                $field = 'references';
            }
            if ($field == 'cooking-skill') {
                $field = 'cooking_skill';
            }
            if ($field == 'cover-letter-to') {
                $field = 'cover_letter_to';
            }
            if ($field == 'quote') {
                $field = 'quote';
            }
            if ($field == 'new-education') {
                $field = 'new_education';
            }
            if ($field == 'letter-to') {
                $field = 'letter_to';
            }
            if ($field == 'you-tube') {
                $field = 'you_tube';
            }
            if ($field == 'cover-letter') {
                $field = 'cover_letter_to';
            }
            if ($field == 'quote') {
                $field = 'quote';
            }
            if ($field == 'behance') {
                $field = 'behance';
            }
            if ($field == 'cover-letter-body') {
                $field = 'cover_letter_body';
            }
            if ($field == 'spring-education') {
                $field = 'spring_education';
            }
            if ($field == 'new-activities') {
                $field = 'new_activities';
            }
            if ($field == 'new-languages') {
                $field = 'new_languages';
            }

             if ($field == 'expertise-skill') {
                $field = 'expertise_skill';
            }

            if (empty($additionalData[$field] ?? null)) {
                $missingFields[] = $field;
            }
        }

        if (! empty($missingFields)) {
            $formattedFields = array_map(function ($field) {
                return ucwords(str_replace('_', ' ', str_replace('-', ' ', $field)));
            }, $missingFields);

            return redirect()->back()->with('error',
                'Please complete the following fields before share this resume: ' . implode(', ', $formattedFields)
            );
        }

        $education_detail = $profile_meta && $profile_meta->education_detail
            ? json_decode($profile_meta->education_detail, true)
            : [];

        $previous_experience = $profile_meta && $profile_meta->previous_experience
            ? json_decode($profile_meta->previous_experience)
            : [];

        $achievements = [];

        if ($profile_meta && $profile_meta->additional_fields) {
            $decoded      = json_decode($profile_meta->additional_fields, true);
            $achievements = $decoded['achievements'] ?? [];
        }

        $skills_with_rating = [];
        if ($jobseeker && $jobseeker->skills_with_rating) {
            $skills_with_rating = json_decode($jobseeker->skills_with_rating, true);
        }

        $softSkills         = [];
        $talent_acquisition = [];
        $graphic_design     = [];
        $uiux_design        = [];
        $honors_awards      = [];
        $video_introduction = [];
        $cooking_skill      = [];
        $references         = [];
        $cover_letter_to    = '';
        $quote              = '';
        $cover_letter_body  = '';
        $new_education      = [];
        $letter_to          = '';
        $spring_education   = [];
        $new_activities     = [];
        $new_languages      = [];
        $you_tube           = '';
        $behance            = '';

        if ($profile_meta && $profile_meta->additional_fields) {
            $decoded            = json_decode($profile_meta->additional_fields, true);
            $softSkills         = $decoded['soft_skills'] ?? [];
            $talent_acquisition = $decoded['talent_acquisition'] ?? [];
            $graphic_design     = $decoded['graphic_design'] ?? [];
            $uiux_design        = $decoded['uiux_design'] ?? [];
            $honors_awards      = $decoded['honors_awards'] ?? [];
            $video_introduction = $decoded['video_introduction'] ?? null;
            $cooking_skill      = $decoded['cooking_skill'] ?? null;
            $references         = $decoded['references'] ?? null;
            $cover_letter_to    = $decoded['cover_letter_to'] ?? '';
            $quote              = $decoded['quote'] ?? '';
            $cover_letter_body  = $decoded['cover_letter_body'] ?? '';
            $new_education      = $decoded['new_education'] ?? '';
            $letter_to          = $decoded['letter_to'] ?? '';
            $spring_education   = $decoded['spring_education'] ?? [];
            $new_activities     = $decoded['new_activities'] ?? [];
            $new_languages      = $decoded['new_languages'] ?? [];
            $you_tube           = $decoded['you_tube'] ?? '';
            $behance            = $decoded['behance'] ?? '';
        }

        if ($video_introduction) {
            preg_match('/vimeo\.com\/(\d+)/', $video_introduction, $matches);
            $vimeoId = $matches[1] ?? null;
        } else {
            $vimeoId = null;
        }

       $user_allmaindetail  = User::with('country', 'jobseeker', 'profile_meta')->where(['id' => $user_id])->first();

        $hobbies = $profile_meta && $profile_meta->hobbies
            ? json_decode($profile_meta->hobbies)
            : [];

        $social_links = $profile_meta && $profile_meta->social_links
            ? json_decode($profile_meta->social_links)
            : [];

        $activities = $profile_meta && $profile_meta->activities
            ? json_decode($profile_meta->activities)
            : [];

        $language_known = $profile_meta && $profile_meta->language_known
            ? json_decode($profile_meta->language_known)
            : [];

        $portfolio = $profile_meta && $profile_meta->portfolio
            ? json_decode($profile_meta->portfolio)
            : [];

        $current_experience = $profile_meta && $profile_meta->current_experience
            ? json_decode($profile_meta->current_experience, true)
            : [];

        $profile_image = (! empty($user_allmaindetail->images['original_image'])
                ? asset('public/' . ltrim($user_allmaindetail->images['original_image'], '/'))
                : asset('public/images/default/user.jpg')
        );

        $social_link = $profile_meta && $profile_meta->social_links
            ? json_decode($profile_meta->social_links, true)
            : [];

        $signature_link = $profile_meta && $profile_meta->signature ? $profile_meta->signature : '';

        if ($type == 'template15') {
            $previous_experience = json_decode(json_encode($previous_experience), true);
        }

        $previewCompanyModal = false;
        if (auth()->check()) {
            $previewCompanyModal = false;
        } else {
            $previewCompanyModal = true;
        }

        $all_fields = array_merge(
            $necessary_jobseeker_profiles_fields,
            $necessary_profile_meta_fields,
            $necessary_additional_fields
        );

        // Map field keys to user-friendly labels
        $fieldLabels = [

            'education_detail'   => 'Education',

            // Employment / Work
            'work_experience'    => 'Work Experience',

            // Skills
            'key_skills'         => 'Key Skills',

            'introduction'       => 'Introduction',

            'social_links'       => 'Social Links',

            'video_introduction' => 'Video Introduction',

            'honors_awards'      => 'Honors & Awards',
            // Certifications & Achievements
            'certifications'     => 'Certifications',
            'achievements'       => 'Achievements',

            // Intro / Summary
            'profile_summary'    => 'Profile Summary',

            // Projects & Portfolio
            'project'            => 'Project',
            'portfolio'          => 'Portfolio',
            'behance'            => 'Behance',
            'you_tube'           => 'YouTube',

            // Social & Activities

            'hobbies'            => 'Hobbies',
            'activities'         => 'Activities',
            'new_activities'     => 'Activities',
            'language_known'     => 'Languages',
            'new_languages'      => 'New Languages',

            // Education (additional variations)
            'new_education'      => 'New Education',
            'spring_education'   => 'Spring Education',

            // References
            'reference'          => 'References',
            'references'         => 'References',

            // Cover Letter
            'cover_letter'       => 'Cover Letter',
            'cover_letter_to'    => 'Cover Letter To',
            'cover_letter_body'  => 'Cover Letter Body',
            'letter_to'          => 'Letter To',
            'quote'              => 'Quote',

            // Misc
            'resume_path'        => 'Resume File',
            'company_data'       => 'Company Data',
            'disability_status'  => 'Disability Status',
            'signature'          => 'Signature',
            'additional_fields'  => 'Additional Fields',
        ];

// Build menu items in $fieldLabels order
        $menuItems = [];
        if (! empty($all_fields) && is_array($all_fields)) {
            foreach ($fieldLabels as $key => $label) {
                // normalize (replace - with _ for matching)
                $normalizedAllFields = array_map(fn($f) => str_replace('-', '_', trim($f)), $all_fields);

                if (in_array($key, $normalizedAllFields)) {
                    $menuItems[$key] = $label;
                }
            }
        }

        // Limit to 5 items (you can change to 6 or more)
        $headerMenuItems = array_slice($menuItems, 0, 5, true);

        $isUnlocked = session('resume_unlocked', false);

        if (! auth()->check() && ! $isUnlocked) {
            $previewCompanyModal = true; // Show popup first time

        // Send dummy data (prevent CSS bypass)
        $user_detail = (object) [
            'first_name' => '********',
            'last_name'  => '',
            'email'      => 'hidden@example.com',
            'phone'      => '********',
            'address'    => '********',
            'address2'   => '',
            'postal_code'=> '****',
            'images'     => ['original_image' => 'images/default/user.jpg'],
            'country'    => (object) ['name' => 'Hidden', 'phonecode' => '**'],
            'state'      => (object) ['name' => 'Hidden'],
            'jobseeker'  => (object) ['current_job_title' => '********'],
            'profile_meta' => (object) ['introduction' => '********'],
        ];

        $jobseeker          = (object) [];
        $profile_meta       = (object) [];
        $education_detail   = [];
        $previous_experience= [];
        $achievements       = [];
        $skills_with_rating = [];
        $cooking_skill      = null;
        $softSkills         = [];
        $hobbies            = [];
        $social_links       = [];
        $activities         = [];
        $language_known     = [];
        $talent_acquisition = [];
        $graphic_design     = [];
        $uiux_design        = [];
        $honors_awards      = [];
        $vimeoId            = null;
        $current_experience = [];
        $additionalData     = [];
        $profile_image      = asset('public/images/default/user.jpg');
        $social_link        = [];
        $references         = [];
        $portfolio          = [];
        $cover_letter_to    = '';
        $quote              = '';
        $cover_letter_body  = '';
        $new_education      = [];
        $letter_to          = '';
        $signature_link     = '';
        $spring_education   = [];
        $new_activities     = [];
        $new_languages      = [];
        $behance            = '';
        $you_tube           = '';
        $headerMenuItems    = [];
    } else {
            $previewCompanyModal = false; // Don’t show popup again in same session
        }

        if ($latest_structure == 1) {
            return view("frontend.resume.templates." . $type, compact(
                'user_detail', 'jobseeker', 'profile_meta', 'education_detail', 'previous_experience', 'achievements', 'skills_with_rating', 'cooking_skill', 'softSkills', 'hobbies', 'social_links', 'activities', 'language_known', 'talent_acquisition', 'graphic_design', 'uiux_design', 'honors_awards', 'vimeoId', 'current_experience',
                'additionalData', 'profile_image', 'social_link', 'references', 'portfolio', 'cover_letter_to', 'quote', 'cover_letter_body', 'new_education', 'letter_to', 'signature_link', 'spring_education', 'new_activities', 'new_languages', 'behance', 'you_tube', 'headerMenuItems', 'previewCompanyModal','isUnlocked','previewCompanyModal','user_allmaindetail'
            ));
        } else {
            $res                = $this->resume->resumeData($type);
            $res['not_preview'] = true;
            return view("frontend.resume.templates.index", array_merge($res, ['showDownload' => true, 'headerMenuItems' => $headerMenuItems,'isUnlocked'=>$isUnlocked,'previewCompanyModal'=>$previewCompanyModal]));
        }
    }

    public function companyDetails(Request $request)
    {
        $request->validate([
            'company_name'      => 'required|string|max:255',
            'phone'             => 'required|regex:/^\+?[0-9]{7,15}$/|max:15',
            'email'             => 'required|email|max:255',
            'website'           => 'required|url|max:255',
            'linkedIn'          => 'nullable|string|max:255',
            'address'           => 'nullable|string|max:255',
            'address2'          => 'nullable|string|max:255',
            'country'           => 'nullable|string|max:100',
            'city'              => 'nullable|string|max:100',
            'state'             => 'nullable|string|max:100',
            'pincode'           => 'nullable|string|max:20',
            'other_information' => 'nullable|string',
        ]);

        //echo "let me insert the code"; exit;
        $company = ResumeShareCompanyDetail::create([
            'company_name'      => $request->company_name,
            'phone'             => $request->phone,
            'email'             => $request->email,
            'website'           => $request->website,
            'linkedIn'          => $request->linkedIn,
            'address'           => $request->address,
            'address2'          => $request->address2,
            'country'           => $request->country,
            'city'              => $request->city,
            'state'             => $request->state,
            'pincode'           => $request->pincode,
            'other_information' => $request->other_information,
        ]);
        session(['resume_unlocked' => true]);
        return redirect()->back()->with('success', 'Access granted to resume.');

    }

    private function base62_decode_random($str)
    {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $base  = strlen($chars);

        $num = 0;
        for ($i = 0; $i < strlen($str); $i++) {
            $num = $num * $base + strpos($chars, $str[$i]);
        }

        return $num;
    }

    private function base62_decode_string($str)
    {
        return base64_decode(strtr($str, '-_', '+/'));
    }

}