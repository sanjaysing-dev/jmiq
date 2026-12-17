<?php
namespace App\Repositories;

use App\Models\UpcomingExam;
use App\Traits\ApiReturnFormatTrait;
use App\Traits\ImageTrait;
use Illuminate\Support\Str;
use App\Models\ExamFaq;
class UpcomingExamRepository
{
    use ApiReturnFormatTrait;
    use ImageTrait;

    public function all()
    {
        return UpcomingExam::orderByDesc('id')->paginate(setting('paginate'));
    }

    public function store($request)
    {
        if (arrayCheck('image_media_id', $request)) {
            $request['image'] = $this->getImageWithRecommendedSize($request['image_media_id'], '402', '248', true);
        }

        if (! arrayCheck('title', $request)) {
            $request['title'] = $request['title'];
        }

        $request['seo_title'] = Str::slug($request['title']);

        if (! arrayCheck('tagline', $request)) {
            $request['tagline'] = $request['tagline'];
        }
        if (! arrayCheck('test_date', $request)) {
            $request['test_date'] = $request['test_date'];
        }

        if (! arrayCheck('country', $request)) {
            $request['country'] = (int) $request['country'];
        }

        if (! arrayCheck('exam_category_id', $request)) {
            $request['exam_category_id'] = (int) $request['exam_category_id'];
        }
        if (! arrayCheck('overview', $request)) {
            $request['overview'] = $request['overview'];
        }
        if (! arrayCheck('how_to_prepare', $request)) {
            $request['how_to_prepare'] = $request['how_to_prepare'];
        }
        if (! arrayCheck('important_dates', $request)) {
            $request['important_dates'] = $request['important_dates'];
        }
        if (! arrayCheck('important_links', $request)) {
            $request['important_links '] = $request['important_links'];
        }

        if (! arrayCheck('meta_title', $request)) {
            $request['meta_title'] = $request['meta_title'];
        }

        if (! arrayCheck('meta_keywords',$request)) {
            $request['meta_keywords'] = Str::slug($request['title']);
        }

        if (! arrayCheck('meta_description', $request)) {
            $request['meta_description'] = arrayCheck('short_description', $request) ? $request['short_description'] : $request['title'];
        }

        if (arrayCheck('meta_image', $request)) {
            $request['meta_image'] = $this->getImageWithRecommendedSize($request['meta_image'], '1200', '630', true);
        } else {
            $request['meta_image'] = getArrayValue('image', $request);
        }
  
       $questions = $request['question'] ?? [];
        $answers   = $request['answer'] ?? [];

        $course = UpcomingExam::create($request);
         $examId=$course->id;
          foreach ($questions as $index => $question) {
        $answer = $answers[$index] ?? null;

        // Skip empty or null values
        if (empty($question) || empty(strip_tags($answer))) {
            continue;
        }

        ExamFaq::create([
            'exam_id' => $examId,
            'question' => $question,
            'answer'   => $answer,
        ]);
    }

        return $course;
    }

    public function update($request, $id)
    {

        $course = UpcomingExam::findOrfail($id);
        if (arrayCheck('image_media_id', $request)) {
            $request['image'] = $this->getImageWithRecommendedSize($request['image_media_id'], '402', '248', true);
        }

        if (! arrayCheck('title', $request)) {
            $request['title'] = $request['title'];
        }

        $request['seo_title'] = Str::slug($request['title']);

        if (! arrayCheck('tagline', $request)) {
            $request['tagline'] = $request['tagline'];
        }
        if (! arrayCheck('test_date', $request)) {
            $request['test_date'] = $request['test_date'];
        }

        if (! arrayCheck('country', $request)) {
            $request['country'] = (int) $request['country'];
        }

        if (! arrayCheck('exam_category_id', $request)) {
            $request['exam_category_id'] = (int) $request['exam_category_id'];
        }
        if (! arrayCheck('overview', $request)) {
            $request['overview'] = $request['overview'];
        }
        if (! arrayCheck('how_to_prepare', $request)) {
            $request['how_to_prepare'] = $request['how_to_prepare'];
        }
        if (! arrayCheck('important_dates', $request)) {
            $request['important_dates'] = $request['important_dates'];
        }
        if (! arrayCheck('important_links', $request)) {
            $request['important_links '] = $request['important_links'];
        }

        if (! arrayCheck('meta_title', $request)) {
            $request['meta_title'] = $request['meta_title'];
        }

        if (! arrayCheck('meta_keywords', $request)) {
            $request['meta_keywords'] = $request['meta_keywords'];
        }

        if (! arrayCheck('meta_description', $request)) {
            $request['meta_description'] = arrayCheck('short_description', $request) ? $request['short_description'] : $request['title'];
        }

        if (arrayCheck('meta_image', $request)) {
            $request['meta_image'] = $this->getImageWithRecommendedSize($request['meta_image'], '1200', '630', true);
        } else {
            $request['meta_image'] = getArrayValue('image', $request);
        }
        $course->update($request);

        return $course;
    }

    public function find($id)
    {
        return UpcomingExam::find($id);
    }

    public function destroy($id)
    {
        $course = UpcomingExam::findOrfail($id);
        return $course->delete($id);
    }

}
