@php
use Illuminate\Support\Str;

$patterns = ['course/*','courses','courses/*','cart-view','cart-view*/','checkout','checkout/*','user/invoice','user/invoice/*','category/*','page/contact','page/contact/*','upcoming-exams-list',
    'upcoming-exams-list/*',
    'blog',
    'blog/*',
    'question-answer',
    'question-answer/*',
    'exam-details/',
    'exam-details/*',
    ];

$headerMenu = headerFooterMenu('header_menu', app()->getLocale());
if (is_array($headerMenu)) {
    foreach ($headerMenu as $m) {
        if (isset($m['url'])) {
            try {
                $mu = url($m['url']);
            } catch (\Throwable $e) {
                $mu = $m['url'];
            }
            $mp = ltrim(parse_url($mu, PHP_URL_PATH) ?: '', '/');
            if ($mp !== '') {
                $patterns[] = $mp;
                $patterns[] = $mp . '/*';
            }
        }
        if (count($m) > 3) {
            foreach (array_slice($m, 3) as $sm) {
                if (isset($sm['url'])) {
                    try {
                        $su = url($sm['url']);
                    } catch (\Throwable $e) {
                        $su = $sm['url'];
                    }
                    $sp = ltrim(parse_url($su, PHP_URL_PATH) ?: '', '/');
                    if ($sp !== '') {
                        $patterns[] = $sp;
                        $patterns[] = $sp . '/*';
                    }
                }
            }
        }
    }
}

if (! isset($columns) || ! $columns) {
    if (isset($categories) && $categories instanceof \Illuminate\Support\Collection && $categories->isNotEmpty()) {
        $cats = $categories;
    } else {
        try {
            $cats = \App\Models\Category::where('parent_id', 1)->get();
        } catch (\Throwable $e) {
            $cats = collect();
        }
    }
    $maxCategoriesPerColumn = 5;
    $columns = $cats->chunk($maxCategoriesPerColumn);
    if ($columns->count() > 4) {
        $columns = $columns->chunk(ceil($columns->count() / 4));
        $columns = $columns->flatten(1);
    }
}

foreach ($columns as $columnSet) {
    foreach ($columnSet as $category) {
        $slug = data_get($category, 'slug');
        if ($slug) {
            $patterns[] = 'category/' . $slug;
            $patterns[] = 'category/' . $slug . '/*';
        }
    }
}

$patterns = array_values(array_unique($patterns));
$currentPath = ltrim(parse_url(url()->current(), PHP_URL_PATH) ?: '', '/');
$isSectionHeader = false;

foreach ($patterns as $pat) {
    $check = ltrim($pat, '/');
    if ($check === '') {
        continue;
    }
    if (Str::contains($check, '*')) {
        if (request()->is($check)) {
            $isSectionHeader = true;
            break;
        }
    } else {
        if ($currentPath === $check || request()->is($check)) {
            $isSectionHeader = true;
            break;
        }
    }
}

if (! $isSectionHeader && request()->route()) {
    $rname = request()->route()->getName() ?? '';
    if (in_array($rname, ['course.details','category.courses'], true)) {
        $isSectionHeader = true;
    }
}
@endphp

@extends('frontend.layouts.base')
@section('base.content')
@if($isSectionHeader)
    @includeIf('frontend.layouts.header.' . ($section['header'] ?? 'section'))
@else
    @if(auth()->check() && auth()->user()->education === 'jobseeker')
        @includeIf('frontend.layouts.header.headerjobseeker')
    @elseif(auth()->check() && auth()->user()->email === 'shivanshi@mailinator.com')
        @includeIf('frontend.layouts.header.headerstudent')
    @else
        @includeIf('frontend.layouts.header.' . ($section['header'] ?? 'section'))
    @endif
@endif
@if(auth()->check() 
    && auth()->user()->role_id == 3
    && !Route::is('test.startsection') 
    && !Route::is('test.section.break')
)
    @include('components.breadcrumbs')
@endif

@yield('content')
@include('frontend.homePage.cta')
@include('frontend.layouts.footer')
@endsection
