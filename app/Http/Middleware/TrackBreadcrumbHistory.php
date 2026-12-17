<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TrackBreadcrumbHistory
{
    public function handle(Request $request, Closure $next)
    {
        // Skip JSON, AJAX, specific route patterns, or static file requests
        if (
            $request->expectsJson() ||
            $request->ajax() ||
            $request->is('api/*') ||
            $request->is('training/check-invite') ||
            $request->is('server-all-time') ||
            $request->is('training/check-invite/career') ||
            $this->isStaticFile($request->path()) // <-- ignore css/js/images
        ) {
            return $next($request);
        }

        $breadcrumbs = session()->get('breadcrumbs', []);

        $currentUrl = $request->fullUrl();
        $currentLabel = $this->generateLabel($request);

        // Avoid adding same URL repeatedly (like on refresh)
        if (!end($breadcrumbs) || end($breadcrumbs)['url'] !== $currentUrl) {
            $breadcrumbs[] = [
                'label' => $currentLabel,
                'url'   => $currentUrl,
            ];
        }

        // Limit breadcrumb history to last 5 pages
        $breadcrumbs = array_slice($breadcrumbs, -5);

        session(['breadcrumbs' => $breadcrumbs]);

        return $next($request);
    }

    protected function generateLabel(Request $request)
    {
        $routeName = $request->route()?->getName();

        if ($routeName) {
            return ucfirst(str_replace('.', ' ', $routeName));
        }

        $path = $request->path();
        $segments = explode('/', $path);

        // Get last segment and remove file extension if present
        $lastSegment = end($segments);
        $cleanSegment = preg_replace('/\.[^.\s]{2,5}$/', '', $lastSegment);

        return ucfirst(str_replace('-', ' ', $cleanSegment));
    }

    protected function isStaticFile($path)
    {
        // Ignore files ending with common static extensions
        $extensions = ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'webp', 'ico', 'map'];

        foreach ($extensions as $ext) {
            if (str_ends_with($path, '.' . $ext)) {
                return true;
            }
        }

        return false;
    }
}