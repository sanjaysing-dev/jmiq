<?php
namespace App\Http\Controllers\Resume;

use App\Http\Controllers\Controller;
use App\Models\Checkusertemplatehistory;
use App\Models\Country;
use App\Models\JobseekerProfile;
use App\Models\Linkdien;
use App\Models\ProfileMeta;
use App\Models\Resume;
use App\Models\User;
use App\Models\UserdataResume;
use App\Repositories\ResumeRepository;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Vimeo\Vimeo;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Exception;
use Smalot\PdfParser\Parser;
use PhpOffice\PhpWord\IOFactory as PhpWordFactory;
use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetFactory;
use OpenAI\Laravel\Facades\OpenAI;
use ZipArchive;
use Brian2694\Toastr\Facades\Toastr;

class ResumeBuilderController extends Controller
{
    private $sectionConfig = [
        'introduction' => [
            "summary", "professional summary", "profile summary", "profile overview",
            "about", "about me", "about myself", "career objective", "objective",
            "personal profile", "career overview", "introduction", "professional profile",
            "bio", "overview", "snapshot", "executive summary", "profile", "profile overview",
            "summary of experience", "career summary", "career statement", "professional statement", "personal statement",
            "goal", "career goal", "highlights", "career highlights", "personal overview",
            "objective statement", "summary of qualifications", "background summary",
            "resume summary", "intro", "introduction statement", "professional intro",
            "executive overview", "career synopsis", "career outline",
        ],
        'experience'   => [
            "experience", "professional experience", "work experience", "employment history",
            "career history", "experience summary", "work summary", "employment details",
            "roles and responsibilities", "career", "job history", "professional background",
            "exp", "work exp", "job exp", "career path", "career history", "experience history",
            "employment experience", "work profile", "career details", "project experience",
            "job experience", "employment summary", "work track record", "work achievements",
            "career milestones", "professional journey", "work background", "career timeline",
            "employment profile", "company experience", "work portfolio", "career trajectory",
            "internship experience", "training experience", "professional employment",
            "employment overview", "work engagements", "employment record",
        ],
        'education'    => [
            "education", "academic background", "academic qualifications", "educational background",
            "academic history", "qualifications", "degrees", "certifications", "education details",
            "academics", "edu", "studies", "academic background", "educational qualification", "education qualification", "academic qualification",
            "education and training", "academic achievements", "educational history",
            "certifications and courses", "degrees and diplomas", "academic profile",
            "education summary", "academic record", "qualifications summary", "academic info",
            "education information", "educational qualifications", "academic portfolio",
            "courses and certifications", "training and education", "educational experience",
            "academic credentials", "educational profile", "scholarly background",
            "educational highlights", "university education", "academic accomplishments",
        ],
        'projects'     => [
            "projects", "key projects", "major projects", "notable projects",
            "project highlights", "personal projects", "selected projects",
            "project work", "case studies", "portfolio projects", "proj",
            "major projects", "projects handled", "professional projects", "academic projects", "capstone projects", "project experience",
            "client projects", "noteworthy projects", "significant projects",
            "portfolio", "assignments", "mini projects", "major project", "live projects",
            "key assignments", "featured projects", "work portfolio", "case study",
            "project list", "research projects", "innovation projects", "final year project",
            "internship project", "implementation projects", "demo projects",
        ],
        'skills'       => [
            "skills", "technical skills", "key skills", "core skills", "Technical Skills",
            "core competencies", "expertise", "strengths", "areas of expertise",
            "technologies", "technical expertise", "technical competencies", "skls",
            "core competencies", "key skills", "competencies", "skill set", "technical stack", "tech stack", "technology stack",
            "tools and technologies", "tools & technologies", "software skills",
            "professional skills", "domain expertise", "core strengths", "skill summary",
            "key strengths", "personal strengths", "professional expertise",
            "language proficiency", "it skills", "software proficiency", "technical summary",
            "proficiencies", "capabilities", "abilities", "technology expertise",
            "development skills", "platform skills", "frameworks & libraries",
            "knowledge areas", "professional competencies", "skill highlights",
            "expert areas", "programming languages", "tech proficiency",
        ],
        'hobbies'      => [
            "hobbies", "interests", "personal interests", "activities",
            "leisure activities", "personal activities", "extracurricular",
            "extracurricular activities", "what i like", "things i enjoy",
            "pastimes", "Hobbies", "interest", "interests",
            "outside interests", "free time activities", "personal pursuits",
            "other interests", "additional activities", "extracurricular involvement",
            "volunteer activities", "volunteering", "social activities",
            "non-professional interests", "creative interests", "fun activities",
            "co-curricular activities", "sports & hobbies", "personal passions",
            "hobby list", "personal engagements", "recreational activities",
        ],
    ];
    private $validLanguages = [];
    protected $resumeRepository;
    public function __construct(ResumeRepository $resumeRepository)
    {
        $this->resume = $resumeRepository;
    }
    public function index()
    {

        $showFormModal = false;
        $jobseeker     = [];
        $profile_meta  = [];
        $have_skill    = [];
        if (auth()->user()->education) {
            $jobseeker = JobseekerProfile::where('user_id', auth()->user()->id)->first();

            if (empty($jobseeker)) {
                $showFormModal = true;
            }

        }

        $skills = [
            // Technical Skills
            ["name" => "PHP"], ["name" => "JavaScript"], ["name" => "Python"], ["name" => "HTML"], ["name" => "CSS"],
            ["name" => "SQL"], ["name" => "MySQL"], ["name" => "Git"], ["name" => "Docker"], ["name" => "React"],
            ["name" => "Node.js"], ["name" => "Java"], ["name" => "C#"], ["name" => "Linux"], ["name" => "AWS"],

            // Soft Skills
            ["name" => "Communication"],
            ["name" => "Teamwork"],
            ["name" => "Problem Solving"],
            ["name" => "Critical Thinking"],
            ["name" => "Time Management"],
            ["name" => "Leadership"],
            ["name" => "Adaptability"],
            ["name" => "Creativity"],
            ["name" => "Work Ethic"],
            ["name" => "Attention to Detail"],

            // Office & Productivity
            ["name" => "Microsoft Excel"],
            ["name" => "Microsoft Word"],
            ["name" => "PowerPoint"],
            ["name" => "Google Docs"],
            ["name" => "Google Sheets"],
            ["name" => "Trello"],
            ["name" => "Slack"],
            ["name" => "Zoom"],
            ["name" => "Notion"],

            // Design & Creative
            ["name" => "Designer"],
            ["name" => "Adobe Photoshop"],
            ["name" => "Adobe Illustrator"],
            ["name" => "Figma"],
            ["name" => "UI/UX Design"],
            ["name" => "Canva"],
            ["name" => "Video Editing"],
            ["name" => "3D Modeling"],

            // Marketing & Business
            ["name" => "Writing"],
            ["name" => "Digital Marketing"],
            ["name" => "SEO"],
            ["name" => "Content Writing"],
            ["name" => "Email Marketing"],
            ["name" => "Market Research"],
            ["name" => "Sales Strategy"],
            ["name" => "Customer Relationship Management (CRM)"],

            // Languages
            ["name" => "English"],
            ["name" => "Spanish"],
            ["name" => "French"],
            ["name" => "Hindi"],
            ["name" => "Mandarin"],
            ["name" => "Arabic"],
            ["name" => "German"],

            // Industry-specific Skills
            ["name" => "Accounting"],
            ["name" => "Project Management"],
            ["name" => "Data Analysis"],
            ["name" => "Nursing"],
            ["name" => "Teaching"],
            ["name" => "Event Planning"],
            ["name" => "Legal Research"],
            ["name" => "Construction Safety"],

            // Tools
            ["name" => "Jira"],
            ["name" => "Salesforce"],
            ["name" => "HubSpot"],
            ["name" => "QuickBooks"],
            ["name" => "AutoCAD"],
            ["name" => "SPSS"],

            // Others
            ["name" => "Typing"],
            ["name" => "Public Speaking"],
            ["name" => "Report Writing"],
            ["name" => "Negotiation"],
            ["name" => "Conflict Resolution"],
            ["name" => "Other"],
        ];

        $countries = Country::where(['status' => 1])->get();
        if (checkModuleSubscriptionstatus('Career 360 Full Package')) {
            $subscrption = true;
        } else {
            $subscrption = false;
        }

        $resume = Resume::where(['status' => 'active'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('frontend.resume.index', compact('resume', 'showFormModal', 'countries', 'jobseeker', 'skills', 'have_skill', 'profile_meta', 'subscrption'));
    }
    public function downloadResume($type = "")
    {
        $res = $this->resume->resumeData($type);
        // $pdf      = Pdf::loadView('frontend.resume.templates.index', $res)->setPaper('a4', 'portrait')->setOption('isRemoteEnabled', true);
        // $pdf_name = "resume_" . $res['data']['created_at'] . '.pdf';
        // return $pdf->download($pdf_name);

        $html = view('frontend.resume.templates.index', $res)->render();

        // 2. Save HTML temporarily
        $htmlFile = storage_path("app/public/temp_resume.html");
        file_put_contents($htmlFile, $html);

        // 3. Define output PDF path
        $pdfFile = storage_path("app/public/resume_" . $res['data']['created_at'] . ".pdf");

        // 4. Call Node script
        $cmd = "node " . base_path("signaling-server/renderer.js") . " \"$htmlFile\" \"$pdfFile\"";
        exec($cmd, $output, $returnCode);

        if ($returnCode === 0 && file_exists($pdfFile)) {
            return response()->download($pdfFile)->deleteFileAfterSend(true);
        } else {
            return response()->json(['error' => 'PDF generation failed'], 500);
        }
    }

    public function downloadResume2()
    {
        $resume = [
            'name'    => 'Aggie Agatha',
            'role'    => 'Fashion Designer',
            'email'   => 'aggie@example.com',
            'phone'   => '+1234567890',
            'address' => 'New York, USA',
            'profile' => 'Creative designer with 6+ years experience...',
        ];
        return view('frontend.resume.templates.resume1', compact('resume'));

        $pdf = SnappyPdf::loadView('frontend.resume.templates.resume1', $data)
            ->setOption('enable-local-file-access', true)
            ->setOption('enable-external-links', true)
            ->setOption('enable-internal-links', true)
            ->setOption('dpi', 300)
            ->setOption('image-quality', 100)
            ->setOption('print-media-type', true)
            ->setOption('viewport-size', '1280x1024');

        return $pdf->download('resume.pdf');
    }

    private function detectChromePath(): ?string
    {
        $candidates = [
            // Windows common paths
            'C:\Program Files\Google\Chrome\Application\chrome.exe',
            'C:\Program Files (x86)\Google\Chrome\Application\chrome.exe',

            // Linux common paths
            '/usr/bin/google-chrome',
            '/usr/bin/chromium-browser',
            '/usr/bin/chromium',

            // MacOS common path
            '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',

            // Puppeteer bundled Chromium (relative to Laravel base path)
            base_path('node_modules/puppeteer/.local-chromium/win64-*/chrome-win/chrome.exe'),
            base_path('node_modules/puppeteer/.local-chromium/linux-*/chrome-linux/chrome'),
            base_path('node_modules/puppeteer/.local-chromium/mac-*/chrome-mac/Chromium.app/Contents/MacOS/Chromium'),
        ];

        foreach ($candidates as $path) {
            // Handle wildcards (*) for Puppeteer versioned folders
            foreach (glob($path) as $realPath) {
                if (file_exists($realPath)) {
                    return $realPath;
                }
            }

            if (file_exists($path)) {
                return $path;
            }
        }

        return null; // fallback: Browsershot will try system default
    }

    // preview static resume with data

    public function previewStaticResume($type = "")
    {

        $res    = $this->resume->showPreview($type);
        $resume = Resume::where('type', $type)->first();
        if ($resume->latest_structure == 1) {
            return view("frontend.resume.templates.static." . $type);
        } else {
            return view("frontend.resume.templates.index", array_merge($res, [
                'showDownload' => false,
            ]));
        }
    }

    public function viewResume($type = "")
    {

        $resume           = Resume::where('type', $type)->first();
        $latest_structure = $resume->latest_structure;

        $necessary_jobseeker_profiles_fields = json_decode($resume->necessary_jobseeker_profiles_fields ?? '[]', true);
        $necessary_profile_meta_fields       = json_decode($resume->necessary_profile_meta_fields ?? '[]', true);
        $necessary_additional_fields         = json_decode($resume->additional_fields ?? '[]', true);

        $user_id   = auth()->user()->id;
        $countries = Country::where(['status' => 1])->get();

        $user_detail = UserdataResume::with('country', 'jobseeker', 'profile_meta')->where('user_id', $user_id)->where('resume_id', $resume->id)->first();

        if (isset($user_detail->id)) {
            $user_detail = UserdataResume::with('country', 'jobseeker', 'profile_meta')->where('user_id', $user_id)->where('resume_id', $resume->id)->first();
        } else {
            $user_detail = User::with('country', 'jobseeker', 'profile_meta')->where(['id' => $user_id])->first();
        }

        $jobseeker = JobseekerProfile::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        if (isset($jobseeker->id)) {
            $jobseeker = JobseekerProfile::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        } else {
            $jobseeker = JobseekerProfile::where('user_id', auth()->user()->id)->first();
        }

        $profile_meta = ProfileMeta::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        if (isset($profile_meta->id)) {
            $profile_meta = ProfileMeta::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        } else {
            $profile_meta = ProfileMeta::where('user_id', auth()->user()->id)->first();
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
            // Remove old data first
            session()->forget('resume_missing_fields');

            // Now save fresh data
            session(['resume_missing_fields' => $missingFields]);

            return redirect("edit-resume/$type?error=missing_fields");
        }

        $user_allmaindetail = User::with('country', 'jobseeker', 'profile_meta')->where(['id' => $user_id])->first();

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

        $projects = $profile_meta && $profile_meta->project
            ? json_decode($profile_meta->project, true)
            : [];

        $signature_link = $profile_meta && $profile_meta->signature ? $profile_meta->signature : '';

        if ($type == 'template15') {
            $previous_experience = json_decode(json_encode($previous_experience), true);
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

        $previewCompanyModal = false;

        if ($latest_structure == 1) {
            return view("frontend.resume.templates." . $type, compact(
                'user_detail', 'jobseeker', 'profile_meta', 'education_detail', 'previous_experience', 'achievements', 'skills_with_rating', 'cooking_skill', 'softSkills', 'hobbies', 'social_links', 'activities', 'language_known', 'talent_acquisition', 'graphic_design', 'uiux_design', 'honors_awards', 'vimeoId', 'current_experience',
                'additionalData', 'profile_image', 'social_link', 'references', 'portfolio', 'cover_letter_to', 'quote', 'cover_letter_body', 'new_education', 'letter_to', 'signature_link', 'spring_education', 'new_activities', 'new_languages', 'behance', 'you_tube', 'headerMenuItems', 'previewCompanyModal', 'user_allmaindetail', 'projects'
            ));
        } else {
            $res                = $this->resume->resumeData($type);
            $res['not_preview'] = true;
            return view("frontend.resume.templates.index", array_merge($res, ['showDownload' => true, 'headerMenuItems' => $headerMenuItems]));
        }
    }

    public function editResume($type)
    {
         try {
        $resume    = Resume::where('type', $type)->first();
        $countries = Country::where(['status' => 1])->get();

        $jobseeker = JobseekerProfile::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        if (isset($jobseeker->id)) {
            $jobseeker = JobseekerProfile::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        } else {
            $jobseeker = JobseekerProfile::where('user_id', auth()->user()->id)->first();
        }

        $profile_meta = ProfileMeta::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        if (isset($profile_meta->id)) {
            $profile_meta = ProfileMeta::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        } else {
            $profile_meta = ProfileMeta::where('user_id', auth()->user()->id)->first();
        }

        $necessary_jobseeker_profiles_fields = json_decode($resume->necessary_jobseeker_profiles_fields ?? '[]', true);
        $necessary_profile_meta_fields       = json_decode($resume->necessary_profile_meta_fields ?? '[]', true);
        $necessary_additional_fields         = json_decode($resume->additional_fields ?? '[]', true);

        if (isset($resume->show_graph)) {
            $show_graph = $resume->show_graph;
        } else {
            $show_graph = '';
        }

        $skills = [
            // Technical Skills
            ["name" => "PHP"], ["name" => "JavaScript"], ["name" => "Python"], ["name" => "HTML"], ["name" => "CSS"],
            ["name" => "SQL"], ["name" => "MySQL"], ["name" => "Git"], ["name" => "Docker"], ["name" => "React"],
            ["name" => "Node.js"], ["name" => "Java"], ["name" => "C#"], ["name" => "Linux"], ["name" => "AWS"],

            // Soft Skills
            ["name" => "Communication"], ["name" => "Teamwork"], ["name" => "Problem Solving"], ["name" => "Critical Thinking"],
            ["name" => "Time Management"], ["name" => "Leadership"], ["name" => "Proactivity"], ["name" => "Adaptability"],
            ["name" => "Creativity"], ["name" => "Work Ethic"], ["name" => "Attention to Detail"],

            // Office & Productivity
            ["name" => "Microsoft Excel"], ["name" => "Microsoft Word"], ["name" => "PowerPoint"], ["name" => "Google Docs"],
            ["name" => "Google Sheets"], ["name" => "Trello"], ["name" => "Slack"], ["name" => "Zoom"], ["name" => "Notion"],

            // Design & Creative
            ["name" => "Adobe Photoshop"], ["name" => "Adobe Illustrator"], ["name" => "Figma"], ["name" => "UI/UX Design"],
            ["name" => "Canva"], ["name" => "Video Editing"], ["name" => "3D Modeling"], ["name" => "Wireframes"],

            // Marketing & Business
            ["name" => "Digital Marketing"], ["name" => "SEO"], ["name" => "Content Writing"], ["name" => "Email Marketing"],
            ["name" => "Market Research"], ["name" => "Sales Strategy"], ["name" => "Customer Relationship Management (CRM)"],

            // Languages
            ["name" => "English"], ["name" => "Spanish"], ["name" => "French"], ["name" => "Hindi"], ["name" => "Mandarin"],
            ["name" => "Arabic"], ["name" => "German"],

            // Industry-specific Skills
            ["name" => "Accounting"], ["name" => "Project Management"], ["name" => "Data Analysis"], ["name" => "Nursing"],
            ["name" => "Teaching"], ["name" => "Event Planning"], ["name" => "Legal Research"], ["name" => "Construction Safety"],

            // Tools
            ["name" => "Jira"], ["name" => "Salesforce"], ["name" => "HubSpot"], ["name" => "QuickBooks"],
            ["name" => "AutoCAD"], ["name" => "SPSS"],

            // Others
            ["name" => "Typing"], ["name" => "Public Speaking"], ["name" => "Report Writing"], ["name" => "Negotiation"],
            ["name" => "Conflict Resolution"], ["name" => "Other"],

            ["name" => "Blanching"], ["name" => "Roasting"], ["name" => "Boiling"],
        ];

        $allHobbies = ['Learning', 'Traveling', 'Music', 'Photography', 'Bicycling', 'Game', 'Cricket', 'Dance', 'Cooking', 'Painting', 'writing'];

        $hobbies = $profile_meta && $profile_meta->hobbies
            ? json_decode($profile_meta->hobbies)
            : [];

        if (isset($jobseeker->key_skills)) {
            $have_skill = explode(",", $jobseeker->key_skills);
        } else {
            $have_skill = [];
        }

        $have_skill_rating = $profile_meta && $jobseeker->skills_with_rating
            ? json_decode($jobseeker->skills_with_rating)
            : [];

        $current_experience = $profile_meta && $profile_meta->current_experience
            ? json_decode($profile_meta->current_experience)
            : [];

        $previous_experience = $profile_meta && $profile_meta->previous_experience
            ? json_decode($profile_meta->previous_experience)
            : [];

        $projects = $profile_meta && $profile_meta->project
            ? json_decode($profile_meta->project, true)
            : [];

        $education_detail = $profile_meta && $profile_meta->education_detail
            ? json_decode($profile_meta->education_detail, true)
            : [];

        $languages = $profile_meta && $profile_meta->language_known
            ? json_decode($profile_meta->language_known, true)
            : [];

        $social_links = $profile_meta && $profile_meta->social_links
            ? json_decode($profile_meta->social_links, true)
            : [];
        $refrence = $profile_meta && $profile_meta->reference
            ? json_decode($profile_meta->reference, true)
            : [];

        $achievements = [];

        if ($profile_meta && $profile_meta->additional_fields) {
            $decoded      = json_decode($profile_meta->additional_fields, true);
            $achievements = $decoded['achievements'] ?? [];
        }

        $availableSoftSkill     = ['Leadership', 'Menu Development', 'Management', 'Time management', 'Communication', 'Organization', 'Negotiation', 'Planning'];
        $availableGraphicDesign = ['Photoshop', 'Illustrator', 'InDesign', 'After Effects', 'Sketch', 'Adobe XD', 'Premier', 'Edge', 'HTML/CSS'];
        $availableUiuxDesign    = ['Wireframing', 'Prototyping', 'Persona', 'Storyboarding', 'Sketching', 'User Interviews'];
        $availableCookingSkills = [
            'dine'         => 'Fine Dining / Plating',
            'burger'       => 'Burger Making',
            'rice'         => 'Rice & Grains Cooking',
            'soup'         => 'Soup & Stew Preparation',
            'bake'         => 'Baking & Pastry',
            'presentation' => 'Culinary Presentation',
            'meat'         => 'Meat & Grill Techniques',
            'veggie'       => 'Vegetable Preparation',
            'vegan'        => 'Healthy / Vegan Cooking',
        ];

        $availableexpertSkills = [
            'powerpoint'   => 'MS PowerPoint',
            'photoshop'    => 'Adobe Photoshop',
            'illustrator'  => 'Adobe Illustrator',
            'indesign'     => 'Adobe InDesign',
            'xd'           => 'Adobe XD',
            'figma'        => 'Figma',
            'canva'        => 'Canva Design',
            'coreldraw'    => 'CorelDRAW',
            'sketch'       => 'Sketch App',
            'aftereffects' => 'Adobe After Effects',
            'premiere'     => 'Adobe Premiere Pro',
            'lightroom'    => 'Adobe Lightroom',
            'blender'      => 'Blender 3D',
            'autocad'      => 'AutoCAD',
        ];

        $softSkills         = [];
        $talent_acquisition = [];
        $graphic_design     = [];
        $uiux_design        = [];
        $honors_awards      = [];
        $video_introduction = [];
        $references         = [];
        $cover_letter_to    = [];
        $quote              = '';
        $cover_letter_body  = [];
        $new_education      = [];
        $letter_to          = '';
        $spring_education   = [];
        $new_activities     = [];
        $new_languages      = [];
        $behance            = '';
        $you_tube           = '';
        $expertise_skill    = [];

        if ($profile_meta && $profile_meta->additional_fields) {
            $decoded            = json_decode($profile_meta->additional_fields, true);
            $softSkills         = $decoded['soft_skills'] ?? [];
            $talent_acquisition = $decoded['talent_acquisition'] ?? [];
            $graphic_design     = $decoded['graphic_design'] ?? [];
            $uiux_design        = $decoded['uiux_design'] ?? [];
            $honors_awards      = $decoded['honors_awards'] ?? [];
            $video_introduction = $decoded['video_introduction'] ?? [];
            $references         = $decoded['references'] ?? [];
            $cover_letter_to    = $decoded['cover_letter_to'] ?? [];
            $quote              = $decoded['quote'] ?? '';
            $cover_letter_body  = $decoded['cover_letter_body'] ?? [];
            $new_education      = $decoded['new_education'] ?? [];
            $letter_to          = $decoded['letter_to'] ?? [];
            $spring_education   = $decoded['spring_education'] ?? [];
            $new_activities     = $decoded['new_activities'] ?? [];
            $new_languages      = $decoded['new_languages'] ?? [];
            $behance            = $decoded['behance'] ?? '';
            $you_tube           = $decoded['you_tube'] ?? '';
            $expertise_skill    = $decoded['expertise_skill'] ?? '';
        }

        $activities    = $profile_meta && $profile_meta->activities ? json_decode($profile_meta->activities) : [];
        $portfoliodata = $profile_meta && $profile_meta->portfolio ? json_decode($profile_meta->portfolio) : [];

        $additionalFields = ! empty($profile_meta->additional_fields)
            ? json_decode($profile_meta->additional_fields, true)
            : [];

        $compant_todata = $additionalFields['compant_todata'] ?? [];

        $shortId   = $this->base62_encode_random(auth()->user()->id, 10, 'myrandomstr');
        $shortType = $this->base62_encode_string($type);

        $user_detail = UserdataResume::with('country', 'jobseeker', 'profile_meta')->where('user_id', auth()->user()->id)->where('resume_id', $resume->id)->first();
        if (isset($user_detail->id)) {
            $user_detail = UserdataResume::with('country', 'jobseeker', 'profile_meta')->where('user_id', auth()->user()->id)->where('resume_id', $resume->id)->first();
        } else {
            $user_detail = User::with('country', 'jobseeker', 'profile_meta')->where(['id' => auth()->user()->id])->first();
        }

        return view('frontend.profile.show_resume_edit', compact('countries', 'jobseeker', 'skills', 'have_skill', 'current_experience', 'previous_experience', 'projects', 'social_links', 'education_detail', 'languages', 'profile_meta', 'type', 'necessary_jobseeker_profiles_fields', 'necessary_profile_meta_fields', 'show_graph', 'allHobbies', 'hobbies', 'activities', 'portfoliodata', 'refrence', 'necessary_additional_fields', 'achievements', 'availableSoftSkill', 'availableGraphicDesign', 'availableUiuxDesign', 'availableCookingSkills', 'softSkills', 'talent_acquisition', 'graphic_design', 'uiux_design', 'honors_awards', 'video_introduction', 'compant_todata', 'references', 'cover_letter_to', 'quote', 'cover_letter_body', 'new_education', 'letter_to', 'spring_education', 'new_activities', 'new_languages', 'behance', 'you_tube', 'shortId', 'shortType', 'user_detail', 'availableexpertSkills'));
         } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            Toastr::error(__($e->getMessage()));

            return back();
        }
    }
    public function updateResume(Request $request)
    {

        if (isset($request->additional_fields)) {
            $sectionNames = [
                'skills_with_rating' => 'Skills With Rating',
                'graphic_design'     => 'Graphic Design',
                'uiux_design'        => 'Uiux Design',
                'honors_awards'      => 'Honors Awards',
                'new_activities'     => 'New Activities',
                'new_languages'      => 'New Languages',
            ];

            foreach ($request->additional_fields as $section => $items) {
                if (! is_array($items)) {
                    continue;
                }

                foreach (['skill', 'course_name', 'award_name', 'activity_name'] as $uniqueKey) {
                    if (isset($items[0][$uniqueKey])) {
                        $values = array_filter(array_map(function ($v) use ($uniqueKey) {
                            return strtolower(trim($v[$uniqueKey] ?? ''));
                        }, $items), function ($val) {
                            // 👇 filter out blank values
                            return $val !== '';
                        });

                        $duplicates = array_diff_assoc($values, array_unique($values));

                        if (! empty($duplicates)) {
                            $dupValue     = reset($duplicates);
                            $sectionLabel = $sectionNames[$section] ?? ucfirst(str_replace('_', ' ', $section));

                            return response()->json([
                                'status'  => 'error',
                                'message' => "Duplicate {$uniqueKey} '{$dupValue}' is not allowed in section: {$sectionLabel}.",
                            ], 422);
                        }
                    }
                }
            }
        }

        if (isset($request->skills_with_rating) && is_array($request->skills_with_rating)) {
            $skills = array_filter(array_map(function ($v) {
                return strtolower(trim($v['skill'] ?? ''));
            }, $request->skills_with_rating), function ($val) {
                return $val !== '';
            });

            $duplicates = array_diff_assoc($skills, array_unique($skills));

            if (! empty($duplicates)) {
                $dupValue = reset($duplicates);
                return response()->json([
                    'status'  => 'error',
                    'message' => "Duplicate skill '{$dupValue}' is not allowed in Skills With Rating.",
                ], 422);
            }
        }

        $resumeType = $request->resume_type;
        $resume     = Resume::where('type', $resumeType)->first();

        $necessary_jobseeker_profiles_fields = json_decode($resume->necessary_jobseeker_profiles_fields, true) ?? [];
        $necessary_profile_meta_fields       = json_decode($resume->necessary_profile_meta_fields, true) ?? [];

        $necessaryFields = array_merge($necessary_jobseeker_profiles_fields, $necessary_profile_meta_fields);

        $user_id          = $request->user_id;
        $JobseekerProfile = JobseekerProfile::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        if (isset($JobseekerProfile->id)) {
            $JobseekerProfile = JobseekerProfile::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        } else {
            $JobseekerProfile = JobseekerProfile::where('user_id', auth()->user()->id)->first();
        }

        $profile_meta = ProfileMeta::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        if (isset($profile_meta->id)) {
            $profile_meta = ProfileMeta::where('user_id', auth()->user()->id)->where('resumeid', $resume->id)->first();
        } else {
            $profile_meta = ProfileMeta::where('user_id', auth()->user()->id)->first();
        }

        $existingFields = [];
        if ($profile_meta && $profile_meta->additional_fields) {
            $decoded        = json_decode($profile_meta->additional_fields, true);
            $existingFields = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : [];
        }

        $newFields = $request->input('additional_fields', []);
        $videoUri  = null;
        if ($request->hasFile('additional_fields.video_introduction')
            && $request->file('additional_fields.video_introduction')->isValid()) {

            $file = $request->file('additional_fields.video_introduction');

            $vimeo = new Vimeo(
                env('VIMEO_CLIENT_ID'),
                env('VIMEO_CLIENT_SECRET'),
                env('VIMEO_ACCESS_TOKEN')
            );

            try {
                // Upload to Vimeo
                $videoUri = $vimeo->upload($file->getPathname(), [
                    'name' => "Video Introduction {$request->first_name} {$request->last_name}",
                    'description' => 'Uploaded via Resume Builder',
                ]);

                // Get video details
                $videoData = $vimeo->request($videoUri);
                $videoLink = $videoData['body']['link'] ?? null;

                // ✅ Replace file object with Vimeo link
                $newFields['video_introduction'] = $videoLink;

            } catch (\Exception $e) {
                return back()->with('error', 'Video upload failed: ' . $e->getMessage());
            }
        }

        $mergedFields = $this->array_merge_replace($existingFields, $newFields);

        $alwaysRequired = [
            'first_name'  => 'required|string',
            'phone'       => 'required|numeric',
            'email'       => 'required|email',
            'address'     => 'required',
            'address2'    => 'required',
            'state_id'    => 'required',
            'postal_code' => 'required',
        ];

        $conditionalRules = [
            'image'                 => 'mimes:jpeg,jpg,png|max:1024',
            'introduction'          => 'string',
            'social_links'          => 'array',
            'highest_qualification' => 'string|max:100',
            'graduation_year'       => 'digits:4|integer|min:1950|max:' . date('Y'),
            'university'            => 'string|max:255',
            'specialization'        => 'string|max:100',
            'employment_status'     => 'in:employed,unemployed,fresher',
            'preferred_job_roles'   => 'string|max:255',
            'preferred_industry'    => 'string|max:255',
            'preferred_locations'   => 'string|max:255',
            'key_skills'            => 'array',
            'willing_to_relocate'   => 'in:yes,no',
            'country_id'            => 'integer',
            'resume'                => 'file|mimes:pdf,doc,docx|max:2048',
            'disability_status'     => '',
            'career_break'          => '',
            'work_experience'       => 'string|max:3',
            'current_job_title'     => 'string|max:100',
            'current_company'       => 'string|max:200',
        ];

        // Build final rules
        $finalRules = $alwaysRequired;

        foreach ($conditionalRules as $field => $rule) {
            if ($field === 'resume' && in_array('resume_path', $necessaryFields)) {
                if (! $JobseekerProfile || empty($JobseekerProfile->resume_path)) {
                    $finalRules[$field] = 'nullable|' . $rule;
                } else {
                    $finalRules[$field] = 'nullable|' . $rule;
                }
            } elseif (in_array($field, $necessaryFields)) {
                $finalRules[$field] = 'required|' . $rule;
            } else {
                $finalRules[$field] = 'nullable|' . $rule;
            }
        }

        if ($request->has('current_experience')) {
            $finalRules['current_experience.joining_date'] = ['required'];
            $finalRules['current_experience.company_name'] = ['required'];
            $finalRules['current_experience.designation']  = ['required'];
            $finalRules['current_experience.job_profile']  = ['required'];
        }

        if ($request->has('skills_with_rating')) {
            $finalRules['skills_with_rating']          = ['nullable', 'array'];
            $finalRules['skills_with_rating.*.skill']  = ['required'];
            $finalRules['skills_with_rating.*.rating'] = ['required'];

        }

        if ($request->has('additional_fields.achievements')) {
            $yearRule = [
                'nullable',
                'digits:4',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ];
            $finalRules['additional_fields.achievements.*.year']        = $yearRule;
            $finalRules['additional_fields.achievements.*.medal']       = 'nullable|string|max:100';
            $finalRules['additional_fields.achievements.*.competition'] = 'nullable|string|max:255';
            $finalRules['additional_fields.achievements.*.location']    = 'nullable|string|max:255';
        }

        if ($request->has('additional_fields.compant_todata')) {
            $finalRules['additional_fields.compant_todata'] = ['nullable', 'array'];

            $finalRules['additional_fields.compant_todata.*.date']          = ['required', 'date'];
            $finalRules['additional_fields.compant_todata.*.name']          = ['required', 'string', 'max:40'];
            $finalRules['additional_fields.compant_todata.*.designation']   = ['required', 'string', 'max:40'];
            $finalRules['additional_fields.compant_todata.*.description']   = ['required', 'string', 'min:5', 'max:2000'];
            $finalRules['additional_fields.compant_todata.*.startmessage']  = ['required', 'string', 'max:20'];
            $finalRules['additional_fields.compant_todata.*.secondmessage'] = ['required', 'string', 'max:30'];
            $finalRules['additional_fields.compant_todata.*.platforms']     = ['required', 'string', 'max:200'];
            $finalRules['additional_fields.compant_todata.*.address_1']     = ['required', 'string', 'max:40'];
            $finalRules['additional_fields.compant_todata.*.country']       = ['required', 'string', 'max:40'];
            $finalRules['additional_fields.compant_todata.*.postal_code']   = ['required', 'string', 'max:20'];
        }

        if ($request->has('additional_fields.graphic_design')) {
            $finalRules['additional_fields.graphic_design'] = ['nullable', 'array'];

            $finalRules['additional_fields.graphic_design.*.skill']  = ['required'];
            $finalRules['additional_fields.graphic_design.*.rating'] = ['required'];
        }

        if ($request->has('additional_fields.soft_skills')) {
            $finalRules['additional_fields.soft_skills'] = ['nullable', 'array'];

            $finalRules['additional_fields.soft_skills.*.skill']  = ['required'];
            $finalRules['additional_fields.soft_skills.*.rating'] = ['required'];
        }

        if ($request->has('additional_fields.uiux_design')) {
            $finalRules['additional_fields.uiux_design'] = ['nullable', 'array'];

            $finalRules['additional_fields.uiux_design.*.skill']  = ['required'];
            $finalRules['additional_fields.uiux_design.*.rating'] = ['required'];
        }

        if ($request->has('introduction')) {
            $finalRules['introduction'] = ['required'];
        }

        if ($request->has('current_industry')) {
            $finalRules['current_industry'] = ['required'];
        }

        if ($request->has('current_department')) {
            $finalRules['current_department'] = ['required'];
        }

        if ($request->has('key_skills')) {
            $finalRules['key_skills'] = ['required', 'array', 'min:1'];
        }

// ✅ Talent Acquisition Validation
        if ($request->has('additional_fields.talent_acquisition')) {
            $finalRules['additional_fields.talent_acquisition']                = ['required', 'array', 'min:1'];
            $finalRules['additional_fields.talent_acquisition.*.title']        = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.talent_acquisition.*.description']  = ['required', 'string', 'max:500'];
            $finalRules['additional_fields.talent_acquisition.*.endorsements'] = ['required', 'numeric', 'max:9999'];
        }

// ✅ Honors & Awards Validation
        if ($request->has('additional_fields.honors_awards')) {
            $finalRules['additional_fields.honors_awards']                = ['required', 'array', 'min:1'];
            $finalRules['additional_fields.honors_awards.*.title']        = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.honors_awards.*.organization'] = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.honors_awards.*.year']         = [
                'required',
                'digits:4',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ];
        }

// ✅ References Validation
        if ($request->has('additional_fields.references')) {
            $finalRules['additional_fields.references']                   = ['required', 'array', 'min:1'];
            $finalRules['additional_fields.references.*.person_name']     = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.references.*.person_company']  = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.references.*.person_position'] = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.references.*.person_mobile']   = ['required', 'digits_between:7,12'];
        }

// ✅ Cover Letter To
        if ($request->has('additional_fields.cover_letter_to')) {
            $finalRules['additional_fields.cover_letter_to.name']        = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.cover_letter_to.designation'] = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.cover_letter_to.company']     = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.cover_letter_to.address']     = ['required', 'string', 'max:500'];
        }

// ✅ Quote
        if ($request->has('additional_fields.quote')) {
            $finalRules['additional_fields.quote'] = ['required', 'string', 'max:1000'];
        }

        if ($request->has('additional_fields.behance')) {
            $finalRules['additional_fields.behance'] = ['required', 'url', 'string', 'max:50'];
        }

        if ($request->has('additional_fields.you_tube')) {
            $finalRules['additional_fields.you_tube'] = ['required', 'url', 'string', 'max:50'];
        }

// ✅ Cover Letter Body
        if ($request->has('additional_fields.cover_letter_body')) {
            $finalRules['additional_fields.cover_letter_body.heading']  = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.cover_letter_body.language'] = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.cover_letter_body.intro']    = ['required', 'string', 'max:1000'];
            $finalRules['additional_fields.cover_letter_body.content']  = ['required', 'string', 'max:5000'];
        }

// ✅ Letter To
        if ($request->has('additional_fields.letter_to')) {
            $finalRules['additional_fields.letter_to.name']    = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.letter_to.content'] = ['required', 'string', 'max:2000'];
        }

// ✅ New Education Validation
        if ($request->has('additional_fields.new_education')) {
            $finalRules['additional_fields.new_education']                     = ['required', 'array', 'min:1'];
            $finalRules['additional_fields.new_education.*.course_name']       = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.new_education.*.school_name']       = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.new_education.*.from_year']         = ['required', 'date'];
            $finalRules['additional_fields.new_education.*.to_year']           = ['required', 'date', 'after_or_equal:additional_fields.new_education.*.from_year'];
            $finalRules['additional_fields.new_education.*.marks']             = ['required', 'string', 'max:50'];
            $finalRules['additional_fields.new_education.*.education_details'] = ['required', 'string', 'max:1000'];
        }

// ✅ Spring Education Validation
        if ($request->has('additional_fields.spring_education')) {
            $finalRules['additional_fields.spring_education'] = ['required', 'array', 'min:1'];

            $finalRules['additional_fields.spring_education.*.year'] = [
                'required',
                'digits:4',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ];

            $finalRules['additional_fields.spring_education.*.school'] = [
                'required',
                'string',
                'max:255',
            ];

            $finalRules['additional_fields.spring_education.*.degree'] = [
                'required',
                'string',
                'max:255',
            ];

            $finalRules['additional_fields.spring_education.*.gpa'] = [
                'required',
                'string',
                'max:50',
            ];

            // Optional fields
            $finalRules['additional_fields.spring_education.*.dean_list'] = [
                'nullable',
                'string',
                'max:255',
            ];

            $finalRules['additional_fields.spring_education.*.honors'] = [
                'nullable',
                'string',
                'max:255',
            ];
        }

// ✅ Achievements Validation
        if ($request->has('additional_fields.achievements')) {
            $finalRules['additional_fields.achievements'] = ['required', 'array', 'min:1'];

            $finalRules['additional_fields.achievements.*.year'] = [
                'required',
                'digits:4',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ];

            $finalRules['additional_fields.achievements.*.competition'] = [
                'required',
                'string',
                'max:255',
            ];

            $finalRules['additional_fields.achievements.*.location'] = [
                'required',
                'string',
                'max:255',
            ];
        }

// ✅ Previous Experience Validation
        if ($request->has('previous_experience')) {
            $finalRules['previous_experience'] = ['required', 'array', 'min:1'];

            $finalRules['previous_experience.*.company_name'] = [
                'required',
                'string',
                'max:255',
            ];

            $finalRules['previous_experience.*.designation'] = [
                'required',
                'string',
                'max:255',
            ];

            $finalRules['previous_experience.*.start_date'] = [
                'required',
                'date',
            ];

            $finalRules['previous_experience.*.end_date'] = [
                'nullable',
                'date',
                'after_or_equal:previous_experience.*.start_date',
            ];

            $finalRules['previous_experience.*.location'] = [
                'required',
                'string',
                'max:255',
            ];

            $finalRules['previous_experience.*.job_profile'] = [
                'required',
                'string',
                'max:2000',
            ];
        }

// ✅ Education Detail Validation
        if ($request->has('education_detail')) {
            $finalRules['education_detail'] = ['required', 'array', 'min:1'];

            $finalRules['education_detail.*.school']          = ['required', 'string', 'max:255'];
            $finalRules['education_detail.*.board']           = ['required', 'string', 'max:255'];
            $finalRules['education_detail.*.passing_year']    = ['required', 'digits:4', 'integer', 'min:1900', 'max:' . date('Y')];
            $finalRules['education_detail.*.course_name']     = ['required', 'string', 'max:255'];
            $finalRules['education_detail.*.course_type']     = ['required', 'string'];
            $finalRules['education_detail.*.course_duration'] = ['required', 'string', 'max:100'];
            $finalRules['education_detail.*.marks']           = ['required', 'string', 'max:50'];
            $finalRules['education_detail.*.details']         = ['nullable', 'string', 'max:1000'];
        }

// ✅ Disability Status & Career Break Validation
        if ($request->has('disability_status')) {
            $finalRules['disability_status'] = ['nullable'];
        }

        if ($request->has('career_break')) {
            $finalRules['career_break'] = ['nullable'];
        }

// ✅ Language Known Validation
        if ($request->has('language_known')) {
            $finalRules['language_known'] = ['required', 'array', 'min:1'];

            $finalRules['language_known.*.language']    = ['required', 'string', 'max:100'];
            $finalRules['language_known.*.proficiency'] = ['required', 'string', 'in:Beginner,Intermediate,Fluent'];
            $finalRules['language_known.*.scale']       = ['required', 'integer', 'min:1', 'max:10'];
        }

// ✅ New Languages Validation
        if ($request->has('additional_fields.new_languages')) {
            $finalRules['additional_fields.new_languages']            = ['required', 'array', 'min:1'];
            $finalRules['additional_fields.new_languages.*.language'] = ['required', 'string', 'max:100'];
            $finalRules['additional_fields.new_languages.*.scale']    = ['required', 'integer', 'min:1', 'max:5'];
        }

// ✅ Activities Validation
        if ($request->has('activities')) {
            $finalRules['activities']                = ['required', 'array', 'min:1'];
            $finalRules['activities.*.organization'] = ['required', 'string', 'max:255'];
            $finalRules['activities.*.role']         = ['required', 'string', 'max:255'];
            $finalRules['activities.*.location']     = ['required', 'string', 'max:255'];
        }

// ✅ New Activities Validation
        if ($request->has('additional_fields.new_activities')) {
            $finalRules['additional_fields.new_activities'] = ['required', 'array', 'min:1'];

            $finalRules['additional_fields.new_activities.*.organization'] = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.new_activities.*.role']         = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.new_activities.*.from_year']    = ['required', 'date'];
            $finalRules['additional_fields.new_activities.*.to_year']      = ['nullable', 'date', 'after_or_equal:additional_fields.new_activities.*.from_year'];
            $finalRules['additional_fields.new_activities.*.location']     = ['required', 'string', 'max:255'];
            $finalRules['additional_fields.new_activities.*.details']      = ['nullable', 'string', 'max:1000'];
        }

// ✅ Projects Validation
        if ($request->has('projects')) {
            $finalRules['projects'] = ['required', 'array', 'min:1'];

            $finalRules['projects.*.project_title'] = [
                'required',
                'string',
                'max:255',
            ];

            $finalRules['projects.*.client'] = [
                'required',
                'string',
                'max:255',
            ];

            $finalRules['projects.*.start_date'] = [
                'required',
                'date',
            ];

            $finalRules['projects.*.end_date'] = [
                'nullable',
                'date',
                'after_or_equal:projects.*.start_date',
            ];

            // ✅ if you have location inside projects, validate it like this:
            $finalRules['projects.*.location'] = [
                'nullable',
                'string',
                'max:255',
            ];

            $finalRules['projects.*.details'] = [
                'required',
                'string',
                'max:3000',
            ];
        }

// ✅ Reference Validation
        if ($request->has('reference')) {
            $finalRules['reference'] = ['required', 'array', 'min:1'];

            $finalRules['reference.*.name'] = [
                'required',
                'string',
                'max:255',
            ];

            $finalRules['reference.*.phone'] = [
                'required',
                'regex:/^[0-9]{7,15}$/',
            ];

            $finalRules['reference.*.email'] = [
                'required',
                'email',
                'max:255',
            ];
        }

// ✅ Employment Status
        if ($request->has('employment_status')) {
            $finalRules['employment_status'] = ['required'];
        }

// ✅ Nature of Job
        if ($request->has('nature_of_job')) {
            $finalRules['nature_of_job'] = [
                'required',
            ];
        }

// ✅ Preferred Shift
        if ($request->has('preferred_shift')) {
            $finalRules['preferred_shift'] = [
                'required',
            ];
        }

// ✅ Current Salary
        if ($request->has('current_salary')) {
            $finalRules['current_salary'] = [
                'required',
            ];
        }

// ✅ Current City
        if ($request->has('current_city')) {
            $finalRules['current_city'] = [
                'required',
                'string',
                'max:255',
            ];
        }

        if ($request->has('notice_period')) {
            $finalRules['notice_period'] = [
                'required',
            ];
        }

        if ($request->has('expected_salary')) {
            $finalRules['expected_salary'] = [
                'required',
            ];
        }

        if ($request->has('disability_status')) {
            $finalRules['disability_status'] = [
                'required',
            ];
        }

        if ($request->has('career_break')) {
            $finalRules['career_break'] = [
                'required',
            ];
        }

        $allRules = $finalRules;

        // Add dynamic validation rules
        if (! empty($resume->validation_rules)) {
            $decoded = json_decode($resume->validation_rules, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $validationRules = $decoded;

                if ($request->has('profile_summary')) {
                    if (! empty($validationRules['profile_summary'])) {
                        [$min, $max]                 = safeRange($validationRules['profile_summary']);
                        $allRules['profile_summary'] = "required|string|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('introduction')) {
                    if (! empty($validationRules['introduction'])) {
                        [$min, $max]              = safeRange($validationRules['introduction']);
                        $allRules['introduction'] = "required|string|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('current_experience')) {
                    if (! empty($validationRules['current_experience'])) {
                        [$min, $max]                                = safeRange($validationRules['current_experience']);
                        $allRules['current_experience.job_profile'] = "required|string|min:{$min}|max:{$max}";
                    }

                    if (! empty($validationRules['cuurentexcompany_name']['max'])) {
                        $max                                         = $validationRules['cuurentexcompany_name']['max'];
                        $allRules['current_experience.company_name'] = "nullable|string|max:{$max}";
                    }

                    if (! empty($validationRules['cuurentexjob_Designation']['max'])) {
                        $max                                        = $validationRules['cuurentexjob_Designation']['max'];
                        $allRules['current_experience.designation'] = "nullable|string|max:{$max}";
                    }
                }

                if ($request->has('projects')) {
                    if (! empty($validationRules['projects'])) {
                        [$min, $max]                    = safeRange($validationRules['projects']);
                        $allRules['projects.*.details'] = "required|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('social_links')) {
                    if (! empty($validationRules['social_links'])) {
                        [$min, $max] = safeRange($validationRules['social_links']);

                        $allRules['social_links']   = "array|min:{$min}|max:{$max}";
                        $allRules['social_links.*'] = 'required|url|max:50';
                    }
                }

                if ($request->has('language_known')) {
                    if (! empty($validationRules['language_known'])) {
                        [$min, $max] = safeRange($validationRules['language_known']);

                        // Validate each field in the nested array
                        $allRules['language_known']               = "array|min:{$min}|max:{$max}";
                        $allRules['language_known.*.language']    = "required|string";
                        $allRules['language_known.*.proficiency'] = "string";
                        $allRules['language_known.*.scale']       = "required|integer|min:1|max:10";
                    }
                }

                if ($request->has('education_detail')) {
                    if (! empty($validationRules['education_known'])) {
                        [$min, $max] = safeRange($validationRules['education_known']);

                        $allRules['education_detail'] = "nullable|array|min:{$min}|max:{$max}";

                        // validation for each education entry
                        $allRules['education_detail.*.school']          = "required|min:2|max:255";
                        $allRules['education_detail.*.board']           = "required|min:2|max:255";
                        $allRules['education_detail.*.passing_year']    = "required";
                        $allRules['education_detail.*.course_name']     = "required|min:2|max:100";
                        $allRules['education_detail.*.course_type']     = "required";
                        $allRules['education_detail.*.course_duration'] = "required";
                        $allRules['education_detail.*.marks']           = "required";
                        $allRules['education_detail.*.details']         = "required";
                    }
                }

                if ($request->has('previous_experience')) {
                    if (! empty($validationRules['previousexprience_known'])) {
                        [$min, $max] = safeRange($validationRules['previousexprience_known']);

                        $allRules['previous_experience'] = "nullable|array|min:{$min}|max:{$max}";

                        // Field-level validation for each experience entry
                        $allRules['previous_experience.*.company_name'] = "required|string|min:2|max:255";
                        $allRules['previous_experience.*.designation']  = "required|string|min:2|max:255";
                        $allRules['previous_experience.*.start_date']   = "required|date";
                        $allRules['previous_experience.*.end_date']     = "nullable|date|after_or_equal:previous_experience.*.start_date";
                        $allRules['previous_experience.*.location']     = "required|string|min:2|max:255";
                        $allRules['previous_experience.*.job_profile']  = "required";
                    }
                }

                if ($request->has('previous_experience')) {

                    if (! empty($validationRules['previousexcompany_name']['max'])) {
                        $max                                            = $validationRules['previousexcompany_name']['max'];
                        $allRules['previous_experience.*.company_name'] = "required|string|min:2|max:{$max}";
                    } else {
                        $allRules['previous_experience.*.company_name'] = "required|string|min:2|max:255";
                    }

// Designation
                    if (! empty($validationRules['previousexdesignation']['max'])) {
                        $max                                           = $validationRules['previousexdesignation']['max'];
                        $allRules['previous_experience.*.designation'] = "required|string|min:2|max:{$max}";
                    } else {
                        $allRules['previous_experience.*.designation'] = "required|string|min:2|max:255";
                    }

// Location
                    if (! empty($validationRules['previousexlocation']['max'])) {
                        $max                                        = $validationRules['previousexlocation']['max'];
                        $allRules['previous_experience.*.location'] = "required|string|min:2|max:{$max}";
                    } else {
                        $allRules['previous_experience.*.location'] = "required|string|min:2|max:255";
                    }

                    if (! empty($validationRules['previous_experience'])) {
                        [$min, $max]                                   = safeRange($validationRules['previous_experience']);
                        $allRules['previous_experience.*.job_profile'] = "required|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('education_detail')) {
                    if (! empty($validationRules['education_detail'])) {
                        [$min, $max]                            = safeRange($validationRules['education_detail']);
                        $allRules['education_detail.*.details'] = "required|string|min:{$min}|max:{$max}";
                    }
                }

                if (! empty($validationRules['first_name'])) {
                    [$min, $max]            = safeRange($validationRules['first_name']);
                    $allRules['first_name'] = "required|string|min:{$min}|max:{$max}";
                }

                if (! empty($validationRules['last_name'])) {
                    [$min, $max]           = safeRange($validationRules['last_name']);
                    $allRules['last_name'] = "required|string|min:{$min}|max:{$max}";
                }

                if (! empty($validationRules['useraddress'])) {
                    [$min, $max]         = safeRange($validationRules['useraddress']);
                    $allRules['address'] = "required|string|min:{$min}|max:{$max}";
                }

                if (! empty($validationRules['useraddress1'])) {
                    [$min, $max]          = safeRange($validationRules['useraddress1']);
                    $allRules['address2'] = "required|string|min:{$min}|max:{$max}";
                }

                if ($request->has('activities')) {
                    if (! empty($validationRules['metaactivity'])) {
                        [$min, $max] = safeRange($validationRules['metaactivity']);

                        // Validate each field in the nested array
                        $allRules['activities']                = "array|min:{$min}|max:{$max}";
                        $allRules['activities.*.organization'] = "required|min:5|max:50";
                        $allRules['activities.*.role']         = "required|min:1|max:50";
                        $allRules['activities.*.location']     = "required|min:5|max:50";
                    }
                }

                if ($request->has('portfolio')) {
                    if (! empty($validationRules['portfolio_pmeta'])) {
                        [$min, $max] = safeRange($validationRules['portfolio_pmeta']);

                        $allRules['portfolio']             = "array|min:{$min}|max:{$max}";
                        $allRules['portfolio.*.portfolio'] = 'required|url|max:25';
                    }
                }

                if ($request->has('skills_with_rating')) {
                    if (! empty($validationRules['skillwithrating'])) {
                        [$min, $max]                    = safeRange($validationRules['skillwithrating']);
                        $allRules['skills_with_rating'] = "required|array|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('additional_fields.soft_skills')) {
                    if (! empty($validationRules['softskills'])) {
                        [$min, $max]                               = safeRange($validationRules['softskills']);
                        $allRules['additional_fields.soft_skills'] = "required|array|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('additional_fields.talent_acquisition')) {
                    if (! empty($validationRules['talentskills'])) {
                        [$min, $max]                                      = safeRange($validationRules['talentskills']);
                        $allRules['additional_fields.talent_acquisition'] = "required|array|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('additional_fields.graphic_design')) {
                    if (! empty($validationRules['graphicdesignskills'])) {
                        [$min, $max]                                  = safeRange($validationRules['graphicdesignskills']);
                        $allRules['additional_fields.graphic_design'] = "required|array|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('additional_fields.uiux_design')) {
                    if (! empty($validationRules['uiuxskill'])) {
                        [$min, $max]                               = safeRange($validationRules['uiuxskill']);
                        $allRules['additional_fields.uiux_design'] = "required|array|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('additional_fields.honors_awards')) {
                    if (! empty($validationRules['honoraward'])) {
                        [$min, $max]                                 = safeRange($validationRules['honoraward']);
                        $allRules['additional_fields.honors_awards'] = "required|array|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('additional_fields.achievements')) {
                    if (! empty($validationRules['achivments'])) {
                        [$min, $max]                                = safeRange($validationRules['achivments']);
                        $allRules['additional_fields.achievements'] = "array|min:{$min}|max:{$max}";
                    }
                }

                if ($request->has('additional_fields.references')) {
                    if (! empty($validationRules['reference'])) {
                        [$min, $max]                              = safeRange($validationRules['reference']);
                        $allRules['additional_fields.references'] = "required|array|min:{$min}|max:{$max}";
                    }
                }

            }
        }

        // ✅ Single validate call
        $validated = $request->validate($allRules);

        // Handle signature upload
        $signaturePath = $profile_meta?->signature ?? null;

        if ($request->hasFile('signature') && $request->file('signature')->isValid()) {
            $file     = $request->file('signature');
            $fileName = 'signature_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/signatures'), $fileName);
            $signaturePath = 'uploads/signatures/' . $fileName;
        }

        $backgroundimgPath = $profile_meta?->background_image ?? null;

        if ($request->hasFile('background_image') && $request->file('background_image')->isValid()) {
            $file     = $request->file('background_image');
            $fileName = 'background_image_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/background_image'), $fileName);
            $backgroundimgPath = 'uploads/background_image/' . $fileName;
        }

        UserdataResume::updateOrCreate(
            [
                'user_id'   => $user_id,
                'resume_id' => $resume->id,
            ],
            [
                'first_name'  => $request->first_name,
                'last_name'   => $request->last_name,
                'phone'       => $request->phone,
                'email'       => $request->email,
                'address'     => $request->address,
                'address2'    => $request->address2,
                'postal_code' => $request->postal_code,
                'city_id'     => $request->city_id,
                'state_id'    => $request->state_id,
                'country_id'  => $request->country_id,
            ]
        );

        if ($request->hasFile('resume') && $request->file('resume')->isValid()) {
            $file            = $request->file('resume');
            $fileName        = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('resumes');
            $file->move($destinationPath, $fileName);
            $filenames = 'resumes/' . $fileName;
        } else {
            $filenames = $JobseekerProfile->resume_path;
        }

        $skillsWithRating = json_encode([]);
        $keySkills        = '';

        if ($request->input('skills_with_rating')) {
            $skillsWithRating = json_encode($request->input('skills_with_rating'));
        }

        if ($request->input('key_skills')) {
            $keySkills = implode(',', $request->input('key_skills'));
        }

        $exists = JobseekerProfile::where('user_id', $user_id)
            ->where('resumeid', $resume->id)
            ->exists();
        if ($exists) {
            $jobseeker = JobseekerProfile::updateOrCreate(
                ['user_id' => $user_id, 'resumeid' => $resume->id],
                [
                    'highest_qualification' => $request->highest_qualification ?? $JobseekerProfile->highest_qualification,
                    'graduation_year'       => $request->graduation_year ?? $JobseekerProfile->graduation_year,
                    'university'            => $request->university ?? $JobseekerProfile->university,
                    'specialization'        => $request->specialization ?? $JobseekerProfile->specialization,
                    'work_experience'       => $request->work_experience ?? $JobseekerProfile->work_experience,
                    'current_job_title'     => $request->current_job_title ?? $JobseekerProfile->current_job_title,
                    'current_company'       => $request->current_company ?? $JobseekerProfile->current_company,
                    'preferred_job_roles'   => $request->preferred_job_roles ?? $JobseekerProfile->preferred_job_roles,
                    'preferred_industry'    => $request->preferred_industry ?? $JobseekerProfile->preferred_industry,
                    'preferred_locations'   => $request->preferred_locations ?? $JobseekerProfile->preferred_locations,
                    'employment_status'     => $request->employment_status ?? $JobseekerProfile->employment_status,
                    'willing_to_relocate'   => $request->willing_to_relocate ?? $JobseekerProfile->willing_to_relocate,
                    'notice_period'         => $request->notice_period ?? $JobseekerProfile->notice_period,
                    'expected_salary'       => $request->expected_salary ?? $JobseekerProfile->expected_salary,
                    'certifications'        => $request->certifications ?? $JobseekerProfile->certifications,
                    'key_skills'            => $keySkills ?? $JobseekerProfile->key_skills,
                    'skills_with_rating'    => $skillsWithRating ?? $JobseekerProfile->skills_with_rating,
                    'resume_path'           => $filenames ?? $JobseekerProfile->resume_path,
                ]
            );
        } else {
            $jobseeker = JobseekerProfile::Create(
                [
                    'user_id'               => $user_id,
                    'highest_qualification' => $request->highest_qualification ?? $JobseekerProfile->highest_qualification,
                    'graduation_year'       => $request->graduation_year ?? $JobseekerProfile->graduation_year,
                    'university'            => $request->university ?? $JobseekerProfile->university,
                    'specialization'        => $request->specialization ?? $JobseekerProfile->specialization,
                    'work_experience'       => $request->work_experience ?? $JobseekerProfile->work_experience,
                    'current_job_title'     => $request->current_job_title ?? $JobseekerProfile->current_job_title,
                    'current_company'       => $request->current_company ?? $JobseekerProfile->current_company,
                    'preferred_job_roles'   => $request->preferred_job_roles ?? $JobseekerProfile->preferred_job_roles,
                    'preferred_industry'    => $request->preferred_industry ?? $JobseekerProfile->preferred_industry,
                    'preferred_locations'   => $request->preferred_locations ?? $JobseekerProfile->preferred_locations,
                    'employment_status'     => $request->employment_status ?? $JobseekerProfile->employment_status,
                    'willing_to_relocate'   => $request->willing_to_relocate ?? $JobseekerProfile->willing_to_relocate,
                    'notice_period'         => $request->notice_period ?? $JobseekerProfile->notice_period,
                    'expected_salary'       => $request->expected_salary ?? $JobseekerProfile->expected_salary,
                    'certifications'        => $request->certifications ?? $JobseekerProfile->certifications,
                    'key_skills'            => $keySkills ?? $JobseekerProfile->key_skills,
                    'skills_with_rating'    => $skillsWithRating ?? $JobseekerProfile->skills_with_rating,
                    'resume_path'           => $filenames ?? $JobseekerProfile->resume_path,
                    'resumeid'              => $resume->id,
                ]
            );

        }

        $existspmeta = ProfileMeta::where('user_id', $user_id)
            ->where('resumeid', $resume->id)
            ->exists();

        $projectsdata = [];
        if ($request->has('projects')) {

            foreach ($request->projects as $i => $project) {
                // handle image upload
                if (isset($project['image']) && $project['image'] instanceof \Illuminate\Http\UploadedFile) {
                    $file     = $project['image'];
                    $filename = time() . "_project_" . $i . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('public/projects', $filename);
                    $project['image'] = $filename;
                }

                $projectsdata[] = $project;
            }
        }

        if ($existspmeta) {
            ProfileMeta::updateOrCreate(
                ['user_id' => $user_id, 'resumeid' => $resume->id],
                [
                    'introduction'        => $request->introduction ?? $profile_meta?->introduction ?? null,
                    'job_type'            => $request->job_type ?? $profile_meta?->job_type ?? null,
                    'nature_of_job'       => $request->nature_of_job ?? $profile_meta?->nature_of_job ?? null,
                    'preferred_shift'     => $request->preferred_shift ?? $profile_meta?->preferred_shift ?? null,

                    'disability_status'   => $request->has('disability_status')
                        ? (($request->disability_status === 'yes' || $request->disability_status == 1) ? 1 : 2)
                        : ($profile_meta?->disability_status ?? 2),

                    'career_break'        => $request->has('career_break')
                        ? (($request->career_break === 'yes' || $request->career_break == 1) ? 1 : 2)
                        : ($profile_meta?->career_break ?? 2),

                    'joining_date'        => $request->joining_date ?? $profile_meta?->joining_date ?? null,
                    'profile_summary'     => $request->profile_summary ?? $profile_meta?->profile_summary ?? null,
                    'current_salary'      => $request->current_salary ?? $profile_meta?->current_salary ?? null,
                    'current_city'        => $request->current_city ?? $profile_meta?->current_city ?? null,
                    'current_industry'    => $request->current_industry ?? $profile_meta?->current_industry ?? null,
                    'current_department'  => $request->current_department ?? $profile_meta?->current_department ?? null,

                    'current_experience'  => $request->current_experience
                        ? json_encode($request->current_experience)
                        : ($profile_meta?->current_experience ?? null),

                    'previous_experience' => $request->previous_experience
                        ? json_encode($request->previous_experience)
                        : ($profile_meta?->previous_experience ?? null),

                    'project'             => ! empty($projectsdata)
                        ? json_encode($projectsdata)
                        : ($profile_meta?->project ?? null),

                    'education_detail'    => $request->education_detail
                        ? json_encode($request->education_detail)
                        : ($profile_meta?->education_detail ?? null),

                    'language_known'      => $request->language_known
                        ? json_encode($request->language_known)
                        : ($profile_meta?->language_known ?? null),

                    'user_id'             => $user_id,

                    'social_links'        => ! empty($request->social_links)
                        ? json_encode($request->social_links)
                        : ($profile_meta?->social_links ?? null),

                    'hobbies'             => $request->hobbies
                        ? json_encode($request->hobbies)
                        : ($profile_meta?->hobbies ?? null),

                    'activities'          => $request->activities
                        ? json_encode($request->activities)
                        : ($profile_meta?->activities ?? null),

                    'portfolio'           => $request->portfolio
                        ? json_encode($request->portfolio)
                        : ($profile_meta?->portfolio ?? null),

                    'additional_fields'   => json_encode($mergedFields),

                    'reference'           => $request->reference
                        ? json_encode($request->reference)
                        : ($profile_meta?->reference ?? null),
                    'signature'           => $signaturePath,
                    'background_image'    => $backgroundimgPath,
                ]

            );
        } else {
            ProfileMeta::Create(
                [
                    'user_id'             => $user_id,
                    'introduction'        => $request->introduction ?? $profile_meta?->introduction ?? null,
                    'job_type'            => $request->job_type ?? $profile_meta?->job_type ?? null,
                    'nature_of_job'       => $request->nature_of_job ?? $profile_meta?->nature_of_job ?? null,
                    'preferred_shift'     => $request->preferred_shift ?? $profile_meta?->preferred_shift ?? null,

                    'disability_status'   => $request->has('disability_status')
                        ? (($request->disability_status === 'yes' || $request->disability_status == 1) ? 1 : 2)
                        : ($profile_meta?->disability_status ?? 2),

                    'career_break'        => $request->has('career_break')
                        ? (($request->career_break === 'yes' || $request->career_break == 1) ? 1 : 2)
                        : ($profile_meta?->career_break ?? 2),

                    'joining_date'        => $request->joining_date ?? $profile_meta?->joining_date ?? null,
                    'profile_summary'     => $request->profile_summary ?? $profile_meta?->profile_summary ?? null,
                    'current_salary'      => $request->current_salary ?? $profile_meta?->current_salary ?? null,
                    'current_city'        => $request->current_city ?? $profile_meta?->current_city ?? null,
                    'current_industry'    => $request->current_industry ?? $profile_meta?->current_industry ?? null,
                    'current_department'  => $request->current_department ?? $profile_meta?->current_department ?? null,

                    'current_experience'  => $request->current_experience
                        ? json_encode($request->current_experience)
                        : ($profile_meta?->current_experience ?? null),

                    'previous_experience' => $request->previous_experience
                        ? json_encode($request->previous_experience)
                        : ($profile_meta?->previous_experience ?? null),

                    'project'             => ! empty($projectsdata)
                        ? json_encode($projectsdata)
                        : ($profile_meta?->project ?? null),

                    'education_detail'    => $request->education_detail
                        ? json_encode($request->education_detail)
                        : ($profile_meta?->education_detail ?? null),

                    'language_known'      => $request->language_known
                        ? json_encode($request->language_known)
                        : ($profile_meta?->language_known ?? null),

                    'user_id'             => $user_id,

                    'social_links'        => ! empty($request->social_links)
                        ? json_encode($request->social_links)
                        : ($profile_meta?->social_links ?? null),

                    'hobbies'             => $request->hobbies
                        ? json_encode($request->hobbies)
                        : ($profile_meta?->hobbies ?? null),

                    'activities'          => $request->activities
                        ? json_encode($request->activities)
                        : ($profile_meta?->activities ?? null),

                    'portfolio'           => $request->portfolio
                        ? json_encode($request->portfolio)
                        : ($profile_meta?->portfolio ?? null),

                    'additional_fields'   => json_encode($mergedFields),

                    'reference'           => $request->reference
                        ? json_encode($request->reference)
                        : ($profile_meta?->reference ?? null),
                    'signature'           => $signaturePath,
                    'background_image'    => $backgroundimgPath,
                    'resumeid'            => $resume->id,
                ]

            );
        }
        if ($resumeType == 'template2') {
            Linkdien::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                ],
                [
                    'type' => 'template2',
                ]
            );
        }

        Checkusertemplatehistory::create([
            'user_id'       => auth()->id(),
            'template_type' => $resumeType,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Resume updated successfully.']);
    }

    /**
     * @author : kalpana
     * @return : json
     * @param : array
     * */

    public function addStudentProfile(Request $request)
    {

        $alwaysRequired = [
            'first_name'            => 'required|string',
            'phone'                 => 'required|numeric|unique:users,phone,' . $request->user_id,
            'email'                 => 'required|email|unique:users,email,' . $request->user_id,
            'address_1'             => 'required',
            'address2'              => 'required',
            'state_id'              => 'required',
            'highest_qualification' => 'string|max:100',
            'graduation_year'       => 'digits:4|integer|min:1950|max:' . date('Y'),
            'university'            => 'string|max:255',
            'specialization'        => 'string|max:100',
            'employment_status'     => 'in:employed,unemployed,fresher',
            'preferred_job_roles'   => 'string|max:255',
            'preferred_industry'    => 'string|max:255',
            'preferred_locations'   => 'string|max:255',
            'key_skills'            => 'array',
            'willing_to_relocate'   => 'in:yes,no',
            'country_id'            => 'integer',
            'resume'                => 'file|mimes:pdf,doc,docx|max:2048',
        ];

        // Build final rules
        $finalRules = $alwaysRequired;

        $validated = $request->validate($finalRules);

        $user              = User::find($request->user_id);
        $user->first_name  = $request->first_name;
        $user->last_name   = $request->last_name;
        $user->phone       = $request->phone;
        $user->email       = $request->email;
        $user->address     = $request->address_1;
        $user->address2    = $request->address2;
        $user->postal_code = $request->postal_code;
        $user->city_id     = $request->city_id;
        $user->state_id    = $request->state_id;
        $user->country_id  = $request->country_id;
        $user->save();

        if ($request->hasFile('resume') && $request->file('resume')->isValid()) {
            $file            = $request->file('resume');
            $fileName        = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('resumes');
            $file->move($destinationPath, $fileName);
            $filenames = 'resumes/' . $fileName;
        } else {
            $filenames = '';
        }

        $skillsWithRating = json_encode([]);
        $keySkills        = '';

        if ($request->input('skills_with_rating')) {
            $skillsWithRating = json_encode($request->input('skills_with_rating'));
        }

        if ($request->input('key_skills')) {
            $keySkills = implode(',', $request->input('key_skills'));
        }

        $jobseeker = JobseekerProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'highest_qualification' => $request->highest_qualification,
                'graduation_year'       => $request->graduation_year,
                'university'            => $request->university,
                'specialization'        => $request->specialization,
                'work_experience'       => $request->work_experience,
                'current_job_title'     => $request->current_job_title,
                'current_company'       => $request->current_company,
                'preferred_job_roles'   => $request->preferred_job_roles,
                'preferred_industry'    => $request->preferred_industry,
                'preferred_locations'   => $request->preferred_locations,
                'employment_status'     => $request->employment_status,
                'willing_to_relocate'   => $request->willing_to_relocate,
                'notice_period'         => $request->notice_period,
                'expected_salary'       => $request->expected_salary,
                'certifications'        => $request->certifications,
                'key_skills'            => $keySkills,
                'skills_with_rating'    => $skillsWithRating,
                'resume_path'           => $filenames,
            ]
        );

    }

    public function addStudentProfilewithform(Request $request)
    {
        // -------------- Validation rules --------------
        // Make sure required matches columns that are NOT NULL in DB
        $rules = [
            'first_name'            => 'required|string|max:255',
            'phone'                 => 'required|numeric|unique:users,phone,' . $request->user_id,
            'email'                 => 'required|email|unique:users,email,' . $request->user_id,
            'address_1'             => 'required|string|max:255',
            'address2'              => 'required|string|max:255',
            'state_id'              => 'required|integer',
            'country_id'            => 'nullable|integer',
            'highest_qualification' => 'nullable|string|max:100',
            'graduation_year'       => 'nullable|digits:4|integer|min:1950|max:' . date('Y'),
            'university'            => 'nullable|string|max:255',
            'specialization'        => 'nullable|string|max:100',
            // These two are required because your DB complained about them being NULL
            'employment_status'     => 'required|in:employed,unemployed,fresher',
            'preferred_job_roles'   => 'nullable|string|max:255',
            'preferred_industry'    => 'nullable|string|max:255',
            'preferred_locations'   => 'nullable|string|max:255',
            'key_skills'            => 'nullable|array',
            'willing_to_relocate'   => 'required|in:yes,no',
            'resume'                => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'skills_with_rating'    => 'nullable|array',
        ];

        // Helper: humanize a DB/field name -> label
        $humanize = function ($field) {
            return ucwords(str_replace(['_', '-'], ' ', $field));
        };

        // Helper: try map DB index name to a field name for duplicate-key errors
        $mapIndexToField = function ($indexName) {
            // common index patterns -> field names
            $map = [
                'users_phone_unique' => 'phone',
                'users_email_unique' => 'email',
                'users_phone'        => 'phone',
                'users_email'        => 'email',
            ];

            foreach ($map as $k => $v) {
                if (stripos($indexName, $k) !== false || stripos($indexName, $v) !== false) {
                    return $v;
                }
            }

            // fallback: try to extract a field-like token from the index name
            if (preg_match('/([a-z0-9_]+)_unique/i', $indexName, $m)) {
                return $m[1];
            }

            return null;
        };

        // Validate first (returns 422 JSON for validation errors)
        $validator = \Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        \DB::beginTransaction();

        try {
            // Update user
            $user = User::findOrFail($request->user_id);

            $user->first_name  = $request->input('first_name');
            $user->last_name   = $request->input('last_name');
            $user->phone       = $request->input('phone');
            $user->email       = $request->input('email');
            $user->address     = $request->input('address_1');
            $user->address2    = $request->input('address2');
            $user->postal_code = $request->input('postal_code');
            $user->city_id     = $request->input('city_id');
            $user->state_id    = $request->input('state_id');
            $user->country_id  = $request->input('country_id');
            $user->save();

            // File upload
            $filenames = '';
            if ($request->hasFile('resume') && $request->file('resume')->isValid()) {
                $file            = $request->file('resume');
                $fileName        = time() . '_' . $file->getClientOriginalName();
                $destinationPath = public_path('resumes');
                $file->move($destinationPath, $fileName);
                $filenames = 'resumes/' . $fileName;
            } else {
                $filenames = '';
            }

            // Prepare skills
            $skillsWithRating = $request->input('skills_with_rating') ? json_encode($request->input('skills_with_rating')) : json_encode([]);
            $keySkills        = $request->input('key_skills') ? implode(',', $request->input('key_skills')) : '';

            // Prepare jobseeker data ensuring required DB columns are not null
            $jobData = [
                'highest_qualification' => $request->input('highest_qualification') ?? '',
                'graduation_year'       => $request->input('graduation_year') ?? null,
                'university'            => $request->input('university') ?? '',
                'specialization'        => $request->input('specialization') ?? '',
                'work_experience'       => $request->input('work_experience') ?? '',
                'current_job_title'     => $request->input('current_job_title') ?? '',
                'current_company'       => $request->input('current_company') ?? '',
                'preferred_job_roles'   => $request->input('preferred_job_roles') ?? '',
                'preferred_industry'    => $request->input('preferred_industry') ?? '',
                'preferred_locations'   => $request->input('preferred_locations') ?? '',
                'employment_status'     => $request->input('employment_status'),   // required by validation
                'willing_to_relocate'   => $request->input('willing_to_relocate'), // required
                'notice_period'         => $request->input('notice_period') ?? '',
                'expected_salary'       => $request->input('expected_salary') ?? null,
                'certifications'        => $request->input('certifications') ?? '',
                'key_skills'            => $keySkills,
                'skills_with_rating'    => $skillsWithRating,
                'resume_path'           => $filenames,
            ];

            JobseekerProfile::updateOrCreate(['user_id' => $user->id], $jobData);

            \DB::commit();

            return response()->json(['message' => 'Profile updated successfully!'], 200);

        } catch (\Illuminate\Database\QueryException $e) {
            \DB::rollBack();

            $sqlMessage = $e->getMessage();

            // 1) Column X cannot be null
            if (preg_match("/Column '([^']+)' cannot be null/i", $sqlMessage, $m)) {
                $col   = $m[1];
                $label = $humanize($col);
                return response()->json([
                    'errors' => [
                        $col => ["{$label} is required. Please fill this field."],
                    ],
                ], 422);
            }

            // 2) Duplicate entry '...' for key '...'
            if (preg_match("/Duplicate entry '([^']+)' for key '([^']+)'/i", $sqlMessage, $m)) {
                $index = $m[2];
                $field = $mapIndexToField($index) ?? 'field';
                $label = $humanize($field);
                return response()->json([
                    'errors' => [
                        $field => ["{$label} already exists. Please use a different value."],
                    ],
                ], 422);
            }

            // 3) Foreign key constraint fails (optional friendly message)
            if (stripos($sqlMessage, 'foreign key constraint') !== false || stripos($sqlMessage, 'a foreign key constraint fails') !== false) {
                return response()->json([
                    'message' => 'A referenced record was not found (foreign key constraint). Please check any related selections.',
                ], 422);
            }

            // Generic safe message for production
            return response()->json([
                'message' => 'Something went wrong while saving your profile. Please check each field carefully and try again.',
            ], 500);

        } catch (\Exception $e) {
            \DB::rollBack();

            return response()->json([
                'message' => 'Something went wrong while saving your profile. Please check each field carefully and try again.',
            ], 500);
        }
    }

    private function is_list_array(array $arr): bool
    {
        return array_keys($arr) === range(0, count($arr) - 1);
    }

    private function array_merge_replace(array $existing, array $new): array
    {
        foreach ($new as $key => $value) {
            if (isset($existing[$key]) && is_array($existing[$key]) && is_array($value)) {
                if ($this->is_list_array($existing[$key]) && $this->is_list_array($value)) {
                    // If both arrays are lists -> REPLACE the whole thing
                    $existing[$key] = $value;
                } else {
                    // Otherwise, recurse (for associative arrays)
                    $existing[$key] = $this->array_merge_replace($existing[$key], $value);
                }
            } else {
                // Simple replacement
                $existing[$key] = $value;
            }
        }
        return $existing;
    }

    // Encode function
    private function base62_encode_random($num, $length = 10, $queryKey = 'myrandomstr')
    {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $base  = strlen($chars);

        // Encode the actual number in base62
        $encodedNum = '';
        while ($num > 0) {
            $encodedNum = $chars[$num % $base] . $encodedNum;
            $num        = (int) ($num / $base);
        }

        $encodedNum = $encodedNum ?: $chars[0];

        // Generate random prefix to reach total length
        $randomLength = max(0, $length - strlen($encodedNum));
        $randomPrefix = '';
        for ($i = 0; $i < $randomLength; $i++) {
            $randomPrefix .= $chars[random_int(0, $base - 1)];
        }

        // Combine random prefix + marker
        //return '?' . $queryKey . '=' . $encodedNum;
        return $encodedNum;
    }

    private function base62_encode_string($str)
    {
        return rtrim(strtr(base64_encode($str), '+/', '-_'), '=');
    }

    // public function resumeparseupload(Request $request)
    // {
    //     $request->validate([
    //         'resume' => 'required|file|mimes:pdf,doc,docx,xlsx,xls|max:5120',
    //     ]);

    //     $file      = $request->file('resume');
    //     $extension = strtolower($file->getClientOriginalExtension());

    //     try {
    //         // Extract text from any file type
    //         $text = $this->extractTextFromFile($file, $extension);
    //         if (! $text || trim($text) === '') {
    //             throw new Exception('No text extracted from the file.');
    //         }

    //         // Parse resume into structured data
    //         $parsedData = $this->parseResume($text);

    //         // ✅ Return data in the exact format your JS expects
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Resume parsed successfully.',
    //             'parsed'  => [
    //                 'name'           => [
    //                     'first' => $parsedData['scalars']['first_name'] ?? '',
    //                     'last'  => $parsedData['scalars']['last_name'] ?? '',
    //                 ],
    //                 'emails'         => [$parsedData['scalars']['email'] ?? ''],
    //                 'phoneNumbers'   => [$parsedData['scalars']['phone'] ?? ''],
    //                 'location'       => [
    //                     'city'    => $parsedData['scalars']['address'] ?? '',
    //                     'address' => $parsedData['scalars']['address2'] ?? '',
    //                 ],
    //                 'summary'        => $parsedData['introduction'] ?? '',
    //                 'education'      => $parsedData['education'] ?? [],
    //                 'workExperience' => $parsedData['experience'] ?? [],
    //                 'projects'       => $parsedData['projects'] ?? [],
    //                 'skills'         => $parsedData['skills'] ?? [],
    //                 'hobbies'        => $parsedData['hobbies'] ?? [],
    //                 'languages'      => $parsedData['languages'] ?? [],
    //                 'social_links'   => $parsedData['social'] ?? [],
    //                 'sections'       => array_map(fn($text, $section) => [
    //                     'sectionType' => ucfirst($section),
    //                     'text'        => $text,
    //                 ], $parsedData['sections'] ?? [], array_keys($parsedData['sections'] ?? [])),
    //             ]
    //         ]);
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Parsing failed: ' . $e->getMessage(),
    //         ], 400);
    //     }
    // }

    private function extractTextFromFile($file, $extension)
    {
        $path = $file->getRealPath();

        switch ($extension) {
            case 'pdf':
                $parser = new PdfParser();
                $pdf    = $parser->parseFile($path);
                return (string) $pdf->getText();

            case 'docx':
                $phpWord = PhpWordFactory::load($path);
                $text    = '';

                foreach ($phpWord->getSections() as $section) {
                    foreach ($section->getElements() as $element) {
                        $text .= $this->extractTextFromElement($element);
                    }
                }

                return $text; // ✅ Important!

            case 'xlsx':
            case 'xls':
                $spreadsheet = SpreadsheetFactory::load($path);
                $textLines   = [];
                foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
                    $rows = $worksheet->toArray();
                    foreach ($rows as $row) {
                        $line = implode(' | ', array_map(function ($cell) {
                            return ($cell === null) ? '' : (string) $cell;
                        }, $row));
                        $line = trim($line);
                        if ($line !== '') {
                            $textLines[] = $line;
                        }

                    }
                }
                $lines = array_unique($textLines);
                return implode("\n", $lines);

            case 'txt':
                return file_get_contents($path);

            default:
                throw new Exception('Unsupported file type: ' . $extension);
        }
    }

    private function parseResume($text)
    {
        $scalars     = $this->tryFillScalarsFromText($text);
        $cleanedText = $this->cleanTextAfterHeaderExtraction($text, $scalars);
        $cleanedText = $this->normalize($cleanedText);
        $sections    = $this->splitIntoSections($cleanedText);

        $experience   = $this->parseExperience($sections['experience'] ?? '');
        $education    = $this->parseEducation($sections['education'] ?? '');
        $projects     = $this->parseProjects($sections['projects'] ?? '');
        $skills       = $this->parseSkills($sections['skills'] ?? '');
        $hobbies      = $this->parseHobbies($sections['hobbies'] ?? '');
        $introduction = $this->parseIntroduction($sections['introduction'] ?? '');

        $professional = $this->extractProfessionalDetails($cleanedText, $experience, $education);
        $social       = $this->parseSocialLinks($cleanedText);
        $languages    = $this->parseLanguages(($sections['skills'] ?? '') . "\n" . $cleanedText);

        // ✅ Fallback: detect education lines even if no "Education" section found
if (empty($education)) {
    $possibleEduLines = [];
    $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/u', $cleanedText))));
    foreach ($lines as $ln) {
        if (
            preg_match('/\b(B\.?Com|B\.?Tech|MBA|MCA|BCA|B\.?Sc|M\.?Sc|High School|Intermediate|10th|12th|Diploma|Bachelor|Master)\b/i', $ln)
            || preg_match('/\b(from|university|college|board|academy)\b/i', $ln)
        ) {
            $possibleEduLines[] = $ln;
        }
    }
    if (!empty($possibleEduLines)) {
        $education = $this->parseEducation(implode("\n", $possibleEduLines));
    }
}


        return [
            'scalars'      => $scalars,
            'sections'     => $sections,
            'experience'   => $experience,
            'education'    => $education,
            'projects'     => $projects,
            'skills'       => $skills,
            'hobbies'      => $hobbies,
            'introduction' => $introduction,
            'professional' => $professional,
            'social'       => $social,
            'languages'    => $languages,
        ];
    }

    // ----------------- Utility & Normalization -----------------
    private function normalize($raw)
    {
        $t = str_replace(["\r", "\xA0"], ["\n", " "], (string) $raw);
        $t = preg_replace('/[ \t]+/u', ' ', $t);
        $t = preg_replace('/\n[ \t]+/u', "\n", $t);
        $t = str_replace(['•', '▪', '◦', '●'], '•', $t);
        $t = str_replace(['–', '—'], '-', $t);
        $t = preg_replace('/\n{3,}/u', "\n\n", $t);
        $t = preg_replace('/ {2,}/u', ' ', $t);

        $half = (int) floor(mb_strlen($t, 'UTF-8') / 2);
        if ($half > 0 && mb_substr($t, 0, $half, 'UTF-8') === mb_substr($t, $half, $half, 'UTF-8')) {
            $t = mb_substr($t, 0, $half, 'UTF-8');
        }
        return trim($t);
    }

    // Levenshtein already present in PHP as built-in; we'll wrap to keep similarity
    private function levenshteinDistance($a, $b)
    {
        return levenshtein((string) $a, (string) $b);
    }

    private function fuzzyMatch($str, $keywords, $threshold = 0.8)
    {
        $clean = strtolower(preg_replace('/[^a-z\s]/u', ' ', (string) $str));
        foreach ($keywords as $k) {
            $dist = $this->levenshteinDistance($clean, strtolower($k));
            if ($dist === 0) {
                return true;
            }

            if (max(strlen($clean), strlen($k)) === 0) {
                continue;
            }

            if ($dist / max(strlen($clean), strlen($k)) < (1 - $threshold)) {
                return true;
            }
        }
        return false;
    }

    private function normalizeHeaderText($line)
    {
        if (! $line) {
            return "";
        }

        // merge spaced-out uppercase letters
        $line = preg_replace_callback('/(\b[A-Z])(?:\s(?=[A-Z]))+/u', function ($m) {
            return preg_replace('/\s+/u', '', $m[0]);
        }, $line);
        $line = preg_replace('/[^a-zA-Z0-9\s]/u', '', $line);
        $line = preg_replace('/\s+/u', ' ', $line);
        return trim($line);
    }

    private function detectHeader($line, $lineIndex, $totalLines)
    {
        $line = preg_replace("/\s+/u", " ", $line);

        $clean = strtolower($this->normalizeHeaderText($line));
        if (! $clean || mb_strlen($clean, 'UTF-8') > 120) {
            return null;
        }

        $replacements = [
            "carrier objective"         => "career objective",
            "educational qualification" => "education",
            "computer skills"           => "technical skills",
            "professional summary"      => "profile summary",
            "professional synopsis"     => "profile summary",
            "academic qualification"    => "education",
            "academic record"           => "education",
        ];
        if (isset($replacements[$clean])) {
            $clean = $replacements[$clean];
        }

        $bestScore   = 0;
        $bestSection = null;

        foreach ($this->sectionConfig as $section => $keywords) {
            $score = 0;
            foreach ($keywords as $keyword) {
                $k = strtolower($keyword);
                if (strpos($clean, $k) !== false) {
                    $score += 70;
                } elseif ($this->fuzzyMatch($clean, [$k], 0.65)) {
                    $score += 40;
                }

            }
            if ($totalLines > 0 && ($lineIndex / max(1, $totalLines)) < 0.3) {
                $score += 20;
            }

            if ($score > $bestScore) {
                $bestScore   = $score;
                $bestSection = $section;
            }
        }
        return $bestScore >= 20 ? $bestSection : null;
    }

    public function splitIntoSections($text)
    {
        $lines      = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/u', (string) $text))));
        $totalLines = count($lines);
        $sections   = [
            'introduction' => [],
            'experience'   => [],
            'education'    => [],
            'projects'     => [],
            'skills'       => [],
            'hobbies'      => [],
        ];
        $current = null;

        foreach ($lines as $i => $line) {
           $isAllCaps = (mb_strtoupper($line, 'UTF-8') === $line) && mb_strlen($line) < 80;
            $isLikelyHeader = (mb_strlen($line, 'UTF-8') < 120) && ($isAllCaps || preg_match('/^[A-Za-z\s&0-9\.,:]+$/u', $line));

            $section        = $isLikelyHeader ? $this->detectHeader($line, $i, $totalLines) : null;
            if ($section) {
                $current = $section;
                continue;
            }
            if ($current === "skills" && preg_match('/\b(languages?|address|contact|social|details|linkedin|github|hobbies|objective|summary|profile)\b/ui', $line)) {
                $current = null;
                continue;
            }
            if ($current) {
                $sections[$current][] = $line;
            }
        }

        // Fallback: if introduction empty, put unclassified top lines
        $allSectionLines = [];
        foreach ($sections as $arr) {
            $allSectionLines = array_merge($allSectionLines, $arr);
        }

        $unclassified = array_values(array_filter($lines, function ($l) use ($allSectionLines) {
            return ! in_array($l, $allSectionLines);
        }));
        if (count($unclassified) > 0 && empty($sections['introduction'])) {
            $sections['introduction'] = array_slice($unclassified, 0, 10);
        }

        // stringify
        foreach ($sections as $k => $v) {
            $sections[$k] = implode("\n", $v);
        }

        if (empty($sections['education']) && preg_match('/(B\.?Com|Bachelor|University|College|Board|Educational Qualification)/i', $text)) {
            if (preg_match('/(Educational Qualification.*?)(?:Computer Skills|Declaration|$)/is', $text, $match)) {
                $sections['education'] = trim($match[1]);
            }
        }

        return $sections;
    }

    // ---------------- Date parsing ----------------
    private function smartParseDate($str, $isStart = true)
    {
        if (! $str) {
            return "";
        }

        $s = preg_replace('/[–—]/u', '-', (string) $str);
        $s = preg_replace('/\s+to\s+/iu', '-', $s);
        $s = preg_replace('/\bto\b/i', '-', $s);

        $s = trim($s);

        if (preg_match('/present|current/i', $s)) {
            return (new \DateTime())->format('Y-m-d');
        }

        $monthMap = [
            'jan' => 1, 'january'   => 1, 'janv'      => 1, 'enero'      => 1,
            'feb' => 2, 'february'  => 2, 'fevr'      => 2, 'febrero'    => 2,
            'mar' => 3, 'march'     => 3, 'mars'      => 3, 'marzo'      => 3,
            'apr' => 4, 'april'     => 4, 'avr'       => 4, 'abril'      => 4,
            'may' => 5, 'mai'       => 5, 'mayo'      => 5,
            'jun' => 6, 'june'      => 6, 'juin'      => 6, 'junio'      => 6,
            'jul' => 7, 'july'      => 7, 'juil'      => 7, 'julio'      => 7,
            'aug' => 8, 'august'    => 8, 'aout'      => 8, 'agosto'     => 8,
            'sep' => 9, 'sept'      => 9, 'september' => 9, 'septiembre' => 9,
            'oct' => 10, 'october'  => 10, 'oct'      => 10, 'octubre'   => 10,
            'nov' => 11, 'november' => 11, 'nov'      => 11, 'noviembre' => 11,
            'dec' => 12, 'december' => 12, 'dec'      => 12, 'diciembre' => 12,
        ];

        if (preg_match('/([A-Za-z]{3,9})\s+(\d{4})/u', $s, $m)) {
            $month = $monthMap[strtolower($m[1])] ?? 1;
            $year  = (int) $m[2];
            return sprintf('%04d-%02d-01', $year, $month);
        }

        if (preg_match('/(\d{1,2})[\/\-\s](\d{4})/', $s, $m)) {
            $month = (int) $m[1];
            $year  = (int) $m[2];
            if ($month > 12) {[$month, $year] = [$year, $month];}
            return sprintf('%04d-%02d-01', $year, $month);
        }

        if (preg_match('/\b(19|20)\d{2}\b/', $s, $m)) {
            $year  = (int) $m[0];
            $month = $isStart ? '01' : '12';
            return sprintf('%04d-%s-01', $year, $month);
        }

        if (preg_match('/\d{2,4}/', $s, $m)) {
            $year = (int) $m[0];
            if ($year < 100) {
                $year += 2000;
            }

            return sprintf('%04d-01-01', $year);
        }

        return "";
    }

    private function normalizeDateRange($fromRaw, $toRaw)
    {
        $from = $this->smartParseDate($fromRaw ?? '', true);
        $to   = $this->smartParseDate($toRaw ?? '', false);
        return ['from' => $from, 'to' => $to];
    }

    // ---------------- Experience parser (preserve logic) ----------------
    private function parseExperience($block)
    {
        $lines   = array_slice(array_map('trim', preg_split('/\r\n|\r|\n/u', (string) $block)), 0, 100);
        $jobs    = [];
        $current = null;

        // patterns (PHP-friendly)
        $datePattern = '(?:(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s+\d{4}|\d{2}\/\d{2,4}|\d{4}|\d{1,2}-\d{4})';
        $sep         = '\s*(?:\||-\s|•\s|,\s)\s*';
        $expLine     = "/^(.*?){$sep}(.*?){$sep}({$datePattern})\s*[-–]\s*({$datePattern}|Present|present)$/iu";

        foreach ($lines as $raw) {
            $line = trim($raw);
            if ($line === '') {
                continue;
            }

            // numbered pattern e.g. "1. Company - Role (Jan 2021 - Present)"
            if (preg_match('/^\s*(\d+\.\s*)(.+?)\s*[-–]\s*(.+?)\s*\(([^)]+?)(?:\s*[-–]\s*Present)?\)/iu', $line, $m)) {
                $rangeStr  = $m[4];
                $dateParts = preg_split('/\s*[-–]\s*/u', $rangeStr);
                $range     = $this->normalizeDateRange($dateParts[0] ?? '', $dateParts[1] ?? 'Present');
                $current   = [
                    'company_name' => trim($m[2]),
                    'designation'  => trim($m[3]),
                    'location'     => '',
                    'job_profile'  => '',
                    'start_date'   => $range['from'],
                    'end_date'     => $range['to'],
                ];
                $jobs[] = $current;
                continue;
            }

            // default regex (EXP_LINE)
            if (preg_match($expLine, $line, $m)) {
                $range   = $this->normalizeDateRange($m[3], $m[4]);
                $current = [
                    'company_name' => trim($m[2]),
                    'designation'  => trim($m[1]),
                    'location'     => '',
                    'job_profile'  => '',
                    'start_date'   => $range['from'],
                    'end_date'     => $range['to'],
                ];
                $jobs[] = $current;
                continue;
            }

            // generic split-based formats
            $parts = array_values(array_filter(array_map('trim', preg_split('/[|•,-]+/u', $line))));
            if (count($parts) >= 3) {
                $last = end($parts);
                if (preg_match("/({$datePattern})\s*[-–]\s*({$datePattern}|Present|present)/iu", $last, $dm)) {
                    $range   = $this->normalizeDateRange($dm[1], $dm[2]);
                    $current = [
                        'company_name' => $parts[1] ?? '',
                        'designation'  => $parts[0] ?? '',
                        'location'     => count($parts) === 4 ? $parts[2] : '',
                        'job_profile'  => '',
                        'start_date'   => $range['from'],
                        'end_date'     => $range['to'],
                    ];
                    $jobs[] = $current;
                    continue;
                }
            }

            // heuristic: Role + Year
            if (preg_match('/(.+?)\s+((?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s+\d{4}|\d{4})/iu', $line, $titleDate) && ! $current) {
                $tokens  = preg_split('/\s+/u', $titleDate[1]);
                $current = [
                    'designation'  => implode(' ', array_slice($tokens, 0, -1)),
                    'company_name' => end($tokens),
                    'location'     => '',
                    'job_profile'  => '',
                    'start_date'   => $this->smartParseDate($titleDate[2]),
                    'end_date'     => '',
                ];
                $jobs[] = $current;
            }

            // bullet attachment -> attach to last current job
            if ($current && preg_match('/^\s*[-•*\x{2022}]?\s*/u', $raw)) {
                if (preg_match('/^\s*[-•*\x{2022}]?\s*(.*)$/u', $raw, $bulletMatch)) {
                    $content = trim($bulletMatch[1] ?? $line);
                    if ($content) {
                        $current['job_profile'] = ($current['job_profile'] ?? '') . ($current['job_profile'] ? "\n" : '') . $content;
                        // Update last pushed job entry in $jobs as well
                        $jobs[count($jobs) - 1] = $current;
                    }
                }
            }
        }

        // Advanced multi-line / alternate patterns scan - keep attempts to capture more formats
        // (We keep it simpler here but retain most patterns from your JS.)
        return array_slice($jobs, 0, 15);
    }

    // ---------------- Education parser ----------------
    private function parseEducation($block)
    {
        $lines   = array_filter(array_map([$this, 'cleanStr'], preg_split('/\r\n|\r|\n/u', (string) $block)));
        $items   = [];
        $current = null;

        $eduDegreeRe = '/\b(b\.?tech|btech|b\.?e\.?|be|bsc|b\.?sc|bcom|b\.?com|ba|b\.?a|bca|b\.?c\.a|bs|m\.?tech|mtech|m\.?e\.?|me|msc|m\.?sc|mcom|mba|mca|pgdm|ph\.?d|diploma|high\s*school|secondary|intermediate|10th|12th|xth|xiith)\b/i';

        $eduInstitutionRe = '/(university|institute|college|school|academy)/i';
        $eduMarksRe       = '/(grade[:\-\s]*([A-Za-z0-9+\.\-\/%]+)|\b(\d{1,3})\s*%)/i';
        $eduDurationRe    = '/\b(\d+\s*(?:years?|yrs?)| \d+\s*(?:months?|mos?))\b/i';
        $yearRe           = '/\b(19|20)\d{2}\b/';

        foreach ($lines as $raw) {
            $line = $raw;
            if ($line === '') {
                continue;
            }

            if ($this->looksLikeWrongSection($line)) {
                continue;
            }

            $years          = $this->getYears($line);
            $hasYear        = count($years) > 0;
            $hasDegree      = preg_match($eduDegreeRe, $line);
            $hasInstitution = preg_match($eduInstitutionRe, $line);

            if ($hasDegree || $hasInstitution) {

                if ($current) {
                    $items[] = $current;
                }

                $parts           = $this->splitParts($line);
                $course_name     = '';
                $school          = '';
                $board           = '';
                $marks           = '';
                $course_duration = '';
                $details         = '';
                $passing_year    = $hasYear ? (string) end($years) : '';

                // marks
                if (preg_match($eduMarksRe, $line, $markM)) {
                    $marks = $markM[2] ?? ($markM[3] ?? $markM[0]);
                }
                // duration
                if (preg_match($eduDurationRe, $line, $durM)) {
                    $course_duration = $durM[0];
                }

                foreach ($parts as $p) {
                    if (! $course_name && preg_match($eduDegreeRe, $p)) {
                        $course_name = $p;
                    }

                    if (! $school && preg_match($eduInstitutionRe, $p)) {
                        $school = $p;
                    }

                    if (! $board && preg_match('/\b(board)\b/i', $p)) {
                        $board = preg_replace('/board[:\s-]*/i', '', $p);
                    }

                }

                if (preg_match('/\bfrom\s+(.+?)(?:\||,|$)/i', $line, $m) && ! $school) {
                    $schoolCand = trim($m[1]);
                    // remove trailing years or grade info
                    $schoolCand = preg_replace('/\b(19|20)\d{2}\b.*$/', '', $schoolCand);
                    $school     = $schoolCand;
                }

                if (preg_match('/from\s+(.+)/i', $line, $m) && ! $school) {
                    $school = trim($m[1]);
                }

                // Some fallbacks similar to your JS
                if (! $course_name && preg_match('/\bin\s+[A-Za-z]+/i', $line)) {
                    if (preg_match('/(B\.?Tech|B\.?Sc|B\.?A|M\.?Sc|M\.?Tech|M\.?A|MBA|PGDM|Diploma|Degree|Certificate)[^,;]*in\s+([^,]+)/i', $line, $m)) {
                        $course_name = $m[1];
                        $details     = $m[2] ?? '';
                    }
                }

                if (! $course_name && preg_match('/\((Computer|Science|Engineering|Commerce|Arts|PCM|IT|CS)\)/i', $line)) {
                    $course_name = trim(explode('(', $line)[0]);
                    if (preg_match('/\(([^)]+)\)/', $line, $pm)) {
                        $details = $pm[1];
                    }

                }

                if (! $course_name && preg_match('/\bDiploma\b/i', $line)) {
                    $course_name = 'Diploma';
                }

                if (! $school && preg_match('/\bat\s+[A-Z][A-Za-z\s]+/', $line, $m)) {
                    $school = trim($m[0]);
                }

                // more fallbacks for common degree names
                if (! $course_name) {
                    if (preg_match('/\bMBA\b/i', $line)) {
                        $course_name = 'MBA';
                    } elseif (preg_match('/\bMCA\b/i', $line)) {
                        $course_name = 'MCA';
                    } elseif (preg_match('/\bBCA\b/i', $line)) {
                        $course_name = 'BCA';
                    } elseif (preg_match('/\bB\.?Tech\b/i', $line)) {
                        $course_name = 'B.Tech';
                    } elseif (preg_match('/\bPh\.?D\b/i', $line)) {
                        $course_name = 'Ph.D';
                    }

                }

                $course_name     = $this->bound($course_name);
                $school          = $this->bound($school);
                $board           = $this->bound($board);
                $marks           = $this->bound($marks, 40);
                $course_duration = $this->bound($course_duration, 40);

                if ($course_name || $school) {
                    $current = [
                        'school'          => $school,
                        'board'           => $board,
                        'passing_year'    => $passing_year,
                        'course_name'     => $course_name,
                        'course_type'     => '',
                        'course_duration' => $course_duration,
                        'marks'           => $marks,
                        'details'         => $details,
                    ];
                } else {
                    $current = null;
                }
                continue;
            }

            // continuation bullets
            if ($current && preg_match('/^[-•*]/u', $raw)) {
                $add = $this->cleanStr(preg_replace('/^[-•*]\s*/u', '', $raw));
                if ($add) {
                    $current['details'] = $this->bound(($current['details'] ?? '') . ' ' . $add, 400);
                }
                continue;
            }

            // year-only lines attach
            if ($current && preg_match('/^\d{4}\s*[-–]\s*\d{4}$/', $line)) {
                $current['course_duration'] = $line;
                $parts                      = preg_split('/[-–]/', $line);
                $current['passing_year']    = trim(end($parts));
                continue;
            }

            if ($current && preg_match('/specialization[:\-]/i', $line)) {
                $current['details'] .= "\n" . $line;
                continue;
            }
        }

        if ($current) {
            $items[] = $current;
        }

        // de-duplicate & sanity checks
        $seenSig = [];
        $cleaned = [];
        foreach ($items as $it) {
            if (empty($it['passing_year']) || ! $this->plausibleYear((int) $it['passing_year'])) {
                continue;
            }

            if (empty($it['course_name']) && empty($it['school'])) {
                continue;
            }

            $sig = strtolower(($it['course_name'] ?? '') . '|' . ($it['school'] ?? '') . '|' . ($it['passing_year'] ?? ''));
            if (! in_array($sig, $seenSig)) {
                $seenSig[] = $sig;
                $cleaned[] = $it;
            }
        }

        return array_slice($cleaned, 0, 8);
    }

    // ---------------- Projects ----------------
    private function parseProjects($block)
    {
        if (! $block) {
            return [];
        }

        $lines    = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/u', (string) $block))));
        $projects = [];
        $current  = null;

        foreach ($lines as $raw) {
            $line = trim($raw);
            if ($line === '') {
                continue;
            }

            // If line clearly looks like a project title + optional URL
            if ((stripos($line, 'project') !== false || preg_match('/https?:\/\//i', $line) || preg_match('/www\./i', $line))
                && preg_match('/^[\s\*\-•]*?(?:project[:\-]?)?\s*(.+?)(?:\s*[-|]\s*(https?:\/\/[^\s]+|www\.[^\s]+))?$/iu', $line, $pm)) {
                if ($current) {
                    $projects[] = $current;
                }

                $title   = preg_replace('/[:\-\•]/u', '', ($pm[1] ?? ''));
                $current = ['project_title' => trim($title), 'client' => '', 'start_date' => '', 'end_date' => '', 'location' => '', 'details' => ''];
                continue;
            }

            // labeled format: Project: Name | Role: Developer
            if (preg_match('/project[:\-]?\s*(.+?)(?:\s*[|,]\s*role[:\-]?\s*(.+))?$/iu', $line, $lm)) {
                if ($current) {
                    $projects[] = $current;
                }

                $current = ['project_title' => trim($lm[1]), 'client' => '', 'start_date' => '', 'end_date' => '', 'location' => '', 'details' => ''];
                if (isset($lm[2])) {
                    $current['details'] .= 'Role: ' . trim($lm[2]);
                }

                continue;
            }

            // Duration inline e.g. "Project (Jan 2020 - May 2021)"
            if (preg_match('/^(.+?)\s*\(.*(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec|\d{4}).*[-–to]+.*\)$/iu', $line, $durationInline)) {
                if ($current) {
                    $projects[] = $current;
                }

                $current = ['project_title' => trim($durationInline[1]), 'client' => '', 'start_date' => '', 'end_date' => '', 'location' => '', 'details' => ''];
                if (preg_match('/(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec|\d{4}).*[-–to]+.*(Present|Current|\d{4})/iu', $line, $range)) {
                    $r                     = $this->normalizeDateRange($range[1], $range[2]);
                    $current['start_date'] = $r['from'];
                    $current['end_date']   = $r['to'];
                }
                continue;
            }

            // tech/tools lines appended
            if (preg_match('/tech(stack)?[:\-]/iu', $line) && $current) {$current['details'] .= "\n" . $line;
                continue;}
            if (preg_match('/(tools used|environment)[:\-]/iu', $line) && $current) {$current['details'] .= "\n" . $line;
                continue;}

            if (preg_match('/\b(client|customer)[:\-]\s*(.+)/iu', $line, $cm) && $current) {$current['client'] = trim($cm[2]);
                continue;}
            if (preg_match('/\b(location|based in|at)[:\-]?\s*(.+)/iu', $line, $lm2) && $current) {$current['location'] = trim($lm2[2]);
                continue;}

            if (preg_match('/((?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s*\d{4}|\d{4})\s*[-–to]+\s*((?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s*\d{4}|Present|Current)/iu', $line, $dr) && $current) {
                $r                     = $this->normalizeDateRange($dr[1], $dr[2]);
                $current['start_date'] = $r['from'];
                $current['end_date']   = $r['to'];
                continue;
            }

            if (preg_match('/role[:\-]/iu', $line) && $current) {$current['details'] .= "\n" . $line;
                continue;}
            if (preg_match('/(description|overview|summary)[:\-]/iu', $line) && $current) {$current['details'] .= "\n" . $line;
                continue;}
            if (preg_match('/achievements?/iu', $line) && $current) {$current['details'] .= "\n" . $line;
                continue;}
            if (preg_match('/responsibilities?/iu', $line) && $current) {$current['details'] .= "\n" . $line;
                continue;}

            if (preg_match('/(personal|academic)\s*project/iu', $line)) {
                if ($current) {
                    $projects[] = $current;
                }

                $title   = preg_replace('/[:\-\•]/u', '', $line);
                $current = ['project_title' => trim($title), 'client' => '', 'start_date' => '', 'end_date' => '', 'location' => '', 'details' => ''];
                continue;
            }

            // Attach as details
            if ($current) {
                $cleanLine = preg_replace('/^[\s\*\-•]+/u', '', $line);
                if ($cleanLine) {
                    $current['details'] .= ($current['details'] ? "\n" : '') . trim($cleanLine);
                }

            }
        }

        if ($current) {
            $projects[] = $current;
        }

        return $projects;
    }

    // ---------------- Skills parser ----------------
    private function parseSkills($block)
    {
        if (! $block || ! is_string($block)) {
            return [];
        }

        $body = preg_replace('/^technical\s+skills.*$/iu', '', $block);
        $body = preg_replace('/^skills.*$/iu', '', $body);
        $body = preg_replace('/[\r\n]+/u', ' ', $body);
        $body = preg_replace('/\s{2,}/u', ' ', $body);
        $body = trim(mb_strtolower($body, 'UTF-8'));

        $candidates = array_filter(array_map('trim', preg_split('/[,;•|\/]+/u', $body)));
        $cleaned    = [];
        $seen       = [];

        $blacklist = [
            'address', 'email', 'linkedin', 'twitter', 'github', 'instagram', 'facebook',
            'notice', 'period', 'salary', 'company', 'location', 'sector', 'year',
            'fluent', 'languages', 'known', 'english', 'hindi', 'name', 'phone', 'mobile',
            'project', 'summary', 'profile', 'objective', 'developer', 'details',
        ];

        $locationWords = [
            'india', 'noida', 'delhi', 'mumbai', 'pune', 'bangalore', 'bengaluru', 'gurgaon', 'gurugram',
            'hyderabad', 'chennai', 'kolkata', 'lucknow', 'ahmedabad', 'uttar', 'pradesh', 'maharashtra',
        ];

        $techIndicators = [
            'js', 'node', 'react', 'vue', 'angular', 'laravel', 'php', 'html', 'css', 'java', 'python',
            'django', 'flask', 'express', 'mysql', 'postgres', 'mongodb', 'docker', 'kubernetes', 'git',
            'aws', 'azure', 'ci', 'cd', 'rest', 'api', 'devops', 'c#', 'c++', '.net', 'typescript', 'tensorflow',
            'pytorch', 'redis', 'flutter', 'kotlin', 'swift', 'jira', 'spring', 'boot',
        ];

        foreach ($candidates as $raw) {
            $skill = trim($raw);
            if ($skill === '' || mb_strlen($skill, 'UTF-8') < 2 || mb_strlen($skill, 'UTF-8') > 40) {
                continue;
            }

            if (count(explode(' ', $skill)) > 3) {
                continue;
            }

            $low  = mb_strtolower($skill, 'UTF-8');
            $skip = false;
            foreach ($blacklist as $b) {
                if (mb_strpos($low, $b) !== false) {$skip = true;
                    break;}
            }

            if ($skip) {
                continue;
            }

            foreach ($locationWords as $l) {
                if (mb_strpos($low, $l) !== false) {$skip = true;
                    break;}
            }

            if ($skip) {
                continue;
            }

            $skill = preg_replace('/[^a-z0-9+.#\-\s]/iu', ' ', $skill);
            $skill = preg_replace('/\s+/u', ' ', $skill);
            $skill = trim($skill);
            if ($skill === '') {
                continue;
            }

            $isLikelyTech = false;
            foreach ($techIndicators as $t) {
                if (mb_strpos(mb_strtolower($skill, 'UTF-8'), $t) !== false) {$isLikelyTech = true;
                    break;}
            }

            if (! preg_match('/[a-z0-9]/i', $skill)) {
                continue;
            }

            if ($isLikelyTech || mb_strlen($skill, 'UTF-8') <= 15) {
                $formatted = ucfirst($skill);
                $lower     = mb_strtolower($formatted, 'UTF-8');
                if (! in_array($lower, $seen)) {
                    $cleaned[] = $formatted;
                    $seen[]    = $lower;
                }
            }
        }

        return $cleaned;
    }

    // ---------------- Hobbies ----------------
    private function parseHobbies($block)
    {
        if (! $block) {
            return [];
        }

        $clean = preg_replace('/^[-•*.\s]+/um', '', $block);
        $clean = preg_replace('/\n{2,}/u', "\n", $clean);
        $clean = str_replace("\r", "\n", $clean);
        $clean = trim($clean);

        $rawHobbies = array_filter(array_map('trim', preg_split('/[,;•*\n]+/u', $clean)));
        $hobbies    = [];
        $seen       = [];

        foreach ($rawHobbies as $h) {
            $h = preg_replace('/^(and|including|like|such as)\s+/iu', '', $h);
            $h = preg_replace('/[^a-zA-Z\s]/u', '', $h);
            $h = preg_replace('/\s+/u', ' ', $h);
            $h = trim($h);
            if ($h === '' || mb_strlen($h, 'UTF-8') < 2) {
                continue;
            }

            $lower = mb_strtolower($h, 'UTF-8');
            if (in_array($lower, $seen)) {
                continue;
            }

            $seen[]    = $lower;
            $hobbies[] = ucfirst($h);
        }

        return $hobbies;
    }

    // ---------------- Introduction ----------------
    private function parseIntroduction($block)
    {
        if (! $block) {
            return '';
        }

        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/u', (string) $block))));
        $intro = implode(' ', array_slice($lines, 0, 5));
        return mb_substr($intro, 0, 600, 'UTF-8');
    }

    // ---------------- Scalars & header extraction ----------------
   private function tryFillScalarsFromText($text)
{
    // --- Normalize base text ---
    $text = str_replace(["\r", "\xA0", "\x{200B}", "\x{FEFF}"], ["\n", " ", "", ""], (string) $text);
    $text = trim($text);

    // --- Build section regex safely (ignore overly-generic keywords) ---
    $allKeywords = [];
    $ignoreKeywords = ['curriculum vitae', 'curriculum', 'cv', 'resume', 'professional summary', 'profile summary'];

    foreach ($this->sectionConfig as $arr) {
        foreach ($arr as $k) {
            $lower = mb_strtolower(trim($k), 'UTF-8');
            if (in_array($lower, $ignoreKeywords)) continue;
            $allKeywords[] = preg_quote($k, '/');
        }
    }

    $allKeys = implode('|', array_unique($allKeywords));
    $sectionRegex = $allKeys ? ("/\\b({$allKeys})\\b/iu") : null;

    // --- Split into lines ---
    $linesAll = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/u', $text))));
    $cutIndex = -1;

    // --- Find first likely section header ---
    if ($sectionRegex) {
        foreach ($linesAll as $i => $line) {
            if (preg_match($sectionRegex, $line)) {
                $cutIndex = $i;
                break;
            }
        }
    }

    // --- Prevent early cutoff when first line is "CURRICULUM VITAE" or similar ---
    if (
        $cutIndex !== -1 &&
        $cutIndex < 2 &&
        isset($linesAll[$cutIndex + 1]) &&
        preg_match('/^[A-Z][A-Z\s]{2,60}$/', $linesAll[$cutIndex + 1])
    ) {
        // Keep next line (usually the name)
        $textForHeader = implode("\n", array_slice($linesAll, 0, $cutIndex + 2));
    } else {
        if ($cutIndex !== -1) {
            $textForHeader = implode("\n", array_slice($linesAll, 0, $cutIndex));
        } else {
            $textForHeader = implode("\n", $linesAll);
        }
    }

    // --- Extract first few lines for name/email/phone ---
    $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/u', $textForHeader))));
    $firstPart = implode(" ", array_slice($lines, 0, 15));

    // --- Extract email ---
    $email = '';
    if (preg_match('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $firstPart, $em)) {
        $email = $em[0];
    }

    // --- Extract phone ---
    $phone = '';
    if (preg_match_all('/(\+?\s*\d[\d\s().\-\+]{6,}\d)/', $firstPart, $pm)) {
        foreach ($pm[1] as $cand) {
            $digits = preg_replace('/[^\d\+]/', '', $cand);
            if (strlen($digits) >= 7 && strlen($digits) <= 15) {
                $phone = $digits;
                break;
            }
        }
    }

    // --- Clean header for name extraction ---
    $cleanHeader = preg_replace('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', '', $firstPart);
    $cleanHeader = preg_replace('/(\+?\s*\d[\d\s().\-\+]{6,}\d)/', '', $cleanHeader);
    $cleanHeader = preg_replace('/https?:\/\/[^\s]+/iu', '', $cleanHeader);
    $cleanHeader = preg_replace('/\b(linkedin|github|twitter|instagram|facebook)\.com\/[^\s]+/iu', '', $cleanHeader);
    $cleanHeader = preg_replace('/\b(address|location|profile|summary|resume|cv|technologies)\b.*$/iu', '', $cleanHeader);
    $cleanHeader = preg_replace('/[|•,:;\/\-]+/', ' ', $cleanHeader);
    $cleanHeader = preg_replace('/\s{2,}/u', ' ', $cleanHeader);
    $cleanHeader = trim($cleanHeader);

    // --- Tokenize possible name words ---
    $parts = array_values(array_filter(preg_split('/\s+/', $cleanHeader), function ($w) {
        return preg_match('/^[A-Za-z.\'\-]+$/u', $w);
    }));

    $nonNameTokens = array_map('strtolower', [
        'india', 'usa', 'canada', 'uk', 'united', 'states', 'england', 'delhi', 'noida', 'gurgaon',
        'mumbai', 'pune', 'bangalore', 'hyderabad', 'chennai', 'kolkata', 'ncr', 'new', 'york',
        'resume', 'cv', 'profile', 'developer', 'engineer', 'technologies',
    ]);

    $nameTokens = array_values(array_filter($parts, function ($w) use ($nonNameTokens) {
        return !in_array(mb_strtolower($w, 'UTF-8'), $nonNameTokens);
    }));

    // --- Derive first and last names ---
    $candidate = array_slice($nameTokens, 0, 4);
    $first_name = $last_name = '';

    if (count($candidate) === 1) {
        $first_name = $this->titleCase($candidate[0]);
    } elseif (count($candidate) === 2) {
        $first_name = $this->titleCase($candidate[0]);
        $last_name = $this->titleCase($candidate[1]);
    } elseif (count($candidate) > 2) {
        $first_name = $this->titleCase($candidate[0]);
        $last_name = $this->titleCase(implode(' ', array_slice($candidate, 1)));
    }

    // --- Address extraction ---
    $address = $address2 = '';
    $addressLine = null;
    foreach ($linesAll as $line) {
        $lower = strtolower($line);
        // skip name-like lines
        if (preg_match('/^[A-Z][a-z]+\s+[A-Z][a-z]+$/u', trim($line))) continue;

        if (
            preg_match('/\b(address|add:|location|sector|road|street|noida|delhi|india|city|block|pin|zip)\b/iu', $lower)
            && !preg_match('/@|mail|email|phone|\+?\d{6,}/', $line)
        ) {
            $addressLine = $line;
            break;
        }
    }

    if ($addressLine) {
        $rawAddress = preg_replace('/^(address|location)[:\-]?\s*/iu', '', $addressLine);
        $rawAddress = str_replace(['|', '•', ';'], ',', $rawAddress);
        $rawAddress = preg_replace('/\s+/u', ' ', $rawAddress);
        $rawAddress = trim($rawAddress);
        $rawAddress = preg_replace('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/iu', '', $rawAddress);
        $rawAddress = preg_replace('/(\+?\s*\d[\d\s().\-\+]{6,}\d)/', '', $rawAddress);

        $partsAddress = array_values(array_filter(array_map('trim', preg_split('/,|\s-\s/u', $rawAddress))));
        if (count($partsAddress) === 1) {
            $address = $partsAddress[0];
        } elseif (count($partsAddress) >= 2) {
            $address = implode(', ', array_slice($partsAddress, 0, ceil(count($partsAddress) / 2)));
            $address2 = implode(', ', array_slice($partsAddress, ceil(count($partsAddress) / 2)));
        }

        if (preg_match('/\b\d{5,6}\b/', $rawAddress, $zipMatch) && strpos($address2, $zipMatch[0]) === false) {
            $address2 = $address2 ? ($address2 . ', ' . $zipMatch[0]) : $zipMatch[0];
        }
    }

    // --- Fallback if address not found ---
    if (!$address && !$address2) {
        $possible = array_values(array_filter($linesAll, function ($l) {
            return preg_match('/(india|usa|canada|delhi|noida|street|sector|road|avenue|pincode)/iu', $l);
        }));
        if (count($possible)) {
            $rawAddress = implode(', ', array_slice($possible, -2));
            $parts2 = array_values(array_filter(array_map('trim', preg_split('/,|\s-\s/u', $rawAddress))));
            $address = $parts2[0] ?? '';
            $address2 = implode(', ', array_slice($parts2, 1));
        }
    }

    // --- Return scalars ---
    return [
        'first_name' => $first_name,
        'last_name'  => $last_name,
        'email'      => $email,
        'phone'      => $phone,
        'address'    => $address,
        'address2'   => $address2,
    ];
}


    private function cleanTextAfterHeaderExtraction($text, $scalars)
    {
        $lines          = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/u', (string) $text))));
        $headerEndIndex = 15;
        for ($i = 0; $i < count($lines); $i++) {
            if ($i >= 15) {
                break;
            }

            $line = $lines[$i];
            if ($this->detectHeader($line, $i, count($lines))) {$headerEndIndex = $i;
                break;}
            if (preg_match('/(\b(19|20)\d{2}\b|\b(B\.?Tech|M\.?Tech|MBA|MCA|BCA|B\.?E\.?|M\.?E\.?|BSc|MSc|B\.?Com|M\.?Com|BBA|BA|MA|Ph\.?D|Diploma|High School|Intermediate|BS|MS|BA|B\.?Sc|M\.?Sc|B\.?A\.?|M\.?A\.?|Associate|Bachelor|Master|Doctorate)\b)/iu', $line)) {
                $headerEndIndex = $i;
                break;
            }
        }

        $cleanedLines = [];
        foreach ($lines as $index => $line) {
            if ($index < $headerEndIndex) {
                continue;
            }

            if (! empty($scalars['email']) && strpos($line, $scalars['email']) !== false) {
                continue;
            }

            if (! empty($scalars['phone']) && strpos($line, preg_replace('/[^\d+]/', '', $scalars['phone'])) !== false) {
                continue;
            }

            if ((! empty($scalars['first_name']) && strpos($line, $scalars['first_name']) !== false) || (! empty($scalars['last_name']) && strpos($line, $scalars['last_name']) !== false)) {
                continue;
            }

            if ((! empty($scalars['address']) && strpos($line, $scalars['address']) !== false) || (! empty($scalars['address2']) && strpos($line, $scalars['address2']) !== false)) {
                continue;
            }

            $cleanedLines[] = $line;
        }

        $cleanedText = implode("\n", $cleanedLines);
        // Insert a couple of line breaks before big section headers if they exist
        $cleanedText = preg_replace('/(CURRICULUM VITAE|CARRIER OBJECTIVE|WORK EXPERIENCE|Educational Qualification|Computer Skills)/iu', "\n\n$1\n\n", $cleanedText);

        return trim($cleanedText);
    }

    // ---------------- Professional details extraction ----------------
    private function extractProfessionalDetails($text, $experienceArray = [], $educationArray = [])
    {
        $text                  = trim(preg_replace('/\s+/u', ' ', (string) $text));
        $degreeRegex           = '/\b(B\.?Tech|M\.?Tech|MBA|MCA|BCA|B\.?E\.?|M\.?E\.?|BSc|MSc|B\.?Com|M\.?Com|BBA|BA|MA|Ph\.?D|Diploma|High School|Intermediate|BS|MS|B\.?Sc|M\.?Sc|B\.?A\.?|M\.?A\.?|Associate|Bachelor|Master|Doctorate)\b/i';
        $yearRegex             = '/\b(19|20)\d{2}\b/';
        $experienceRegex       = '/\b(\d{1,2}\+?\s*(years?|yrs?|annos?)|fresher|0-1\s*year)\b/i';
        $noticeRegex           = '/\b(immediate|15\s*days?|30\s*days?|60\s*days?|1-2\s*months?|negotiable|ntc)\b/i';
        $employmentStatusRegex = '/\b(employed|unemployed|fresher|available|open\s*to\s*work)\b/i';
        $salaryRegex           = '/(?:₹|Rs\.?|INR|\$|€|£)\s?([\d,\.]+(?:\s*(?:LPA|k|thousand|lakhs?))?)/iu';
        $roleHints             = '/\b(developer|designer|analyst|manager|engineer|consultant|sales|executive|marketer|tester|trainer|architect|qa|devops|data\s*sci|product|hr|finance)\b/i';

        preg_match($degreeRegex, $text, $degreeMatch);
        preg_match($yearRegex, $text, $yearMatch);
        preg_match($experienceRegex, $text, $expMatch);
        preg_match($noticeRegex, $text, $noticeMatch);
        preg_match($employmentStatusRegex, $text, $empStatusMatch);
        preg_match($salaryRegex, $text, $salaryMatch);
        preg_match($roleHints, $text, $roleMatch);
        preg_match('/(?:University|Institute|College|School|Academy)\s+([A-Za-z0-9&\-\s]+)/i', $text, $uniMatch);
        preg_match('/(?:Specialization|Stream|Major|in|Field\s*of)\s+([A-Za-z\s]+)/i', $text, $specializationMatch);

        $currentCompany  = $experienceArray[0]['company_name'] ?? '';
        $currentJobTitle = $experienceArray[0]['designation'] ?? '';
        $schoolName      = $educationArray[0]['school'] ?? '';
        $courseName      = $educationArray[0]['course_name'] ?? '';
        $stream          = $educationArray[0]['details'] ?? '';
        $passingYear     = $educationArray[0]['passing_year'] ?? '';

        $inferredSalary = $salaryMatch[1] ?? '';
        $inferredNotice = $noticeMatch[0] ?? '';
        $inferredNotice = $inferredNotice ? strtolower(preg_replace('/\s+/', '_', $inferredNotice)) : '';

        $currentCity = '';
        if (preg_match('/(?:City|Location|Current City):\s*([A-Za-z\s]+)/i', $text, $cityMatch)) {
            $currentCity = trim($cityMatch[1]);
        } elseif (preg_match('/,\s*([A-Za-z\s]+),\s*India/i', $text, $cityMatch2)) {
            $currentCity = trim($cityMatch2[1]);
        }

        return [
            'highest_qualification' => $courseName ?: ($degreeMatch[0] ?? ''),
            'graduation_year'       => $passingYear ?: ($yearMatch[0] ?? ''),
            'university'            => $schoolName ?: (isset($uniMatch[1]) ? trim($uniMatch[1]) : ''),
            'specialization'        => $stream ?: (isset($specializationMatch[1]) ? trim($specializationMatch[1]) : ''),
            'work_experience'       => $expMatch[0] ?? '',
            'current_job_title'     => $currentJobTitle ?: ($roleMatch[0] ?? ''),
            'current_company'       => $currentCompany,
            'preferred_job_roles'   => $roleMatch[0] ?? '',
            'preferred_industry'    => '',
            'preferred_locations'   => '',
            'employment_status'     => isset($empStatusMatch[0]) ? strtolower($empStatusMatch[0]) : 'fresher',
            'notice_period'         => $inferredNotice,
            'current_salary'        => $inferredSalary,
            'current_city'          => $currentCity,
        ];
    }

    // ---------------- Social links ----------------
    private function parseSocialLinks($text)
    {
        $links = [
            'facebook'    => '',
            'twitter'     => '',
            'instagram'   => '',
            'pinterest'   => '',
            'skype'       => '',
            'linkedin'    => '',
            'websitelink' => '',
        ];

        // Match all URLs
        preg_match_all('/https?:\/\/[^\s)]+/i', $text, $matches);
        $urls = $matches[0] ?? [];

        foreach ($urls as $url) {
            $lower = strtolower($url);

            if (str_contains($lower, 'linkedin.com')) {
                $links['linkedin'] = $url;
            } elseif (str_contains($lower, 'facebook.com')) {
                $links['facebook'] = $url;
            } elseif (str_contains($lower, 'twitter.com') || str_contains($lower, 'x.com')) {
                $links['twitter'] = $url;
            } elseif (str_contains($lower, 'instagram.com')) {
                $links['instagram'] = $url;
            } elseif (str_contains($lower, 'pinterest.com')) {
                $links['pinterest'] = $url;
            } elseif (str_contains($lower, 'skype:') || str_contains($lower, 'skype.com')) {
                $links['skype'] = $url;
            } elseif (
                str_contains($lower, 'github.com') ||
                str_contains($lower, 'portfolio') ||
                str_contains($lower, 'website') ||
                str_contains($lower, 'http')
            ) {
                if (empty($links['websitelink'])) {
                    $links['websitelink'] = $url;
                }
            }
        }

        return $links;
    }

    // ---------------- Languages ----------------
    private function loadLanguageList()
    {
        if (! empty($this->validLanguages)) {
            return $this->validLanguages;
        }

        try {
            $client    = new GuzzleClient(['timeout' => 5]);
            $response  = $client->get('https://restcountries.com/v3.1/all?fields=languages');
            $countries = json_decode((string) $response->getBody(), true);
            $set       = [];
            foreach ($countries as $c) {
                if (isset($c['languages']) && is_array($c['languages'])) {
                    foreach ($c['languages'] as $l) {
                        if (is_string($l) && mb_strlen($l, 'UTF-8') > 1) {
                            $set[mb_strtolower(trim($l), 'UTF-8')] = true;
                        }

                    }
                }
            }
            $this->validLanguages = array_keys($set);
        } catch (Exception $e) {
            // fallback common list
            $this->validLanguages = ['english', 'hindi', 'french', 'german', 'spanish', 'italian', 'bengali', 'marathi', 'tamil', 'telugu', 'kannada', 'gujarati', 'punjabi', 'urdu', 'malayalam', 'oriya', 'russian', 'chinese', 'japanese', 'arabic', 'portuguese', 'nepali', 'sanskrit', 'thai', 'korean'];
        }
        return $this->validLanguages;
    }

    private function parseLanguages($text)
    {
        $this->loadLanguageList();
        if (! $text || ! is_string($text)) {
            return [];
        }

        $langs         = [];
        $seen          = [];
        $languageNames = $this->validLanguages;
        // fallback small set if empty
        if (empty($languageNames)) {
            $languageNames = ['english', 'hindi', 'french', 'german', 'spanish', 'italian', 'bengali', 'marathi', 'tamil', 'telugu'];
        }

        $guessProficiency = function ($str) {
            if (preg_match('/fluent|native|excellent|proficient/i', $str)) {
                return 'Fluent';
            }

            if (preg_match('/intermediate|good|moderate/i', $str)) {
                return 'Intermediate';
            }

            if (preg_match('/basic|beginner|elementary/i', $str)) {
                return 'Beginner';
            }

            return '';
        };

        $cleanText = preg_replace('/[-•–—*]+/u', '-', str_replace("\r", "\n", $text));
        $cleanText = preg_replace('/\n{2,}/u', "\n", $cleanText);
        $cleanText = trim($cleanText);

        $pattern = '/' . implode('|', array_map(function ($l) {return preg_quote($l, '/');}, $languageNames)) . '/iu';
        $lines = array_values(array_filter(array_map('trim', preg_split('/\n|;/u', $cleanText))));

        foreach ($lines as $line) {
            if (preg_match_all($pattern, $line, $matches)) {
                foreach ($matches[0] as $match) {
                    $lang = trim($match);
                    if (! $lang) {
                        continue;
                    }

                    $proficiency = $guessProficiency($line);
                    $scale       = '';
                    if (preg_match('/\b([1-9]|10)\s*\/\s*10\b/', $line, $sm)) {
                        $scale = $sm[1];
                    }

                    $formatted = ucfirst(mb_strtolower($lang, 'UTF-8'));
                    $lower     = mb_strtolower($formatted, 'UTF-8');
                    if (! in_array($lower, $seen)) {
                        $langs[] = ['language' => $formatted, 'proficiency' => $proficiency, 'scale' => $scale];
                        $seen[]  = $lower;
                    }
                }
            }
        }

        return $langs;
    }

    // ---------------- Small helpers ----------------
    private function getYears($line)
    {
        preg_match_all('/\b(19|20)\d{2}\b/u', $line, $m);
        return array_map('intval', $m[0] ?? []);
    }

    private function plausibleYear($y)
    {
        $now = (int) date('Y');
        return $y >= 1970 && $y <= $now + 6;
    }

    private function splitParts($line)
    {
        $byPipe = array_values(array_filter(array_map([$this, 'cleanStr'], explode('|', $line))));
        if (count($byPipe) > 1) {
            return $byPipe;
        }

        $byBullet = array_values(array_filter(array_map([$this, 'cleanStr'], explode('•', $line))));
        if (count($byBullet) > 1) {
            return $byBullet;
        }

        $byDash = array_values(array_filter(array_map([$this, 'cleanStr'], explode(' - ', $line))));
        if (count($byDash) > 1) {
            return $byDash;
        }

        return array_values(array_filter(array_map([$this, 'cleanStr'], explode(',', $line))));
    }

    private function looksLikeWrongSection($line)
    {
        $s = mb_strtolower($line, 'UTF-8');
        return preg_match('/\b(projects?|experience|work\s+history|employment|skills?|summary|objective|certifications?)\b/u', $s);
    }

    private function bound($s, $max = 160)
    {
        $s = $this->cleanStr($s);
        return mb_strlen($s, 'UTF-8') > $max ? mb_substr($s, 0, $max, 'UTF-8') : $s;
    }

    private function cleanStr($s)
    {
        if ($s === null) {
            return '';
        }

        $s = (string) $s;
        $s = str_replace(["\xA0", "\x{200B}", "\x{FEFF}"], [' ', '', ''], $s);
        $s = preg_replace('/\s+/u', ' ', $s);
        return trim($s);
    }

    private function titleCase($s)
    {
        $parts = preg_split('/\s+/u', trim($s));
        $out   = array_map(function ($w) {
            if (mb_strlen($w, 'UTF-8') === 1) {
                return mb_strtoupper($w, 'UTF-8');
            }

            return mb_strtoupper(mb_substr($w, 0, 1, 'UTF-8'), 'UTF-8') . mb_strtolower(mb_substr($w, 1, null, 'UTF-8'), 'UTF-8');
        }, $parts);
        return implode(' ', $out);
    }

    /**
     * Recursively extract text from PhpWord element objects
     */
    private function extractTextFromElement($element)
    {
        $output = '';

        // Text element
        if ($element instanceof \PhpOffice\PhpWord\Element\Text) {
            $output .= $element->getText() . "\n";
        }

        // Title
        elseif ($element instanceof \PhpOffice\PhpWord\Element\Title) {
            $output .= $element->getText() . "\n";
        }

        // TextRun (contains multiple text parts)
        elseif ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
            foreach ($element->getElements() as $child) {
                $output .= $this->extractTextFromElement($child);
            }
            $output .= "\n";
        }

        // Table (recursive)
        elseif ($element instanceof \PhpOffice\PhpWord\Element\Table) {
            foreach ($element->getRows() as $row) {
                foreach ($row->getCells() as $cell) {
                    foreach ($cell->getElements() as $cellElement) {
                        $output .= $this->extractTextFromElement($cellElement);
                    }
                    $output .= " | "; // separate columns
                }
                $output .= "\n";
            }
        }

        // ListItem (bullet points)
        elseif ($element instanceof \PhpOffice\PhpWord\Element\ListItem) {
            $output .= '- ' . $element->getText() . "\n";
        }

        // TextBreak (newline)
        elseif ($element instanceof \PhpOffice\PhpWord\Element\TextBreak) {
            $output .= "\n";
        }

        // Generic fallback: has getElements()
        elseif (method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $child) {
                $output .= $this->extractTextFromElement($child);
            }
        }

        return $output;
    }


public function resumeparseupload(Request $request)
    {
        // 🧾 Validate basic upload (no redirect)
        if (!$request->hasFile('resume')) {
            return response()->json(['success' => false, 'message' => 'No file uploaded.'], 400);
        }

        $file = $request->file('resume');
        $ext = strtolower($file->getClientOriginalExtension());

        if (!in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt'])) {
            return response()->json(['success' => false, 'message' => 'Invalid file format.'], 422);
        }

        // 🔹 Extract text
        $text = $this->extractTextFromFilegimni($file, $ext);
        if (!$text || trim($text) === '') {
            return response()->json(['success' => false, 'message' => 'No readable text found in file.'], 400);
        }

        try {
            // 🔹 Build clean resume text prompt
            $cleanText = $this->cleanForPrompt($text);
            $prompt = <<<PROMPT
You are a professional resume parsing engine.

Your ONLY task is to convert the given resume text into JSON that matches this structure:
{
  "name": { "first": "", "last": "" },
  "emails": [],
  "phoneNumbers": [],
  "location": { "city": "", "address": "" },
  "summary": "",
  "education": [
    {
      "school": "", "board": "", "passing_year": "",
      "course_name": "", "course_type": "", "course_duration": "",
      "marks": "", "details": ""
    }
  ],
  "workExperience": [
    {
      "company_name": "", "designation": "", "location": "",
      "job_profile": "", "start_date": "", "end_date": ""
    }
  ],
  "projects": [
    {
      "project_title": "", "client": "", "start_date": "",
      "end_date": "", "location": "", "details": ""
    }
  ],
  "skills": [],
  "hobbies": [],
  "languages": [],
  "social_links": {
    "facebook": "", "twitter": "", "instagram": "",
    "pinterest": "", "skype": "", "linkedin": "", "websitelink": ""
  }
}

Rules:
1. Output ONLY valid JSON — no markdown, code fences, or explanations.
2. Always produce syntactically correct, UTF-8 JSON.
3. Use empty strings or arrays for missing fields.
4. Do not include comments, prefixes, or extra text.

Resume text:
{$cleanText}
PROMPT;

            // 🔹 OpenAI API call
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o-mini', // or 'gpt-3.5-turbo'
                'temperature' => 0.0,
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a strict JSON resume parser. Output only valid JSON.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

            // 🔹 Extract response
            $rawJson = $response->choices[0]->message->content ?? '';

            // --- Extract JSON only ---
            if (preg_match('/\{(?:[^{}]|(?R))*\}/s', $rawJson, $m)) {
                $rawJson = $m[0];
            }

            // --- Clean invalid characters ---
            $rawJson = mb_convert_encoding($rawJson, 'UTF-8', 'UTF-8');
            $rawJson = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $rawJson);
            $rawJson = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{2028}\x{2029}\x{00A0}]/u', ' ', $rawJson);
            $rawJson = trim($rawJson);

            // --- Decode JSON ---
            $parsed = json_decode($rawJson, true, 512, JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Failed to parse JSON: ' . json_last_error_msg());
            }

            if (!is_array($parsed)) {
                throw new Exception('Parsed response is not valid JSON object.');
            }

            // 🔹 Fill defaults
            $parsed['hobbies'] = $parsed['hobbies'] ?? [];
            $parsed['languages'] = $parsed['languages'] ?? [];
            $parsed['social_links'] = $parsed['social_links'] ?? [
                'facebook' => '', 'twitter' => '', 'instagram' => '',
                'pinterest' => '', 'skype' => '', 'linkedin' => '', 'websitelink' => ''
            ];

            return response()->json([
                'success' => true,
                'message' => 'Resume parsed successfully (OpenAI).',
                'parsed' => $parsed,
            ]);
        } catch (Exception $e) {
            \Log::error('Resume parsing failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Parsing failed: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Extract text from file robustly
     */
    private function extractTextFromFilegimni($file, $extension)
    {
        $path = $file->getRealPath();

        try {
            switch ($extension) {
                case 'pdf':
                    $parser = new Parser();
                    $pdf = $parser->parseFile($path);
                    return $this->cleanForPrompt((string) $pdf->getText());

                case 'docx':
                    $zip = new ZipArchive();
                    if ($zip->open($path) === true) {
                        $content = $zip->getFromName('word/document.xml');
                        $zip->close();
                        $content = str_replace(['</w:p>', '</w:tr>'], "\n", $content);
                        $plainText = strip_tags($content);
                        return $this->cleanForPrompt($plainText);
                    }
                    throw new Exception('Cannot open DOCX file.');

                case 'xlsx':
                case 'xls':
                    $spreadsheet = SpreadsheetFactory::load($path);
                    $text = '';
                    foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
                        $text .= $worksheet->getTitle() . "\n";
                        foreach ($worksheet->toArray() as $row) {
                            $row = array_filter($row, fn($c) => trim((string)$c) !== '');
                            if (!empty($row)) {
                                $text .= implode(' | ', $row) . "\n";
                            }
                        }
                    }
                    return $this->cleanForPrompt($text);

                case 'txt':
                    return $this->cleanForPrompt(file_get_contents($path));

                default:
                    throw new Exception('Unsupported file format.');
            }
        } catch (Exception $e) {
            \Log::error('Text extraction failed: ' . $e->getMessage());
            throw new Exception('Text extraction failed: ' . $e->getMessage());
        }
    }

    /**
     * Clean text for safe prompt
     */
    private function cleanForPrompt($text)
    {
        if (empty($text)) return '';
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        $text = preg_replace('/[\x00-\x1F\x7F]/', ' ', $text);
        $text = preg_replace('/\s+/', ' ', $text);
        return trim($text);
    }
}