<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Course;
use App\Models\Wishlist;
use App\Repositories\BookRepository;
use App\Repositories\CourseRepository;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function wishlists(CourseRepository $courseRepository, Request $request): \Illuminate\Contracts\View\View  | \Illuminate\Contracts\View\Factory  | \Illuminate\Http\JsonResponse  | \Illuminate\Http\RedirectResponse  | \Illuminate\Contracts\Foundation\Application
    {
        try {
            $input  = $request->all();
            $userId = auth()->id();

            // 1️⃣ Get wishlist courses (paginated)
            $courses = $courseRepository->activeCourses([
                'wishlist' => 1,
                'user_id'  => $userId,
                'paginate' => 4,
            ], ['category']);

            // 2️⃣ Get purchased course IDs
            $purchasedIds = $courseRepository->activeCoursesIDs([
                'my_course' => 1,
                'user_id'   => $userId,
            ]);

            // 3️⃣ Get all wishlist IDs
            $wishlistIds = $courseRepository->activeCoursesIDs([
                'wishlist' => 1,
                'user_id'  => $userId,
            ]);

            // 4️⃣ Count purchased across all wishlist pages
            $purchasedAcrossWishlist = $wishlistIds
                ->intersect($purchasedIds)
                ->unique()
                ->count();

            // 5️⃣ Remove purchased from current page view
            $courses->setCollection(
                $courses->getCollection()
                    ->reject(fn($course) => $purchasedIds->contains($course->id))
                    ->values()
            );

            // 6️⃣ New total after subtracting purchased
            $filteredTotal = max(0, $courses->total() - $purchasedAcrossWishlist);

            // 7️⃣ Update paginator total via reflection
            $reflection = new \ReflectionClass($courses);
            $property   = $reflection->getProperty('total');
            $property->setAccessible(true);
            $property->setValue($courses, $filteredTotal);

            // 8️⃣ Fix total_results (cap lastItem so it never exceeds total)
            $lastItem = $courses->lastItem() ?? 0;
            $total    = $courses->total();

            if ($lastItem > $total) {
                $lastItem = $total;
            }

            $input['total_results'] = $lastItem;
            $input['total_courses'] = $total;

            // 9️⃣ Return view
            $data = [
                'course_wishlist' => $courses,
            ];

            return view('frontend.profile.wishlist_courses', array_merge($input, $data));

        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );

            if ($request->ajax()) {
                return response()->json(['error' => $e->getMessage()]);
            }

            \Toastr::error($e->getMessage());
            return back();
        }
    }

    protected function ajaxFilter($courses, $input): array
    {
        try {
            $course_view = '';
            foreach ($courses as $key => $course) {
                $vars = [
                    'course' => $course,
                    'key'    => $key,
                ];

                $course_view .= view('frontend.profile.components.wishlist', $vars)->render();
            }
            if (count($courses) == 0) {
                $course_view .= view('frontend.not_found', ['title' => 'courses'])->render();
            }

            return [
                'header'    => view('frontend.profile.components.wishlist_header', $input)->render(),
                'courses'   => $course_view,
                'next_page' => $courses->nextPageUrl(),
            ];
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            return [];
        }
    }

    public function addOrRemoveWishlist(Request $request, CourseRepository $courseRepository, BookRepository $bookRepository): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'id'   => 'required',
            'type' => 'required|in:course,book',
        ]);

        try {
            if ($request->type == 'course') {
                $course = $courseRepository->find($request->id);
                if (! $course) {
                    return response()->json(['error' => __('course_not_found')]);
                }
            } else {
                if (addon_is_activated('book_store')) {
                    return response()->json(['error' => __('addon_not_installed_yet')]);
                }
                $book = $bookRepository->find($request->id);
                if (! $book) {
                    return response()->json(['error' => __('book_not_found')]);
                }
            }
            $wishable_type     = $request->type == 'course' ? Course::class : Book::class;
            $is_wishlist_added = Wishlist::where('user_id', auth()->id())->where('wishable_id', $request->id)->where('wishable_type', $wishable_type)->first();
            if ($is_wishlist_added) {
                $is_wishlist_added->delete();
                $msg    = 'wishlist_removed_successfully';
                $status = 0;
            } else {
                $data                  = $request->all();
                $data['user_id']       = auth()->id();
                $data['wishable_id']   = $request->id;
                $data['wishable_type'] = $wishable_type;

                Wishlist::create($data);
                $msg    = 'wishlist_added_successfully';
                $status = 1;
            }

            return response()->json(['status' => @$status, 'success' => __($msg)]);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}
