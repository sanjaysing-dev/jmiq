<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Breadcrumb Segment Mappings
    |--------------------------------------------------------------------------
    | Key = URL segment (the part after /)
    | label = human-readable title for the breadcrumb
    | url (optional) = correct link to redirect if that segment isn’t an actual route
    |--------------------------------------------------------------------------
    */

    'segment_mappings'    => [

        // ========= RESUME SYSTEM =========
        'resume-template'           => ['label' => 'Graphical Digital Resume with Video Introduction', 'url' => 'resume-template'],
        'edit-resume'               => ['label' => 'Graphical Digital Resume with Video Introduction', 'url' => 'resume-template'],
        'resume-view'               => ['label' => 'Graphical Digital Resume with Video Introduction', 'url' => 'resume-template'],
        'preview-resume'            => ['label' => 'Graphical Digital Resume with Video Introduction', 'url' => 'resume-template'],

        // ========= CAREER & SKILL =========
        'career-language-training'  => ['label' => 'Career Language Training', 'url' => 'career-language-training'],
        'career-details'            => ['label' => 'Career Language Training', 'url' => 'career-language-training'],
        
        'skill-development-details' => ['label' => 'Skill Development Courses (Pre-recorded)', 'url' => 'skill-development'],

        // ========= COURSE & TABS =========
        'courses'                   => ['label' => 'Courses', 'url' => 'courses'],
        'course'                    => ['label' => 'Courses', 'url' => 'courses'],
        'all-course-info'           => ['label' => 'All Course Info', 'url' => 'all-course-info'],
        'user-course'               => ['label' => 'All Course Info', 'url' => 'all-course-info'], // parent page

        // ========= INSTRUCTORS / ORGS =========
        'instructors'               => ['label' => 'Instructors', 'url' => 'instructors'],
        'organization'              => ['label' => 'Organizations', 'url' => 'organizations'],

        // ========= COMPANY =========
        'company-dashboard'         => ['label' => 'Company Dashboard', 'url' => 'company-dashboard'],
        'company-edit-profile'      => ['label' => 'Company Profile', 'url' => 'company-dashboard'],

        // ========= TESTS / INTERVIEWS / JOBS =========
        'interview-test'            => ['label' => 'Interviews', 'url' => 'user-interview'],
        'user-interview'            => ['label' => 'Interviews', 'url' => 'user-interview'],
        'test'                      => ['label' => 'Tests'],
        'quiz'                      => ['label' => 'Quizzes'],

        // ========= STATIC PAGES =========
        'about-us'                  => ['label' => 'About Us'],
        'contact-us'                => ['label' => 'Contact Us'],
        'privacy-policy'            => ['label' => 'Privacy Policy'],
        'terms-and-conditions'      => ['label' => 'Terms & Conditions'],
        'book'                      => ['label' => 'Book'],
        'book-category'             => ['label' => 'Book Category'],
        'book-details'              => ['label' => 'Book Details'],

        // ========= USER AREA =========
        'dashboard'                 => ['label' => 'Dashboard', 'url' => 'dashboard'],
        'my-profile'                => ['label' => 'Dashboard', 'url' => 'dashboard'],
        'notifications'             => ['label' => 'Notifications', 'url' => 'notification'],
        'wallet'                    => ['label' => 'Wallet', 'url' => 'wallet'],

        'exam-details'              => [
            'label' => 'Exam Details',
            'url'   => '#',
        ],


        'test-result'               => [
            'label' => 'Test Result',
            'url'   => '#',
        ],

       // ================= Career 360 ===================
    'upcoming-lecture'          => ['label' => 'Personal Tutoring', 'url' => 'upcoming-lecture'],
    'job-application'           => ['label' => 'Job Application & Interview', 'url' => 'job-application'],
    'resume-template'           => ['label' => 'Graphical Digital Resume with Video Introduction', 'url' => 'resume-template'],
    'interview-list'            => ['label' => 'Video Interview Module', 'url' => 'interview-list'],
    'skill-development'         => ['label' => 'Skill Development Courses (Pre-recorded)', 'url' => 'skill-development'],
    'career-language-training'  => ['label' => 'Language Training', 'url' => 'career-language-training'],
 

    // ================= Achieve 360 ===================
    'marks'                     => ['label' => 'Add Marks', 'url' => 'marks'],
    'prerecord-lecture'         => ['label' => 'Online Lecture Delivery (Pre-recorded)', 'url' => 'prerecord-lecture'],
    'language-tranning'         => ['label' => 'Language Training', 'url' => 'language-tranning'],
    'expert-guidance-engine'    => ['label' => 'Expert Guidance Engine', 'url' => 'expert-guidance-engine'],

    // ================= Expert Chat ===================
    
        'ask-expert' =>           ['label' => 'Ask Expert', 'url' => 'ask-expert/jobseeker'],
        'ask-expert/student'   => ['label' => 'Ask Expert', 'url' => 'ask-expert/student'],
        'ask-expert/jobseeker' => ['label' => 'Ask Expert', 'url' => 'ask-expert/jobseeker'],
        'ask-expert/start-chat'=> ['label' => 'Ask Expert', 'url' => 'ask-expert/jobseeker'],
    
    ],


    'no_breadcrumb_paths' => [
        'admin/login',
        'login',
        'register',
        'contact-us',
        'all-jobs',
        'all-jobs/*',
        'blog/*',
        'blog',
        'upcoming-exams-list',
        'question-answer',
        'question-answer/*',
        'upcoming-exams-list/*',
        'exam-details',
        'exam-details/*',
        'cart-view',
        'cart-view/*',
        'checkout',
        'checkout/*',
        'user/invoice',
         'user/invoice/*',
    ],

];
