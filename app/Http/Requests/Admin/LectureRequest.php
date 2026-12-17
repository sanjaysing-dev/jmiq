<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LectureRequest extends FormRequest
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
        'course_id'         => 'required',
        'title'             => 'required|string|max:255',
        'datetime'          => 'required|date',
        'price_inr'          => 'required|numeric|min:0',
        'price_usd'          => 'required|numeric|min:0',
        'meeting_method'    => 'required|string|in:zoom,google_meet,jitsi,team,microsoft_team',
        'meeting_link'      => 'nullable|url',
        'meeting_id'        => 'nullable|string|max:255',
        'meeting_password'  => 'nullable|string|max:255',
        'description'       => 'nullable|string',
        ];

        return $rules;
    }
}
