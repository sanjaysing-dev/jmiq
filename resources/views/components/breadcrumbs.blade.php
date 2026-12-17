
<style>
/* Breadcrumb wrapper styling */
.breadcrumb-wrapper {
    background: #f8f9fa; /* Light neutral background */
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    font-size: 0.95rem;
    margin-bottom: 1rem;
}

/* Breadcrumb list (Laravel Breadcrumbs usually renders as <ol> or <ul>) */
.breadcrumb {
    display: flex;
    flex-wrap: wrap;
    list-style: none;
    margin: 0;
    padding: 0;
}

/* Breadcrumb items */
.breadcrumb li {
    display: flex;
    align-items: center;
}

/* Links inside breadcrumbs */
.breadcrumb li a {
    color: #007bff;
    text-decoration: none;
    transition: color 0.2s ease;
}

.breadcrumb li a:hover {
    color: #0056b3;
    text-decoration: underline;
}

/* Separator (usually “/”) */
.breadcrumb li + li::before {
    content: "/";
    padding: 0 0.5rem;
    color: #adb5bd;
}

/* Active (last) breadcrumb */
.breadcrumb li.active {
    font-weight: 500;
}
/*  */
.view-tutorials-link {
  color: #0d6efd;
  text-decoration: none;
  font-weight: 400;
  margin-right: 5px;
  position: relative;
  top: -25px; 
  transition: color 0.2s ease;
  float:right;
}

.view-tutorials-link:hover {
  color: #0a58ca;
}

/* Optional: match dark mode or custom page themes */
@media (prefers-color-scheme: dark) {
    .breadcrumb-wrapper {
    }
    .breadcrumb li,
    .breadcrumb li a {
        color: #cfcfcf;
    }
    .breadcrumb li.active {
        color: #fff;
    }
}
</style>


@php
    $skipPaths = config('breadcrumbs.no_breadcrumb_paths', []);
    $hideBreadcrumb = false;

    foreach ($skipPaths as $pattern) {
        if (request()->is($pattern)) {
            $hideBreadcrumb = true;
            break;
        }
    }

    // ✅ Detect current route name
    $currentRoute = optional(\Route::current())->getName();
@endphp

@php
    $currentUrl = url()->current();
    $education = auth()->user()->education ?? null;

    $showTutorialLink = in_array($currentUrl, [url('/dashboard'), url('/company/dashboard')]);
    
    $tutorialId = match ($education) {
        'jobseeker' => 'startTutorialJobseeker',
        'student' => 'startTutorialStudent',
        'company' => 'startTutorialCompany',
        default => 'startTutorial', 
    };
@endphp


@php
    if (Auth::check()) {
        $role = Auth::user()->education ?? null;

        if ($role === 'student') {
            config(['breadcrumbs.segment_mappings.ask-expert.url' => 'ask-expert/student']);
        } elseif ($role === 'jobseeker') {
            config(['breadcrumbs.segment_mappings.ask-expert.url' => 'ask-expert/jobseeker']);
        }
    }
@endphp


@if (!$hideBreadcrumb && !request()->ajax())
    <nav aria-label="breadcrumb" class="breadcrumb-wrapper">
        @if ($currentRoute && \Diglactic\Breadcrumbs\Breadcrumbs::exists($currentRoute))
    
            {{ \Diglactic\Breadcrumbs\Breadcrumbs::render($currentRoute, ...array_values(request()->route()->parameters())) }}
        @elseif (\Diglactic\Breadcrumbs\Breadcrumbs::exists('fallback'))
            {{ \Diglactic\Breadcrumbs\Breadcrumbs::render('fallback') }}
        @endif

          @if ($showTutorialLink)
            <a href="javascript:void(0)" id="{{ $tutorialId }}" class="view-tutorials-link">
                <strong>View Tutorials</strong>
            </a>
        @endif
    </nav>
@endif