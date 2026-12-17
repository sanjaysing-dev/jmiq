<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpcomingExamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'title'            => 'required',
            'tagline'          => 'required',
            'test_date'        => 'required',
            'country'          => 'required',
            'exam_category_id' => 'required',
            'overview'         => 'required',
            'how_to_prepare'   => 'required',
            'important_dates'  => 'required',
            'important_links'  => 'required',
            'image_media_id'   => 'required',
            

        ];

        return $rules;
    }
}
