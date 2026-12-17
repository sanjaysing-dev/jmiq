<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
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
            'title'           => 'required',
            'category_id'     => 'required',
            'language_id'     => 'required',
            'level_id'        => 'required',
            // 'organization_id' => 'required', 
            // 'instructor_ids'  => 'required',
            'duration'        => 'required',
            'price'           => 'required_if:payment_type,one_time',
            'coursePriceusd'  => 'required_if:payment_type,one_time',
            'discount_type'   => 'required_with:is_discountable',
            'discount'        => 'required_with:is_discountable',
            'discount_period' => 'required_with:is_discountable',
            'renew_after'     => 'required_with:is_renewable',
            'meta_image'      => 'nullable|integer',
            'addskill'        => 'required',
            'level'           => 'required',
            'flexible_schedule_content'=> 'required',
            'build_toward_content'=> 'required',
            'payment_type'    => 'required_without:is_free|in:one_time,subscription',
        ];

        if (! $this->isMethod('post')) {
           
        }
       if ($this->isMethod('post')) {
    $rules['video'] = 'required_if:video_source,upload|max:5120';
    $rules['video_file'] = 'required|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo|max:5120';
    $rules['image_icon'] = 'required|image';
}


        return $rules;
    }
}
