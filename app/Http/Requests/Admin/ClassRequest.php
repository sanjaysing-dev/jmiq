<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class ClassRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'class_id'          => 'required|integer',
            'subject_id'        => 'required|integer',
            'topic_title'       => 'required|string|max:255',
            'topic_description' => 'required|string',
            'topic_duration'    => 'required|numeric|min:1',
            'topic_tags'        => 'required|array|min:1',
            'topic_image'       => 'required|bail|image|mimes:jpeg,jpg,png,webp|max:5120',
            'price_inr'         => 'required|numeric|min:0',
            'price_usd'         => 'required|numeric|min:0',
            'booking_slots'     => 'required|array|min:1',
            'booking_slots.*.from' => 'required|date_format:H:i',
            'booking_slots.*.to'   => 'required|date_format:H:i|after:booking_slots.*.from',
        ];
    }


        public function withValidator($validator) 
        {
            $validator->after(function ($validator) {
                $data = $this->all();

                if (!isset($data['booking_slots'], $data['topic_duration'])) {
                    return;
                }

                $topicDuration = (int) $data['topic_duration'];
                $baseDate = now()->format('Y-m-d');

                foreach ($data['booking_slots'] as $index => $slot) {
                    if (!isset($slot['from'], $slot['to'])) {
                        continue;
                    }

                    try {
                        $from = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $baseDate . ' ' . $slot['from']);
                        $to   = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $baseDate . ' ' . $slot['to']);

                        if ($to->lessThanOrEqualTo($from)) {
                            $validator->errors()->add(
                                "booking_slots.$index.to",
                                "Slot " . ($index + 1) . " end time must be greater than start time."
                            );
                            continue;
                        }

                        $diffMinutes = $from->diffInMinutes($to);

                        if ($diffMinutes !== $topicDuration) {
                            $validator->errors()->add(
                                "booking_slots.$index.to",
                                "Slot " . ($index + 1) . " duration must be exactly {$topicDuration} minutes."
                            );
                        }

                    } catch (\Exception $e) {
                        $validator->errors()->add(
                            "booking_slots.$index.to",
                            "Invalid time format for slot " . ($index + 1)
                        );
                    }
                }
            });
        }



}
