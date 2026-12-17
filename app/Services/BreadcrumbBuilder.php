<?php

namespace App\Services;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class BreadcrumbBuilder
{
    public static function make(): array
    {
        $breadcrumbs = [];

        // Always start with Home
        $breadcrumbs[] = [
            'label' => 'Home',
            'url' => route('home'),
        ];

        $currentRoute = Route::current();
        if (!$currentRoute) {
            return $breadcrumbs;
        }

        $routeName = $currentRoute->getName();
        $params = $currentRoute->parameters();
        $path = request()->path(); // e.g. "skill-development-details/new"

        // detect if user came from dashboard recently (session history)
        $previousUrl = url()->previous();
        $cameFromDashboard = Str::contains($previousUrl, 'dashboard') || Str::contains($previousUrl, 'my-profile');

        if ($cameFromDashboard) {
            $breadcrumbs[] = [
                'label' => 'Dashboard',
                'url' => route('my-profile'),
            ];
        }

        // Split URL path into segments
        $segments = explode('/', $path);
        $link = '';

        foreach ($segments as $i => $segment) {
            $link .= '/' . $segment;
            $isLast = ($i === array_key_last($segments));

            // Create a human-friendly label
            $label = ucwords(str_replace(['-', '_'], ' ', $segment));

            if (!$isLast) {
                $breadcrumbs[] = [
                    'label' => $label,
                    'url' => url($link),
                ];
            } else {
                $breadcrumbs[] = [
                    'label' => $label,
                    'url' => null, // current page not clickable
                ];
            }
        }

        return $breadcrumbs;
    }
}
