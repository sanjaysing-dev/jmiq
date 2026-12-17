<?php
namespace App\Repositories;
use App\Models\User;
use App\Models\Resume;
use Illuminate\Support\Facades\Auth;
class ResumeRepository
{



    public function showPreview($type){

         $resume_template_detail = Resume::where(['type' => $type])->first();
          $section_types = $resume_template_detail->section_types ?? '[]';
         $experienceListArr = [
            (object)[
                'company_name'=>'RGA',
                'designation' =>'Software Engineer',
                'start_date' => '01-01-2025',
                'end_date'   => '01-01-2026',
                'job_profile' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed diam nonummy nibh euismod tincidunt.'
            ]
        ]; 
        
        //Static data 

            $schoolListArr = [
                (object)[
                    'school'          => 'Delhi Public School',
                    'board'           => 'CBSE',
                    'passing_year'    => '2015',
                    'course_name'     => 'High School',
                    'course_type'     => 'Full Time',
                    'course_duration' => '2 Years',
                    'marks'           => '85%'
                ],
                (object)[
                    'school'          => 'St. Xavier\'s College',
                    'board'           => 'Mumbai University',
                    'passing_year'    => '2018',
                    'course_name'     => 'B.Sc Computer Science',
                    'course_type'     => 'Full Time',
                    'course_duration' => '3 Years',
                    'marks'           => '78%'
                ],
                (object)[
                    'school'          => 'IIT Delhi',
                    'board'           => 'IIT',
                    'passing_year'    => '2022',
                    'course_name'     => 'M.Tech Software Engineering',
                    'course_type'     => 'Full Time',
                    'course_duration' => '2 Years',
                    'marks'           => '8.5 CGPA'
                ]
            ];


    // Static project list 

        $projectListArr = [
            (object)[
                'project_title' => 'E-Commerce Website',
                'client'        => 'ABC Retail Pvt. Ltd.',
                'start_date'    => '2023-01-15',
                'end_date'      => '2023-06-30',
                'details'       => 'Developed a scalable e-commerce platform with integrated payment gateway and inventory management system.'
            ],
            (object)[
                'project_title' => 'Hospital Management System',
                'client'        => 'City Hospital',
                'start_date'    => '2022-05-01',
                'end_date'      => '2022-12-15',
                'details'       => 'Built a complete hospital management system including patient records, billing, and appointment scheduling.'
            ],
            (object)[
                'project_title' => 'Mobile Banking App',
                'client'        => 'XYZ Bank',
                'start_date'    => '2021-03-10',
                'end_date'      => '2021-11-20',
                'details'       => 'Developed a secure mobile banking application with real-time transaction alerts and fund transfer features.'
            ]
        ];

    // Language List 

        $languageListArr = [
        (object)[
            'language'    => 'English',
            'proficiency' => 'Fluent',
            'scale'       => 9
        ],
        (object)[
            'language'    => 'Hindi',
            'proficiency' => 'Native',
            'scale'       => 10
        ],
        (object)[
            'language'    => 'Spanish',
            'proficiency' => 'Intermediate',
            'scale'       => 6
        ]
    ];


    $skill_with_rating = '[{"skill":"CSS","rating":"9"},{"skill":"HTML","rating":"8"},{"skill":"JavaScript","rating":"7"},{"skill":"PHP","rating":"8"}]' ;
    
    $soft_skills = '[{"soft_skills":[{"skill":"Leadership","rating":"5"},{"skill":"Menu Development","rating":"4"},{"skill":"Management","rating":"4"}]}]' ;
    
    $achievements = '[{"achievements":[{"year":"2015","medal":"gold","competition":"Salon Culinaire","location":"Bali"},{"year":"2016","medal":"silver","competition":"Salon Culinaire","location":"Dubai"},{"year":"2017","medal":"silver-gold","competition":"Salon Culinaire","location":"Jakarta"},{"year":"2017","medal":"bronze","competition":"Salon Culinaire","location":"Jakarta"}]}]' ;

    $allHobbies = ['Learning', 'Traveling', 'Music', 'Photography', 'Bicycling', 'Game', 'Cricket', 'Dance', 'Cooking', 'Painting', 'writing'];
    
    $activities = '[{"organization":"Wonderland Culture Association","role":"Active Member","location":"Champaign, IL"},{"organization":"XYZ Volunteer Group","role":"Volunteer","location":"New York, NY"},{"organization":"ABC Sky Group","role":"Organizer","location":"Losangils, LA"}]';

    $currentExperience = [
    "company_name" => "test",
    "designation"  => "php developer",
    "joining_date" => "2025-08-29",
    "job_profile"  => "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed diam nonummy nibh euismod tincidunt."
];


    
    $socialLinksnew = json_encode([
    "facebook"  => "fb,com",
    "twitter"   => "twitter.com",
    "instagram" => "insta.com"
]);

$portfoliodata = [
    ["portfolio" => "http://test.com"],
    ["portfolio" => "http://test2.com"],
];

$refdata = '[{"name":"Paula Skotiokon - CEO at Pexel Perfection","phone":"+1 234 567 890","email":"paula@domain.com"}]';

// Decode JSON into PHP array
$array = json_decode($refdata, true);

// Get the first element's name safely
$refname = $array[0]['name'] ?? null;
$refphone = $array[0]['phone'] ?? null;
$refemail = $array[0]['email'] ?? null;


        $data = [
            '_first_name' => 'John',
            '_last_name' => 'Smith',
            '_job_type' => 'Full Time',
            '_nature_of_job' => 'Contract',
            '_preferred_shift' => 'Day Shift',
            '_current_city' => 'Florida',
            '_current_experience' => '10 Years',
            '_previous_experience' => ($experienceListArr) 
                ? $this->renderExperienceHtml($experienceListArr) 
                : '',
           '_previous_experiencenew' => $this->renderExperienceHtmlnew(
    $experienceListArr,
    isset($section_types['work_experience']) 
        ? $section_types['work_experience'] 
        : 'Resume'
),
   '_education_detaildesign' => $this->renderEducationHtmldesign(
    $schoolListArr,
    isset($section_types['education']) 
        ? $section_types['education'] 
        : 'Resume'
),
'_portfolionew' => $this->renderPortfolioHtmlnew(
    $portfoliodata,
    isset($section_types['portfolio']) 
        ? $section_types['portfolio'] 
        : 'inline'
),

'_current_experiencenew' => $this->renderCurrentExperienceHtmlNew(
    $currentExperience,
    isset($section_types['current_work_experience']) 
        ? $section_types['current_work_experience'] 
        : 'Resume'
),

            '_education_detail_psd' => ($schoolListArr) 
                ? $this->renderEducationPSD($schoolListArr) 
                : '',
            '_project' => ($projectListArr) 
                ? $this->renderProjectsHtml($projectListArr) 
                : '',
            '_portfolio' => $this->renderPortfolioHtml(
            $portfoliodata,'modern' 
        ),
            '_disability_status' => 'None',
            '_career_break' => 'None',
            '_joining_date' => '01-01-2025',
            '_profile_summary'              => 'Results-driven software engineer with 5+ years of experience in developing scalable web applications and leading cross-functional teams.',
            '_resume_introduction'          => 'I am passionate about building user-friendly and efficient applications that solve real-world problems.',
            '_profile_projects'             => json_encode([
            (object)[
            'project_title' => 'Online Learning Platform',
            'client'        => 'EduTech Pvt. Ltd.',
            'start_date'    => '2022-01-10',
            'end_date'      => '2022-09-30',
            'details'       => 'Developed an online learning platform with live classes, exams, and progress tracking.'
            ]
            ]),
            '_profile_links'                => 'facebook.com, linkedin.com',
            '_jobseeker_certification'      => 'AWS Certified Solutions Architect, Google Cloud Associate',
            '_current_job_title'            => 'Senior Software Engineer',
            '_current_salary'               => '12 LPA',
            '_current_city'                 => 'Bangalore',
            '_current_industry'             => 'Information Technology',
            '_current_department'           => 'Software Development',
            '_email'                        => 'johndoe@example.com',
            '_phone_code'                   => '+91',
            '_phone'                        => '9876543210',
            '_address'                      => '123 MG Road, Bangalore, India',
            '_fulladdress'                  => '44 Kensington Ave, 12B Jakarta Selatan, 12970 Indonesia',
            '_social_links_facebook'       => 'facebook/chrisphilips',
            '_social_links_twitter'       => 'twitter/chrisphilips',
            '_social_links_instagram'       => 'instagram/chrisphilips',
            '_work_experience'              => '6 Years',
            '_jobseeker_willing_to_relocate'=> 'Yes',
            '_jobseeker_preferred_industry' => 'Fintech, E-Commerce',
            '_notice_period'                => '2 Months',
            '_expected_salary'              => '18 LPA',
            '_language' => ($languageListArr) 
                ? $this->renderLanguageHtml($languageListArr) 
                : '',
            '_languagePSD' => ($languageListArr) 
                ? $this->renderLanguageHtml($languageListArr) 
                : '',
        '_skill'       => 'PHP, Laravel, MySQL, JavaScript, React, REST APIs',
        '_hobbies' => $this->renderHobbiessHtml($allHobbies, $type), 
        '_activities' => $this->renderActivitiessHtml($activities), 
        '_skills_with_rating' => $this->renderSkillsHtml($skill_with_rating), 
        '_skills_with_rating_new' => $this->renderSkillsHtmlnew($skill_with_rating,'dots'), 
          '_skills_with_rating_new' => $this->renderSkillsHtmlnew(
    $skill_with_rating,
    isset($section_types['skills']) 
        ? $section_types['skills'] 
        : 'dots'
),
        '_skillPSD' => $this->renderSkillsPSD($skill_with_rating), 
        '_collage'     => 'Indian Institute of Technology, Delhi',
        '_strem'       => 'B.Tech in Computer Science',
        '_gyear'       => '2020',
        '_currentcom'  => 'TechNova Solutions Pvt. Ltd.',
        '_job_title'   => 'Full Stack Developer',
        '_image'       => 'https://dev.justmyiq.com/public/images/20250822110027_original__media_275.png',
        'created_at'   => '2025-01-15 10:30:00',
        
        '_social_links_facebook_icon'  => $this->renderSocialLinkswithicon($socialLinksnew, 'facebook'),
'_social_links_twitter_icon'   => $this->renderSocialLinkswithicon($socialLinksnew, 'twitter'),
'_social_links_instagram_icon' => $this->renderSocialLinkswithicon($socialLinksnew, 'instagram'),
   '_refname'    =>  $refname,
   '_refemail'   =>  $refemail,
    '_refphone'   =>  $refphone,
     '_profile_image' => asset('public/images/default/user.jpg'),
        ];
       
        $res = array(
            'data' => $data,
            'resume_template_detail' => $resume_template_detail
        );

        //echo "<pre>"; print_r($data); exit;
        return $res;
    
    }

    public function resumeData($type, $user_id = "")
    {
        if (!$user_id) {
            $user_id = Auth::user()->id;
        }
        $user_detail = User::with('country', 'jobseeker', 'profile_meta')->where(['id' => $user_id])->first();
        $resume_template_detail = Resume::where(['type' => $type])->first();

        $section_types = $resume_template_detail->section_types ?? '[]';
        $refdata = $user_detail->profile_meta->reference ?? '[]';
        $array = json_decode($refdata, true);

// Get the first element's name safely
$refname = $array[0]['name'] ?? null;
$refphone = $array[0]['phone'] ?? null;
$refemail = $array[0]['email'] ?? null;

        
        $data = [
            '_first_name' => $user_detail->first_name,
            '_last_name' => $user_detail->last_name,
            '_job_type' => optional($user_detail->profile_meta)->job_type ?? '',
            '_nature_of_job' => optional($user_detail->profile_meta)->nature_of_job ?? '',
            '_preferred_shift' => optional($user_detail->profile_meta)->preferred_shift ?? '',
            '_current_city' => optional($user_detail->profile_meta)->current_city ?? '',
            '_current_experience' => optional($user_detail->profile_meta)->current_experience ?? '',

          '_current_experiencenew' => $this->renderCurrentExperienceHtmlNew(
                optional($user_detail->profile_meta)->current_experience,
                is_array($section_types) && isset($section_types['current_work_experience']) 
                    ? $section_types['current_work_experience'] 
                    : null
            ),

            '_previous_experience' => optional($user_detail->profile_meta)->previous_experience ? $this->renderExperienceHtml($user_detail->profile_meta->previous_experience) : '',
          '_previous_experiencenew' => $this->renderExperienceHtmlnew(
                optional($user_detail->profile_meta)->previous_experience,
                is_array($section_types) && isset($section_types['work_experience']) 
                    ? $section_types['work_experience'] 
                    : null
            ),
            '_education_detail' => optional($user_detail->profile_meta)->education_detail
                ? $this->renderEducationHtml($user_detail->profile_meta->education_detail)
                : '',
           '_education_detaildesign' => $this->renderEducationHtmldesign(
            optional($user_detail->profile_meta)->education_detail,
            $section_types['education'] ?? 'modern' 
        ),
        '_portfolio' => $this->renderPortfolioHtml(
            optional($user_detail->profile_meta)->portfolio,
            $section_types['portfolio'] ?? 'modern' 
        ),

         '_portfolionew' => $this->renderPortfolioHtmlnew(
                optional($user_detail->profile_meta)->portfolio,
                is_array($section_types) && isset($section_types['portfolio']) 
                    ? $section_types['portfolio'] 
                    : 'inline'
            ),

        

            '_education_detail_psd' => optional($user_detail->profile_meta)->education_detail
                ? $this->renderEducationPSD($user_detail->profile_meta->education_detail)
                : '',
            '_project' => optional($user_detail->profile_meta)->project
                ? $this->renderProjectsHtml($user_detail->profile_meta->project)
                : '',
            '_disability_status' => optional($user_detail->profile_meta)->disability_status ?? '',
            '_career_break' => optional($user_detail->profile_meta)->career_break ?? '',
            '_joining_date' => ($user_detail->profile_meta->joining_date) ?? '',
            '_profile_summary' => ($user_detail->profile_meta->profile_summary) ?? '',
            '_resume_introduction' => ($user_detail->profile_meta->introduction) ?? '',
            '_profile_projects' => ($user_detail->profile_meta->project) ?? '',
            '_profile_links' => ($user_detail->profile_meta->social_links) ?? '',
            '_jobseeker_certification' => ($user_detail->jobseeker->certifications) ?? '',
            '_current_job_title' => ($user_detail->jobseeker->current_job_title) ?? '',
            '_social_links' => ($user_detail->profile_meta->social_links) ?? '',
            '_social_links_facebook' => optional($user_detail->profile_meta)->social_links ? $this->renderSocialLinks($user_detail->profile_meta->social_links, 'facebook') : '',
            '_social_links_twitter' => optional($user_detail->profile_meta)->social_links ? $this->renderSocialLinks($user_detail->profile_meta->social_links, 'twitter') : '',
            '_social_links_instagram' => optional($user_detail->profile_meta)->social_links ? $this->renderSocialLinks($user_detail->profile_meta->social_links, 'instagram') : '',
            
             '_social_links_facebook_icon' => optional($user_detail->profile_meta)->social_links ? $this->renderSocialLinkswithicon($user_detail->profile_meta->social_links, 'facebook') : '',
            '_social_links_twitter_icon' => optional($user_detail->profile_meta)->social_links ? $this->renderSocialLinkswithicon($user_detail->profile_meta->social_links, 'twitter') : '',
            '_social_links_instagram_icon' => optional($user_detail->profile_meta)->social_links ? $this->renderSocialLinkswithicon($user_detail->profile_meta->social_links, 'instagram') : '',

            

            '_current_salary' => ($user_detail->profile_meta->current_salary) ?? '',
            '_current_city' => ($user_detail->profile_meta->current_city) ?? '',
            '_current_industry' => ($user_detail->profile_meta->current_industry) ?? '',
            '_current_department' => ($user_detail->profile_meta->current_department) ?? '',
            '_email' => ($user_detail->email) ?? '',
            '_phone_code' => ($user_detail->country->phonecode) ?? '',
            '_phone' => ($user_detail->phone) ?? '',
            '_address' => ($user_detail->address) ?? '',
            '_fulladdress' => ($user_detail->address) ? $this->renderFullAddress($user_detail) : '',
            '_work_experience' => ($user_detail->jobseeker->work_experience) ?? '',
            '_jobseeker_willing_to_relocate' => ($user_detail->jobseeker->willing_to_relocate) ?? '',
            '_jobseeker_preferred_industry' => ($user_detail->jobseeker->preferred_industry) ?? '',
            '_notice_period' => ($user_detail->jobseeker->notice_period) ?? '',
            '_expected_salary' => ($user_detail->jobseeker->expected_salary) ?? '',
          '_language' => (isset($user_detail->profile_meta->language_known))
           ? $this->renderLanguageHtml($user_detail->profile_meta->language_known)
            : '',
         '_languagePSD' => (isset($user_detail->profile_meta->language_known))
          ? $this->renderLanguageHtml($user_detail->profile_meta->language_known)
             : '',

            '_skill' => ($user_detail->jobseeker->key_skills) ?? '',
       '_skillPSD' => !empty($user_detail->jobseeker?->skills_with_rating)
    ? $this->renderSkillsPSD($user_detail->jobseeker->skills_with_rating)
    : '',

           '_skills_with_rating' => ($user_detail->jobseeker?->skills_with_rating)
    ? $this->renderSkillsHtml($user_detail->jobseeker->skills_with_rating)
    : '',
    
'_skills_with_rating_new' => ($user_detail->jobseeker?->skills_with_rating)
    ? $this->renderSkillsHtmlnew(
        $user_detail->jobseeker->skills_with_rating,
        $section_types['skills'] ?? 'dots'
      )
    : '',
           
            '_hobbies' => (isset($user_detail->profile_meta->hobbies))
    ? $this->renderHobbiessHtml($user_detail->profile_meta->hobbies, $type)
    : '',

           '_activities' => (isset($user_detail->profile_meta->activities))
    ? $this->renderActivitiessHtml($user_detail->profile_meta->activities)
    : '',

            '_collage' => ($user_detail->jobseeker->university) ?? '',
            '_strem' => ($user_detail->jobseeker->highest_qualification) ?? '',
            '_gyear' => ($user_detail->jobseeker->graduation_year) ?? '',
            '_currentcom' => ($user_detail->jobseeker->current_company) ?? '',
            '_job_title' => ($user_detail->jobseeker->current_job_title) ?? '',
     '_profile_image' => (
    !empty($user_detail->images['original_image'])
        ? asset('public/' . ltrim($user_detail->images['original_image'], '/'))
        : asset('public/images/default/user.jpg')
),


            'created_at' => ($user_detail->created_at) ?? '',
             '_refname'    =>  $refname,
            '_refemail'   =>  $refemail,
            '_refphone'   =>  $refphone,
        ];
          
        $res = array(
            'data' => $data,
            'resume_template_detail' => $resume_template_detail
        );

        return $res;
    }


    

private function renderFullAddress($user_detail) { 
    $address =  $user_detail->address; 
    $address2 = $user_detail->address2; 
    $postal_code = $user_detail->postal_code; 
    $state = $user_detail->state->name; 
    $country = $user_detail->country->name; 

    return $address.' '.$address2.' '.$postal_code. ' '.$state.' '.$country ;

}


private function renderHobbiessHtml($allHobbies, $type = 'basic') {
    $html = '';

    // Decode if it's JSON string
    if (is_string($allHobbies)) {
        $allHobbies = json_decode($allHobbies, true);
    }

    // Ensure it's an array
    if (!is_array($allHobbies)) {
        $allHobbies = [];
    }

    switch ($type) {        
        case 'basic':
        default:
            $html .= '<div class="section hobbies">';
            $html .= '<ul>';
            foreach ($allHobbies as $hobby) {
                $html .= '<li>' . htmlspecialchars($hobby) . '</li>';
            }
            $html .= '</ul>';
            $html .= '</div>';
            break; // ✅ Prevents falling into next case

        case 'cooking':
            $html .= '<div class="section hobbies">';
            $html .= '<ul>';
            foreach ($allHobbies as $hobby) {        
                $html .= '<li><span>' . htmlspecialchars($hobby) . '</span></li>';
            }
            $html .= '</ul>';
            $html .= '</div>';
            break;
    }

    return $html;
}



private function renderActivitiessHtml($activities) {
    $html = '<ul>';

    if (is_string($activities)) {
        $activities = json_decode($activities, true);
    }

    if (!is_array($activities)) {
        $activities = [];
    }

    foreach($activities as $activity) {        
        $html .= '<li>
                        <strong>'.$activity['organization'].'</strong><br>
                        '.$activity['role'].'<br>
                        '.$activity['location'].'
                    </li>';
    }
    
    $html .= '</ul>';

    return $html;
}

private function renderPortfolioHtml($portfolio)
{
    $html = '<div class="portfolio-section">';

    if (is_string($portfolio)) {
        $portfolio = json_decode($portfolio, true);
    }

    if (!is_array($portfolio)) {
        $portfolio = [];
    }

    if (!empty($portfolio)) {
       
        $html .= '<p class="portfolio-links">';
        
        foreach ($portfolio as $activity) {
            if (!empty($activity['portfolio'])) {
                $html .= '<a href="' . htmlspecialchars($activity['portfolio']) . '" target="_blank">'
                       . htmlspecialchars($activity['portfolio']) . '</a> ';
            }
        }

        $html .= '</p>';
    }

    $html .= '</div>';

    return $html;
}

private function renderPortfolioHtmlnew($portfolio, $design = 'inline')
{
    if (is_string($portfolio)) {
        $portfolio = json_decode($portfolio, true);
    }
    if (!is_array($portfolio)) {
        $portfolio = [];
    }
    if (empty($portfolio)) {
        return '';
    }

    $html = '';

    switch ($design) {
        case 'inline': // ✅ Like your static (Yourlink.com Yourlink.com)
            $html .= '<p class="portfolio-links">';
            foreach ($portfolio as $activity) {
                if (!empty($activity['portfolio'])) {
                    $html .= '<a href="' . e($activity['portfolio']) . '" target="_blank">'
                           . e($activity['portfolio']) . '</a> ';
                }
            }
            $html .= '</p>';
            break;

    case 'list': // 📌 One link per row
    $html .= '<div class="portfolio-links">';
    foreach ($portfolio as $activity) {
        if (!empty($activity['portfolio'])) {
            $html .= '<a href="' . e($activity['portfolio']) . '" target="_blank">'
                   . e($activity['portfolio']) . '</a>';
        }
    }
    $html .= '</div>';
    break;



        case 'buttons': // 🎨 Links styled like buttons
            $html .= '<div class="portfolio-buttons">';
            foreach ($portfolio as $activity) {
                if (!empty($activity['portfolio'])) {
                    $html .= '<a href="' . e($activity['portfolio']) . '" target="_blank" class="btn-portfolio">'
                           . e($activity['portfolio']) . '</a> ';
                }
            }
            $html .= '</div>';
            break;

        default: // fallback same as inline
            $html .= '<p class="portfolio-links">';
            foreach ($portfolio as $activity) {
                if (!empty($activity['portfolio'])) {
                    $html .= '<a href="' . e($activity['portfolio']) . '" target="_blank">'
                           . e($activity['portfolio']) . '</a> ';
                }
            }
            $html .= '</p>';
            break;
    }

    return $html;
}



private function renderSkillsHtml($skillsJson)
{
    $skills = json_decode($skillsJson, true);
    if (empty($skills)) {
        return '';
    }

    $html = '';
    $colors = ['#ff6666', '#ff9966', '#66cc99', '#6699cc', '#9966cc'];

    foreach ($skills as $index => $skill) {
        $rating = isset($skill['rating']) ? (int) $skill['rating'] : 0; // cast to int
        $percentage = $rating * 10; // safe now

        $color = $colors[$index % count($colors)];

        $html .= '
        <div class="progress-bar">
            <span>'.e($skill['skill']).'</span>
            <div class="bar">
                <div class="bar-fill" style="width: '.$percentage.'%; background: '.$color.';">
                    '.$percentage.'%
                </div>
            </div>
        </div>';
    }

    return $html;
}


function renderEducationPSD($education_detail) { 
    
    //echo "<pre>";print_r($education_detail); exit;
    if ($education_detail) {
    if (is_string($education_detail) && is_array(json_decode($education_detail, true))) {
        $schoolListArr = json_decode($education_detail);
    } else {
        $schoolListArr = $education_detail; 
    }
    } else {
        $schoolListArr = [];
    }


    if (empty($schoolListArr)) {
        return ''; 
    }

    $schoolHtml  = '';


    foreach ($schoolListArr as $schoolList) {

        if (is_object($schoolList)) {
            $school = $schoolList->school;
            $board  = $schoolList->board;
            $passing_year  = $schoolList->passing_year;
            $course_name  = $schoolList->course_name;
            $course_type  = $schoolList->course_type;
            $course_duration  = $schoolList->course_duration;
            $marks  = $schoolList->marks;
        } 
        else {
            $school = $schoolList['school'];
            $board = $schoolList['board'];
            $passing_year = $schoolList['passing_year'];
            $course_name = $schoolList['course_name'];
            $course_type = $schoolList['course_type'];
            $course_duration = $schoolList['course_duration'];
            $marks = $schoolList['marks'];
        }

        $schoolHtml .= '<div class="edu-item"><span class="year">'.$passing_year.'</span>

                            <h3>'.$school.'</h3>

                            <p>'.$course_name.'</p>
                            <p>'.$course_duration.'</p>

                            <p>'.$board.'</p>

                            <p>'.$marks.'</p>
                            </div>';
    }

    return $schoolHtml;
    
}
function renderEducationHtml($education_detail) {

    if ($education_detail) {
    if (is_string($education_detail) && is_array(json_decode($education_detail, true))) {
        $schoolListArr = json_decode($education_detail);
    } else {
        $schoolListArr = $education_detail; // already array/object hai
    }
    } else {
        $schoolListArr = [];
    }


    if (empty($schoolListArr)) {
        return ''; // agar education details nahi hain to blank return
    }

    $schoolHtml  = '<h3>Education Details</h3>';
    $schoolHtml .= '<div style="width:100%; border-collapse: collapse;">';

    // Header row
    $schoolHtml .= '
    <div style="display:flex; font-weight:bold; border-bottom:1px solid #333; padding:6px 0;">
        <div style="flex:2;">School/University</div>
        <div style="flex:2;">Board</div>
        <div style="flex:2;">Passing Year</div>
        <div style="flex:2;">Course Name</div>
        <div style="flex:2;">Course Type</div>
        <div style="flex:2;">Course Duration</div>
        <div style="flex:2;">Marks</div>
    </div>';

    foreach ($schoolListArr as $schoolList) {
        $schoolHtml .= '
        <div style="display:flex; border-bottom:1px solid #ccc; padding:6px 0;">
            <div style="flex:2;">• ' . ($schoolList->school ?? "") . '</div>
            <div style="flex:2;">' . ($schoolList->board ?? "") . '</div>
            <div style="flex:2;">' . ($schoolList->passing_year ?? "") . '</div>
            <div style="flex:2;">' . ($schoolList->course_name ?? "") . '</div>
            <div style="flex:2;">' . ($schoolList->course_type ?? "") . '</div>
            <div style="flex:2;">' . ($schoolList->course_duration ?? "") . '</div>
            <div style="flex:2;">' . ($schoolList->marks ?? "") . '</div>
        </div>';
    }

    $schoolHtml .= '</div>';

    return $schoolHtml;
}

function renderSocialLinks($social_links, $data) { 
    if($social_links){

        if (is_string($social_links) && is_array(json_decode($social_links, true))) {
            $socialLinks = json_decode($social_links , true);
            if($data == 'facebook'){
                $socialLinks = $socialLinks['facebook'];
            }
            elseif($data == 'twitter'){
                $socialLinks = $socialLinks['twitter'];
            }
            if($data == 'instagram'){
                $socialLinks = $socialLinks['instagram'];
            }
        } else {
            $socialLinks = $social_links;
        
        } 
    }
    else {
        $socialLinks = [];
    }

    if (empty($socialLinks)) {
        return ''; 
    }

    return $socialLinks;

}
function renderExperienceHtml($previous_experience) {
 
  if ($previous_experience) { //echo 'previous_experience'; exit;
    // agar string hai aur valid JSON hai
    if (is_string($previous_experience) && is_array(json_decode($previous_experience, true))) {
        $experienceListArr = json_decode($previous_experience);
    } else {
        // agar pehle se array ya object hai
        $experienceListArr = $previous_experience;
    }
    } else { 
        $experienceListArr = [];
    }

 
    if (empty($experienceListArr)) {
        return ''; // agar education details nahi hain to blank return
    }

    $expHtml  = '<h3>Previous Experience</h3>';
    $expHtml .= '<div style="width:100%; border-collapse: collapse;">';

    // Header row
    $expHtml .= '
    <div style="display:flex; font-weight:bold; border-bottom:1px solid #333; padding:6px 0;">
        <div style="flex:2;">Company Name</div>
        <div style="flex:2;">Designation</div>
        <div style="flex:2;">Start Date</div>
        <div style="flex:2;">End Date</div>
        <div style="flex:2;">Job Profile</div>
        
    </div>';

  
    foreach ($experienceListArr as $expList) {
        $expHtml .= '
        <div style="display:flex; border-bottom:1px solid #ccc; padding:6px 0;">
            <div style="flex:2;">• ' . ($expList->company_name ?? "") . '</div>
            <div style="flex:2;">' . ($expList->designation ?? "") . '</div>
            <div style="flex:2;">' . ($expList->start_date ?? "") . '</div>
            <div style="flex:2;">' . ($expList->end_date ?? "") . '</div>
            <div style="flex:2;">' . ($expList->job_profile ?? "") . '</div>
            
        </div>';
    }

    $expHtml .= '</div>';

    return $expHtml;
}


function renderSkillsPSD($skills) {   
    $skills = json_decode($skills, true);

    $expHtml  = '<ul>';

    foreach($skills as $skill){
        $skillName = $skill['skill'];
        $rating    = (int)$skill['rating'];

        // Convert rating (out of 10) into stars (out of 5)
        $starsOutOf5 = $rating / 2;

        $fullStars  = floor($starsOutOf5);
        $halfStar   = ($starsOutOf5 - $fullStars) >= 0.5 ? 1 : 0;
        $emptyStars = 5 - $fullStars - $halfStar;

        // Build stars with Unicode symbols
        $stars  = str_repeat('★', $fullStars);
        $stars .= $halfStar ? '⯪' : '';
        $stars .= str_repeat('☆', $emptyStars);

        $starStyle = "<span class=stars>" ;
        $expHtml .= "<li>{$skillName}{$starStyle}{$stars}</li>";
    }

    $expHtml .= '</ul>';

    return $expHtml;
}



function renderLanguageHtml($language_known) {
 
    if ($language_known) {
        if (is_string($language_known) && is_array(json_decode($language_known, true))) {
            $languageListArr = json_decode($language_known);
        } else {
            $languageListArr = $language_known; // already array/object
        }
    } else {
        $languageListArr = [];
    }


    if (empty($languageListArr)) {
        return ''; // agar data nahi hai to blank return karega
    }

    $langHtml  = '<h3>Language Known</h3>';
    $langHtml .= '<div style="width:100%; border-collapse: collapse;">';

    // Header row
    $langHtml .= '
    <div style="display:flex; font-weight:bold; border-bottom:1px solid #333; padding:6px 0;">
        <div style="flex:0.5;">Language</div>
        <div style="flex:0.5;">Proficiency</div>
        <div style="flex:0.5;">Scale(0-10)</div>
    </div>';

    foreach ($languageListArr as $langList) {
        $langHtml .= '
        <div style="display:flex; border-bottom:1px solid #ccc; padding:6px 0;">
            <div style="flex:0.5;">• ' . ($langList->language ?? "") . '</div>
            <div style="flex:0.5;">' . ($langList->proficiency ?? "") . '</div>
            <div style="flex:0.5;">' . ($langList->scale ?? "") . '</div>
        </div>';
    }

    $langHtml .= '</div>';

    return $langHtml;
}



function renderProjectsHtml($project) {
   
    if ($project) {
    if (is_string($project) && is_array(json_decode($project, true))) {
        $projectListArr = json_decode($project);
    } else {
        $projectListArr = $project; // already array/object hai
    }
    } else {
        $projectListArr = [];
    }


    if (empty($projectListArr)) {
        return ''; // agar projects nahi hain to blank return
    }
    $projectHtml = '';
    if(!empty($projectListArr) && is_array($projectListArr)){

    $projectHtml .= '<h3>Projects</h3>';
    $projectHtml .= '<div style="width:100%; border-collapse: collapse;">';

    // Header row
    $projectHtml .= '
    <div style="display:flex; font-weight:bold; border-bottom:1px solid #333; padding:6px 0;">
        <div style="flex:1;">Project</div>
        <div style="flex:1;">Client</div>
        <div style="flex:1;">Start Date</div>
        <div style="flex:1;">End Date</div>
        <div style="flex:2;">Details</div>
    </div>';

    foreach ($projectListArr as $project) {
        $projectHtml .= '
        <div style="display:flex; border-bottom:1px solid #ccc; padding:6px 0;">
            <div style="flex:1;">• ' . ($project->project_title ?? "") . '</div>
            <div style="flex:1;">' . ($project->client ?? "") . '</div>
            <div style="flex:1;">' . ($project->start_date ?? "") . '</div>
            <div style="flex:1;">' . ($project->end_date ?? "") . '</div>
            <div style="flex:2;">' . ($project->details ?? "") . '</div>
        </div>';
    }

    $projectHtml .= '</div>';
    }
    return $projectHtml;
}

private function parseEducationDetail($education_detail)
{
    if (!$education_detail) {
        return [];
    }

    if (is_string($education_detail)) {
        $decoded = json_decode($education_detail, true);
        return is_array($decoded) ? $decoded : [];
    }

    if (is_object($education_detail) || is_array($education_detail)) {
        // Convert objects or arrays to a consistent array format
        $asArray = json_decode(json_encode($education_detail), true);
        return is_array($asArray) ? array_values($asArray) : [];
    }

    return [];
}

/**
 * Render Education in different styles based on $layout
 * @param mixed $education_detail  (JSON string, array, or array of stdClass objects)
 * @param string $layout           (table|timeline|list|simple|modern)
 * @return string HTML
 */
private function renderEducationHtmldesign($education_detail, $layout = 'table')
{
    $schools = $this->parseEducationDetail($education_detail);

    if (empty($schools)) {
        return '';
    }

    $html = '';

    switch ($layout) {
        case 'table':
            $html  = '<h3>Education Details</h3>';
            $html .= '<table style="width:100%; border-collapse: collapse;">';
            $html .= '<thead><tr>
                <th style="border:1px solid #ccc; padding:6px;">School/University</th>
                <th style="border:1px solid #ccc; padding:6px;">Board</th>
                <th style="border:1px solid #ccc; padding:6px;">Passing Year</th>
                <th style="border:1px solid #ccc; padding:6px;">Course Name</th>
                <th style="border:1px solid #ccc; padding:6px;">Course Type</th>
                <th style="border:1px solid #ccc; padding:6px;">Course Duration</th>
                <th style="border:1px solid #ccc; padding:6px;">Marks</th>
            </tr></thead><tbody>';

            foreach ($schools as $school) {
                // Handle both array and object formats
                $schoolName = is_object($school) ? ($school->school ?? '') : ($school['school'] ?? '');
                $board = is_object($school) ? ($school->board ?? '') : ($school['board'] ?? '');
                $passingYear = is_object($school) ? ($school->passing_year ?? '') : ($school['passing_year'] ?? '');
                $courseName = is_object($school) ? ($school->course_name ?? '') : ($school['course_name'] ?? '');
                $courseType = is_object($school) ? ($school->course_type ?? '') : ($school['course_type'] ?? '');
                $courseDuration = is_object($school) ? ($school->course_duration ?? '') : ($school['course_duration'] ?? '');
                $marks = is_object($school) ? ($school->marks ?? '') : ($school['marks'] ?? '');

                $html .= '<tr>
                    <td style="border:1px solid #ccc; padding:6px;">' . e($schoolName) . '</td>
                    <td style="border:1px solid #ccc; padding:6px;">' . e($board) . '</td>
                    <td style="border:1px solid #ccc; padding:6px;">' . e($passingYear) . '</td>
                    <td style="border:1px solid #ccc; padding:6px;">' . e($courseName) . '</td>
                    <td style="border:1px solid #ccc; padding:6px;">' . e($courseType) . '</td>
                    <td style="border:1px solid #ccc; padding:6px;">' . e($courseDuration) . '</td>
                    <td style="border:1px solid #ccc; padding:6px;">' . e($marks) . '</td>
                </tr>';
            }

            $html .= '</tbody></table>';
            break;

        case 'timeline':
            $html .= '<div class="education-timeline">';
            foreach ($schools as $school) {
                $schoolName = is_object($school) ? ($school->school ?? '') : ($school['school'] ?? '');
                $board = is_object($school) ? ($school->board ?? '') : ($school['board'] ?? '');
                $passingYear = is_object($school) ? ($school->passing_year ?? '') : ($school['passing_year'] ?? '');
                $courseName = is_object($school) ? ($school->course_name ?? '') : ($school['course_name'] ?? '');
                $courseType = is_object($school) ? ($school->course_type ?? '') : ($school['course_type'] ?? '');
                $courseDuration = is_object($school) ? ($school->course_duration ?? '') : ($school['course_duration'] ?? '');
                $marks = is_object($school) ? ($school->marks ?? '') : ($school['marks'] ?? '');

                $html .= '<div class="edu-item" style="margin-bottom:15px;">
                    <span class="year" style="font-weight:bold;">' . e($passingYear) . '</span>
                    <h4 style="margin:4px 0;">' . e($courseName) . ' - ' . e($schoolName) . '</h4>
                    <p style="margin:0;">' . e($board) . '</p>
                    <small>Duration: ' . e($courseDuration) . ' (' . e($courseType) . ')</small><br>
                    <small>Marks: ' . e($marks) . '</small>
                </div>';
            }
            $html .= '</div>';
            break;

        case 'list':
            $html .= '<ul>';
            foreach ($schools as $school) {
                $schoolName = is_object($school) ? ($school->school ?? '') : ($school['school'] ?? '');
                $passingYear = is_object($school) ? ($school->passing_year ?? '') : ($school['passing_year'] ?? '');
                $courseName = is_object($school) ? ($school->course_name ?? '') : ($school['course_name'] ?? '');

                $html .= '<li><strong>' . e($courseName) . '</strong> - ' . 
                         e($schoolName) . ' (' . e($passingYear) . ')</li>';
            }
            $html .= '</ul>';
            break;

        case 'modern':
            $html .= '<div class="education-section">';
            foreach ($schools as $school) {
                $schoolName = is_object($school) ? ($school->school ?? '') : ($school['school'] ?? '');
                $board = is_object($school) ? ($school->board ?? '') : ($school['board'] ?? '');
                $passingYear = is_object($school) ? ($school->passing_year ?? '') : ($school['passing_year'] ?? '');
                $courseName = is_object($school) ? ($school->course_name ?? '') : ($school['course_name'] ?? '');

                $html .= '<div style="display:flex; margin:15px 0;">';
                // Left side (role/course name)
                $html .= '<div style="flex:1; color:#999; font-size:14px;">' . e($courseName) . '</div>';
                // Right side (University + years + description)
                $html .= '<div style="flex:3;">';
                $html .= '<p style="margin:0;"><em><strong>' . e($board) . ', ' . e($passingYear) . '</strong></em></p>';
                $html .= '</div>';
                $html .= '</div>';
            }
            $html .= '</div>';
            break;

        case 'simple': 
            foreach ($schools as $school) {
                $schoolName  = is_object($school) ? ($school->school ?? '')       : ($school['school'] ?? '');
                $courseName  = is_object($school) ? ($school->course_name ?? '')  : ($school['course_name'] ?? '');
                 $board = is_object($school) ? ($school->board ?? '') : ($school['board'] ?? '');
                  $passingYear = is_object($school) ? ($school->passing_year ?? '') : ($school['passing_year'] ?? '');
                $html .= '<p><strong>' . e($schoolName) . '</strong> - ' . e($board) . ' (' . e($passingYear) . ')</p>';
            }
            break;

        case 'cooking':
            $html .= '<ul class="edu-list">';
            foreach ($schools as $school) {
                $schoolName = is_object($school) ? ($school->school ?? '') : ($school['school'] ?? '');
                $board = is_object($school) ? ($school->board ?? '') : ($school['board'] ?? '');
                $passingYear = is_object($school) ? ($school->passing_year ?? '') : ($school['passing_year'] ?? '');
                $courseName = is_object($school) ? ($school->course_name ?? '') : ($school['course_name'] ?? '');
                $courseDuration = is_object($school) ? ($school->course_duration ?? '') : ($school['course_duration'] ?? '');

                $html .= '<li>'. e($passingYear) . '<br><strong>'.e($schoolName) .'</strong> <br>'.e($courseName) .' — '.e($courseDuration) .'</li>';
            }
            $html .= '</ul>';
            break;


     case 'classic': // EXACT markup like your static .edu items
            foreach ($schools as $school) {
                // Work with array or object
                $schoolName  = is_object($school) ? ($school->school ?? '')       : ($school['school'] ?? '');
                $courseName  = is_object($school) ? ($school->course_name ?? '')  : ($school['course_name'] ?? '');

                // Prefer start/end years if present; else fall back to passing_year
                $startRaw    = is_object($school) ? ($school->start_year ?? '')   : ($school['start_year'] ?? '');
                $endRaw      = is_object($school) ? ($school->end_year ?? '')     : ($school['end_year'] ?? '');
                $passRaw     = is_object($school) ? ($school->passing_year ?? '') : ($school['passing_year'] ?? '');

                $startY = $this->yearOnly($startRaw);
                $endY   = $this->yearOnly($endRaw);
                $yearText = ($startY || $endY) ? "{$startY} - ".($endY ?: 'Present') : $this->yearOnly($passRaw);

                // EXACT: "YYYY - YYYY &nbsp; University - Course"
                $html .= '<div class="edu">';
                $html .= '  <h4>'.($yearText ? e($yearText).' &nbsp; ' : '').e($schoolName).' - '.e($courseName).'</h4>';
                $html .= '</div>';
            }
            break;

     case 'two-line': // Matches your screenshot design
    foreach ($schools as $school) {
        $schoolName  = is_object($school) ? ($school->school ?? '')       : ($school['school'] ?? '');
        $courseName  = is_object($school) ? ($school->course_name ?? '')  : ($school['course_name'] ?? '');

        $startRaw    = is_object($school) ? ($school->start_year ?? '')   : ($school['start_year'] ?? '');
        $endRaw      = is_object($school) ? ($school->end_year ?? '')     : ($school['end_year'] ?? '');
        $passRaw     = is_object($school) ? ($school->passing_year ?? '') : ($school['passing_year'] ?? '');

        $startY = $this->yearOnly($startRaw);
        $endY   = $this->yearOnly($endRaw);
        $yearText = ($startY || $endY) ? "{$startY} - ".($endY ?: 'Present') : $this->yearOnly($passRaw);

        // First line: years + university
        // Second line: course
        $html .= '<div class="edu" style="margin-bottom:12px;">';
        $html .= '  <h4>'.($yearText ? e($yearText).' · ' : '').e($schoolName).'</h4>';
        if ($courseName) {
            $html .= '  <div style="color:#555; font-size:14px;">'.e($courseName).'</div>';
        }
        $html .= '</div>';
    }
    break;

    }

    return $html;
}


private function normalizeList($data)
{
    if (empty($data)) {
        return [];
    }

    // If it's a JSON string -> decode as associative array
    if (is_string($data)) {
        $decoded = json_decode($data, true);
        return is_array($decoded) ? array_values($decoded) : [];
    }

    // If it's already array/object -> convert to associative arrays
    // json_encode + decode will turn objects into assoc arrays reliably
    $asArray = json_decode(json_encode($data), true);

    return is_array($asArray) ? array_values($asArray) : [];
}

private function buildJobProfileHtml($job_profile)
{
    if (empty($job_profile)) {
        return '';
    }

    // if array -> show bullets
    if (is_array($job_profile)) {
        $html = '<ul style="margin:0 0 0 18px; padding:0;">';
        foreach ($job_profile as $item) {
            $html .= '<li style="margin-bottom:6px;">' . e($item) . '</li>';
        }
        $html .= '</ul>';
        return $html;
    }

    // string
    return '<p style="margin:0;">' . e($job_profile) . '</p>';
}


function renderExperienceHtmlnew($previous_experience, $layout = 'resume') 
{
    $items = $this->normalizeList($previous_experience);
    if (empty($items)) {
        return '';
    }

    $html = '';
    switch ($layout) {
        case 'table':
            $html  = '<h3>Previous Experience</h3>';
            $html .= '<table style="width:100%; border-collapse: collapse;">';
            $html .= '<thead><tr>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">Company</th>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">Designation</th>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">Start</th>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">End</th>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">Profile</th>
            </tr></thead><tbody>';

            foreach ($items as $it) {
                $html .= '<tr>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . e($it['company_name'] ?? '') . '</td>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . e($it['designation'] ?? '') . '</td>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . e($it['start_date'] ?? '') . '</td>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . e($it['end_date'] ?? '') . '</td>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . e($it['job_profile'] ?? '') . '</td>
                </tr>';
            }

            $html .= '</tbody></table>';
            break;

        case 'list':
            $html .= '<ul style="margin:0; padding-left:18px;">';
            foreach ($items as $it) {
                $html .= '<li style="margin-bottom:8px;"><strong>' . e($it['designation'] ?? '') . '</strong> — ' .
                         e($it['company_name'] ?? '') . ' (' . e($it['start_date'] ?? '') . ' - ' . e($it['end_date'] ?? '') . ')</li>';
            }
            $html .= '</ul>';
            break;

        case 'simple': 
    foreach ($items as $it) {
        $startY = $this->yearOnly($it['start_date'] ?? '');
        $endY   = $this->yearOnly($it['end_date'] ?? '');
        $endY   = $endY ?: 'Present';

        $company = e($it['company_name'] ?? '');
        $role    = e($it['designation'] ?? '');
        $desc    = e($this->summaryLine($it['job_profile'] ?? ''));

        $years = ($startY || $endY) ? "{$startY} - {$endY}" : '';

        $html .= '<div class="item">';
        $html .= '  <h4>'.$years.' · '.$company.' ('.$role.')</h4>';
        if ($desc !== '') {
            $html .= '  <span>'.$desc.'</span>';
        }
        $html .= '</div>';
    }
    break;
        

case 'resume':
    foreach ($items as $it) {
        $designation = e($it['designation'] ?? 'Position here');
        $company     = e($it['company_name'] ?? 'Company name');
        $start       = trim((string)($it['start_date'] ?? ''));
        $end         = trim((string)($it['end_date'] ?? ''));
        $years       = ($start || $end) ? $start . ' - ' . ($end ?: 'Present') : '';
        $companyLine = $company . (!empty($years) ? ', ' . $years : '');

        $jobHtml = $this->buildJobProfileHtml($it['job_profile'] ?? '');

        $html .= '<div class="work-row">';
        $html .= '  <span class="work-title">' . $designation . '</span>';
        $html .= '  <span class="work-institution">' . $companyLine . '</span>';
        $html .= '  <p>' . $jobHtml . '</p>';  // ✅ match static layout
        $html .= '</div>';
    }
    break;

     case 'classic': 
            foreach ($items as $it) {
                $startY = $this->yearOnly($it['start_date'] ?? '');
                $endY   = $this->yearOnly($it['end_date'] ?? '');
                $endY   = $endY ?: 'Present';
                $years  = trim($startY || $endY ? "{$startY} - {$endY}" : '');

                $company = e($it['company_name'] ?? '');
                $role    = e($it['designation'] ?? '');
                $desc    = e($this->summaryLine($it['job_profile'] ?? ''));

                $html .= '<div class="job">';
                $html .= '  <h4>'.($years ? $years.' &nbsp; ' : '').$company.' - '.$role.'</h4>';
                if ($desc !== '') {
                    $html .= '  <span>'.$desc.'</span>';
                }
                $html .= '</div>';
            }
            break;       
        }

    return $html;
}

private function yearOnly($date): string {
    if (empty($date)) return '';
    if (preg_match('/\b(19|20)\d{2}\b/', (string)$date, $m)) return $m[0];
    $ts = strtotime((string)$date);
    return $ts ? date('Y', $ts) : '';
}

private function summaryLine($job_profile): string {
    if (is_array($job_profile)) {
        $first = reset($job_profile);
        return is_string($first) ? $first : '';
    }
    return is_string($job_profile) ? $job_profile : '';
}



/**
 * Render a single current experience in multiple designs
 *
 * @param array $experience Single experience object
 * @param string $layout Design type: 'resume', 'table', 'list', 'simple'
 * @return string HTML output
 */
function renderCurrentExperienceHtmlNew($experience, $layout = 'resume')
{
   
    if (empty($experience)) {
        return '';
    }

     if (is_string($experience)) {
        $decoded = json_decode($experience, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $experience = $decoded;
        }
    }

 
    $items = [$experience]; // wrap in array for consistent looping
    $html = '';

    switch ($layout) {
        case 'table':
            $html  = '<h3>Current Experience</h3>';
            $html .= '<table style="width:100%; border-collapse: collapse;">';
            $html .= '<thead><tr>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">Company</th>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">Designation</th>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">Start</th>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">End</th>
                <th style="border:1px solid #eee; padding:6px; text-align:left;">Profile</th>
            </tr></thead><tbody>';

            foreach ($items as $it) {
                $html .= '<tr>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . e($it['company_name'] ?? '') . '</td>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . e($it['designation'] ?? '') . '</td>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . e($it['joining_date'] ?? '') . '</td>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . (!empty($it['end_date']) ? e($it['end_date']) : 'Present') . '</td>
                    <td style="border:1px solid #f5f5f5; padding:8px;">' . e($it['job_profile'] ?? '') . '</td>
                </tr>';
            }
            $html .= '</tbody></table>';
            break;

        case 'list':
            $html .= '<ul style="margin:0; padding-left:18px;">';
            foreach ($items as $it) {
                $start = e($it['joining_date'] ?? '');
                $end   = !empty($it['end_date']) ? e($it['end_date']) : 'Present';
                $years = ($start || $end) ? ($start . ' - ' . $end) : '';
                $html .= '<li style="margin-bottom:8px;"><strong>' . e($it['designation'] ?? '') . '</strong> — ' .
                         e($it['company_name'] ?? '') . ($years ? ' (' . $years . ')' : '') . '</li>';
            }
            $html .= '</ul>';
            break;

       case 'simple':
    foreach ($items as $it) {
        $startY = $this->yearOnly($it['joining_date'] ?? '');
        $endY   = $this->yearOnly($it['end_date'] ?? '');
        $endY   = $endY ?: 'Present';

        $company = e($it['company_name'] ?? '');
        $role    = e($it['designation'] ?? '');
        $desc    = e($this->summaryLine($it['job_profile'] ?? ''));

        $years = ($startY || $endY) ? "{$startY} - {$endY}" : '';

        $html .= '<div class="item">';
        $html .= '  <h4>'.$years.' · '.$company.' ('.$role.')</h4>';
        if ($desc !== '') {
            $html .= '  <span>'.$desc.'</span>';
        }
        $html .= '</div>';
    }
    break;


        case 'resume':
    foreach ($items as $it) {
        $designation = e($it['designation'] ?? 'Position here');
        $company     = e($it['company_name'] ?? 'Company name');
        $start       = trim((string)($it['joining_date'] ?? ''));
        $end         = !empty($it['end_date']) ? e($it['end_date']) : 'Present';
        $years       = ($start || $end) ? $start . ' - ' . $end : '';
        $companyLine = $company . (!empty($years) ? ', ' . $years : '');

        $jobHtml = $this->buildJobProfileHtml($it['job_profile'] ?? '');

        $html .= '<div class="work-row">';
        $html .= '  <span class="work-title">' . $designation . '</span>';
        $html .= '  <span class="work-institution">' . $companyLine . '</span>';
        $html .= '  <p>' . $jobHtml . '</p>';  // ✅ match static
        $html .= '</div>';
    }
    break;

        case 'classic':
            foreach ($items as $it) {
                $startY = $this->yearOnly($it['joining_date'] ?? '');
                $endY   = $this->yearOnly($it['end_date'] ?? '');
                $endY   = $endY ?: 'Present';

                $company = e($it['company_name'] ?? '');
                $role    = e($it['designation'] ?? '');
                $desc    = e($this->summaryLine($it['job_profile'] ?? ''));

                $years = ($startY || $endY) ? "{$startY} - {$endY}" : '';

                $html .= '<div class="job">';
                $html .= '  <h4>'.($years ? $years.' &nbsp; ' : '').$company.' - '.$role.'</h4>';
                if ($desc !== '') {
                    $html .= '  <span>'.$desc.'</span>';
                }
                $html .= '</div>';
            }
            break;
    }

    return $html;
}



private function renderSkillsHtmlnew($skillsJson, $design = 'dots')
{
    $skills = json_decode($skillsJson, true);
    if (empty($skills)) {
        return '';
    }

    $html = '';
    switch ($design) {
       case 'dots': // 🎯 Match your static design
            foreach ($skills as $skill) {
                $name   = e($skill['skill'] ?? '');
                $rating = (int) ($skill['rating'] ?? 0); // assume rating is 1–5
                $max    = 5;

                $html .= '<div class="skill-row">';
                $html .= '<span>' . $name . '</span>';
                $html .= '<span class="dots">';
                for ($i = 1; $i <= $max; $i++) {
                    // if rating >= i → filled dot, else empty dot
                    $html .= ($i <= $rating)
                        ? '<span></span>'
                        : '<span class="xz"></span>';
                }
                $html .= '</span></div>';
            }
            break;

        case 'progress': // 📊 Progress bar style
            foreach ($skills as $index => $skill) {
                $name   = e($skill['skill'] ?? '');
                $rating = (int) ($skill['rating'] ?? 0);
                $percentage = min($rating * 20, 100);

                $html .= '<div class="progress-bar">';
                $html .= '<span>' . $name . '</span>';
                $html .= '<div class="bar"><div class="bar-fill" style="width: '.$percentage.'%;"></div></div>';
                $html .= '</div>';
            }
            break;

        case 'stars': // ⭐ Star rating style
            foreach ($skills as $skill) {
                $name   = e($skill['skill'] ?? '');
                $rating = (int) ($skill['rating'] ?? 0);
                $max    = 5;

                $html .= '<div class="skill-row">';
                $html .= '<span>' . $name . '</span><span class="stars">';
                for ($i = 1; $i <= $max; $i++) {
                    $html .= ($i <= $rating) ? '★' : '☆';
                }
                $html .= '</span></div>';
            }
            break;        
               

        case 'classicstar': // 🆕 Match Work/Education .item block design
           foreach ($skills as $skill) {
            $name   = e($skill['skill'] ?? '');
            $rating = (int) ($skill['rating'] ?? 0);
            $max    = 5;

            // Build star string
            $stars = '';
            for ($i = 1; $i <= $max; $i++) {
                $stars .= ($i <= $rating) ? '★' : '☆';
            }

            $html .= '<span>' . $name . '</span><div class="stars">' . $stars . '</div>';
        }
        break;

    
        default: // fallback plain list
        foreach ($skills as $skill) {
            $html .= '<p>' . e($skill['skill']) . ' - ' . e($skill['rating']) . '</p>';
        }
    }

    return $html;
}


private function renderSocialLinkswithicon($social_links_json, $platform)
{
    // Decode JSON if it comes as a string
    $social_links = is_string($social_links_json) 
        ? json_decode($social_links_json, true) 
        : (array) $social_links_json;

    if (empty($social_links) || empty($social_links[$platform])) {
        return '';
    }

    // Add flex wrapper so icon + text align properly
    $wrapperStart = '<div style="display:flex;align-items:center;gap:6px;margin-bottom:6px;word-break:break-word;">';
    $wrapperEnd   = '</div>';

    $icon = '';
    switch ($platform) {
        case 'facebook':
            $icon = '<span style="flex-shrink:0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#c5a68d" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 5 
                            3.66 9.13 8.44 9.88v-6.99H8.07v-2.89h2.37V9.41c0-2.34 
                            1.4-3.63 3.53-3.63 1.02 0 2.09.18 
                            2.09.18v2.3h-1.18c-1.17 0-1.54.73-1.54 
                            1.48v1.78h2.62l-.42 2.89h-2.2V22C18.34 
                            21.13 22 17 22 12z"/>
                        </svg>
                     </span>';
            break;

        case 'twitter':
            $icon = '<span style="flex-shrink:0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#c5a68d" xmlns="http://www.w3.org/2000/svg">
                            <path d="M23 3a10.9 10.9 0 0 
                            1-3.14 1.53 4.48 4.48 0 0 0-7.86 
                            3v1A10.66 10.66 0 0 1 3 4s-4 9 
                            5 13a11.64 11.64 0 0 1-7 
                            2c9 5 20 0 20-11.5a4.5 4.5 
                            0 0 0-.08-.83A7.72 7.72 
                            0 0 0 23 3z"/>
                        </svg>
                     </span>';
            break;

        case 'instagram':
            $icon = '<span style="flex-shrink:0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#c5a68d" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 5h-3.17l-1.83-2H9L7.17 
                            5H4c-1.1 0-2 .9-2 
                            2v11a2 2 0 0 0 2 2h16a2 2 
                            0 0 0 2-2V7a2 2 0 0 
                            0-2-2zm-8 13a5 5 0 1 
                            1 0-10 5 5 0 0 1 0 
                            10zm0-8a3 3 0 1 0 0 
                            6 3 3 0 0 0 0-6z"/>
                        </svg>
                     </span>';
            break;

        default:
            $icon = '';
    }

    return $wrapperStart . $icon . '<span>' . e($social_links[$platform]) . '</span>' . $wrapperEnd;
}
}