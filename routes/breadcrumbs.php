<?php

use App\Models\Resume;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as Trail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Models\Course;
use App\Models\Test;

/*
|--------------------------------------------------------------------------
| UNIVERSAL, AUTO-HEALING BREADCRUMB SYSTEM
|--------------------------------------------------------------------------
| Works on all pages:
| - Dashboard-aware
| - Reads config mappings
| - Auto-builds correct URLs
| - Ignores AJAX/API
|--------------------------------------------------------------------------
*/



Breadcrumbs::for('assigned-test', function (Trail $trail, $id = null) {
    $trail->push('Home', route('home'));
     $trail->push('Dashboard',  route('my-profile'));
    $source = request()->get('source');

    $label = match ($source) {
        'career'  => 'Monthly Online Employability Test',
        'achieve' => 'Quarterly Academic Assessment Tests',
        default   => 'Assigned Test',
    };

    $trail->push($label, route('assigned-test', ['id' => $id, 'source' => $source]));
});

Breadcrumbs::for('all-jobs.show', function (Trail $trail, $jobId = null) {
    $trail->push('Home', route('home'));
    $previousUrl  = url()->previous();
    $dashboardUrl = route('my-profile');

    if (str_contains($previousUrl, trim($dashboardUrl, '/'))) {
        $trail->push('Dashboard', $dashboardUrl);
    }
    $trail->push('All Jobs', url('all-jobs')); 
});

Breadcrumbs::for('achieve.student.history', function (Trail $trail, $jobId = null) {
    $trail->push('Home', route('home'));
    $trail->push('Dashboard',  route('graphic-report-card'));
    $trail->push('Career Target', url('achieve.student.history')); 
});

Breadcrumbs::for('achieve.student.view', function (Trail $trail, $jobId = null) {
    $trail->push('Home', route('home'));
    $trail->push('Dashboard',  route('graphic-report-card'));
    $trail->push('Career Target', url('achieve-student/history'));
    $trail->push('Data View', url('achieve.student.view')); 
});

Breadcrumbs::for('achieve.student.form', function (Trail $trail, $jobId = null) {
    $trail->push('Home', route('home'));
     $trail->push('Dashboard',  route('graphic-report-card'));
       $trail->push('Career Target', url('achieve-student/history'));
    $trail->push('Student Add Form', url('achieve.student.form')); 
});

Breadcrumbs::for('frontend.tests.start', function (Trail $trail, $student, $test,$monthYear) {
    $trail->push('Home', route('home'));
    $trail->push('Dashboard', route('graphic-report-card'));
    $trail->push('Monthly Test', url('monthly-test'));
    $trail->push('Start Test', route('frontend.tests.start', [$student, $test,$monthYear]));
});


Breadcrumbs::for('test.results.history', function (Trail $trail) {
    $trail->push('Home', route('home'));
    $trail->push('Dashboard', route('graphic-report-card'));
    $trail->push('Test Results History', route('test.results.history'));
});


Breadcrumbs::for('test.results.view', function (Trail $trail, $month_year) {
    $trail->push('Home', route('home'));
    $trail->push('Dashboard', route('graphic-report-card'));
    $trail->push('Test Results History', route('test.results.history'));
    $trail->push('View Results - ' . $month_year);
});


Breadcrumbs::for('ask-expert.jobseeker', function (Trail $trail) {
    $trail->push('Home', route('home'));

    $previousUrl  = url()->previous();
    $dashboardUrl = route('my-profile');

    if (str_contains($previousUrl, trim($dashboardUrl, '/'))) {
        $trail->push('Dashboard', $dashboardUrl);
    }

    $trail->push('Ask Expert', url('ask-expert/jobseeker'));
});

Breadcrumbs::for('ask-expert.student', function (Trail $trail) {
    $trail->push('Home', route('home'));
    $previousUrl  = url()->previous();
    $dashboardUrl = route('my-profile');

    if (str_contains($previousUrl, trim($dashboardUrl, '/'))) {
        
        $trail->push('Dashboard', $dashboardUrl);
    }else{
     $source = request()->get('dashboard');
    if ($source) {
    $trail->push('Dashboard', route('graphic-report-card'));   
    }
    }
    $trail->push('Ask Expert', url('ask-expert/student')); // ✅ clickable link
});

Breadcrumbs::for('lecture.watch', function (Trail $trail, $id = null) {
    $trail->push('Home', route('home'));
    $previousUrl  = url()->previous();
    $dashboardUrl = route('my-profile');

    if (str_contains($previousUrl, trim($dashboardUrl, '/'))) {
        $trail->push('Dashboard', $dashboardUrl);
    }
    $trail->push('Online Lecture Delivery (Pre-recorded)', url('prerecord-lecture'));

    if ($id) {
        $lecture      = \App\Models\PreRecordedLecture::find($id);
        $lectureTitle = $lecture ? $lecture->title : 'Lecture Details';
        $trail->push($lectureTitle);
    }
});

Breadcrumbs::for('tranning.watch', function (Trail $trail, $id = null) {
    $trail->push('Home', route('home'));
    $previousUrl  = url()->previous();
    $dashboardUrl = route('my-profile');

    if (str_contains($previousUrl, trim($dashboardUrl, '/'))) {
        $trail->push('Dashboard', $dashboardUrl);
    }
    $trail->push('Language Training', url('language-tranning'));

    if ($id) {
        $lecture      = \App\Models\PreRecordedTranning::find($id);
        $lectureTitle = $lecture ? $lecture->title : 'Lecture Details';
        $trail->push($lectureTitle);
    }
});

Breadcrumbs::for('my-course', function (Trail $trail, $slug) {
    $trail->push('Home', route('home'));

    $previousUrl = url()->previous();
    $dashboardUrl = route('my-profile');
    if (str_contains($previousUrl, trim($dashboardUrl, '/'))) {
        $trail->push('Dashboard', $dashboardUrl);
    }

    $course = Course::where('slug', $slug)->first();

    $courseName = $course ? $course->title : 'Course';
    $trail->push('Course Name (' . $courseName . ')', route('my-course', $slug));
});

Breadcrumbs::for('lesson.details', function (Trail $trail, $courseSlug, $lessonSlug) {
    $trail->push('Home', route('home'));
    $trail->push('Dashboard', route('my-profile'));
    $course = Course::where('slug', $courseSlug)->first();
    $courseTitle = $course ? $course->title : ucfirst(str_replace('-', ' ', $courseSlug));
    $trail->push($courseTitle, route('course.details', $courseSlug));
});

Breadcrumbs::for('test.result', function (Trail $trail, $testId) {
    $trail->push('Home', route('home'));
    $trail->push('Dashboard', route('my-profile'));
    // ✅ Try to get source from query first
    $source = request()->get('source');

    // ✅ If source not provided, detect from database
    if (!$source) {
        $test = \App\Models\Test::find($testId);
        if ($test && isset($test->course_id)) {
            $course = \App\Models\Course::find($test->course_id);
            if ($course && str_contains(strtolower($course->title), 'career')) {
                $source = 'career';
            } elseif ($course && str_contains(strtolower($course->title), 'achieve')) {
                $source = 'achieve';
            }
        }
    }

    // ✅ Determine breadcrumb label dynamically
    $testLabel = match ($source) {
        'career'  => 'Monthly Online Employability Test',
        'achieve' => 'Quarterly Academic Assessment Tests',
        default   => 'Assigned Test',
    };

    // ✅ Add “parent” breadcrumb
    $trail->push($testLabel, route('assigned-test', ['id' => $test->course_id ?? '', 'source' => $source]));

    // ✅ Add final breadcrumb
    $trail->push('Test Result');
});


Breadcrumbs::for('test.startsection', function (Trail $trail, $testId, $sectionId = null) {
    $trail->push('Home', route('home'));
    $previousUrl = url()->previous();
    $dashboardUrl = route('my-profile');
    if (str_contains($previousUrl, trim($dashboardUrl, '/'))) {
        $trail->push('Dashboard', $dashboardUrl);
    }

    // ✅ Step 1: Read ?source= from URL
    $source = request()->get('source');

    // ✅ Step 2: Try to detect from DB if not in query
    if (!$source) {
        $test = Test::find($testId);
        if ($test && $test->course_id) {
            $course = Course::find($test->course_id);
            if ($course && str_contains(strtolower($course->title), 'career')) {
                $source = 'career';
            } elseif ($course && str_contains(strtolower($course->title), 'achieve')) {
                $source = 'achieve';
            }
        }
    }

    $parentLabel = match ($source) {
        'career'  => 'Monthly Online Employability Test',
        'achieve' => 'Quarterly Academic Assessment Tests',
        default   => null,
    };

    if ($parentLabel) {
        $trail->push($parentLabel, route('assigned-test', ['id' => $test->course_id ?? '', 'source' => $source]));
    }

    $trail->push('Assigned Test', route('assigned-test', ['id' => $test->course_id ?? '', 'source' => $source]));
   
});

$breadcrumbRoutes = [
     'monthly-test'              => 'Monthly Test',
    'expert-advice'             => 'Expert Advice',
    'digital-report-card-final' => 'Latest Monthly Digital Report Card',
    'mathematical-ability'      => 'Mathematical Ability',
    'language-mastery'          => 'Language Mastery',
    'problem-solving-ability'   => 'Problem Solving Ability',
    'iqlevel'                   => 'IQ Level',
    'future-ready'              => 'Future Ready',
    'global-rank'               => 'Global Rank',
];

/**
 * Loop to create breadcrumbs dynamically
 */
foreach ($breadcrumbRoutes as $route => $label) {
    Breadcrumbs::for($route, function (Trail $trail) use ($route, $label) {
           $trail->push('Home', route('home'));
           $trail->push('Dashboard', route('graphic-report-card'));
          $trail->push($label, route($route));
    });
}

Breadcrumbs::for('graphic-report', function (Trail $trail) {
    $trail->push('Home', route('home'));
    $source = request()->get('dashboard');

    if ($source) {
    $trail->push('Dashboard', route('graphic-report-card'));   
    }else{
     $trail->push('Dashboard', route('my-profile'));   
    }
     $trail->push('Classes Report', ''); 
});


Breadcrumbs::for('fallback', function (Trail $trail) {
    // Skip for AJAX / JSON
    if (request()->ajax() || request()->wantsJson()) {
        return;
    }

    // Always start with Home
    $trail->push('Home', route('home'));

    // Track dashboard context across pages
    $previous = url()->previous();
    $current  = Route::current();

    $cameFromDashboard = Str::contains($previous, ['dashboard', 'my-profile'])
        || ($current && Str::contains($current->getName() ?? '', ['dashboard', 'profile']));

    if ($cameFromDashboard) {
        Session::put('breadcrumb_from_dashboard', true);
    }

    if (request()->is('/') || request()->is('home')) {
        Session::forget('breadcrumb_from_dashboard');
    }

 
    if (Session::get('breadcrumb_from_dashboard')) {
        $trail->push('Dashboard', route('my-profile'));
    }

    $skipSegments = ['user', 'invoice', 'ajaxs', 'api'];
    // Process URL path
    $path = trim(request()->path(), '/');
    if ($path === '' || $path === 'dashboard') {
        return;
    }

    $segments = explode('/', $path);
    $url      = url('/');
    $mappings = config('breadcrumbs.segment_mappings', []);

    foreach ($segments as $index => $segment) {
        if ($segment === '' || in_array($segment, config('app.locales', []))) {
            continue;
        }

        if (in_array($segment, $skipSegments)) {
            continue;
        }

        if (is_numeric($segment)) {
            continue;
        }

        $url .= '/' . $segment;
        $title = ucwords(str_replace(['-', '_'], ' ', $segment));

        if (Str::startsWith($segment, 'template')) {
            $template = Resume::where('type', $segment)->first();
            if ($template) {
                $title = ucfirst($template->name);
            }
        }

        // If mapped, use mapping data
        if (isset($mappings[$segment])) {
            $map   = $mappings[$segment];
            $title = $map['label'] ?? $title;
            $link  = isset($map['url']) ? url($map['url']) : $url;
        } else {
            $link = $url;
        }

        // Don’t make final segment clickable
        if ($index === array_key_last($segments)) {

            $customLabel = null;

            if (isset($mappings[$segment])) {
                $customLabel = $mappings[$segment]['label'];
            }

            if (! $customLabel) {
                $slugTitle = getTitleFromSlug($segment);
                if ($slugTitle) {
                    $customLabel = $slugTitle;
                }
            }

            $trail->push($customLabel ?? $title);

        } else {
            $trail->push($title, $link);

        }
    }
});