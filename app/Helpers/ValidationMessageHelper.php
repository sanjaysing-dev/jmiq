<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\ValidationException;

class ValidationMessageHelper
{
    public static function validate(array $data): array
    {
        // ✅ Validation rules
        $rules = [
            'skills_with_rating'                        => ['nullable', 'array'],
            'skills_with_rating.*.skill'                => ['required'],
            'skills_with_rating.*.rating'               => ['required'],

            'additional_fields.graphic_design'          => ['nullable', 'array'],
            'additional_fields.graphic_design.*.skill'  => ['required'],
            'additional_fields.graphic_design.*.rating' => ['required'],

            'additional_fields.soft_skills'             => ['nullable', 'array'],
            'additional_fields.soft_skills.*.skill'     => ['required'],
            'additional_fields.soft_skills.*.rating'    => ['required'],

            'additional_fields.uiux_design'             => ['nullable', 'array'],
            'additional_fields.uiux_design.*.skill'     => ['required'],
            'additional_fields.uiux_design.*.rating'    => ['required'],
        ];

        // ✅ Custom messages
        $messages = [
            'skills_with_rating.*.skill.required'                  => 'Skills With Rating (:index) - Skill field is required.',
            'skills_with_rating.*.rating.required'                 => 'Skills With Rating (:index) - Rating field is required.',

            'additional_fields.graphic_design.*.skill.required'    => 'Graphic Design (:index) - Skill field is required.',
            'additional_fields.graphic_design.*.rating.required'   => 'Graphic Design (:index) - Rating field is required.',

            'additional_fields.soft_skills.*.skill.required'       => 'Soft Skills (:index) - Skill field is required.',
            'additional_fields.soft_skills.*.rating.required'      => 'Soft Skills (:index) - Rating field is required.',

            'additional_fields.uiux_design.*.skill.required'       => 'UI/UX Design (:index) - Skill field is required.',
            'additional_fields.uiux_design.*.rating.required'      => 'UI/UX Design (:index) - Rating field is required.',
        ];

        // 🔸 Dynamically replace :index
        Validator::replacer('required', function ($message, $attribute) {
            if (preg_match('/\.(\d+)\./', $attribute, $m)) {
                $message = str_replace(':index', $m[1], $message);
            }
            return $message;
        });

        $validator = Validator::make($data, $rules, $messages);

        $validator->after(function ($validator) {
            $originalErrors = $validator->errors()->toArray();
            $newErrors = $originalErrors;

            $sections = [
                'skills_with_rating'               => 'Skills With Rating',
                'additional_fields.graphic_design' => 'Graphic Design',
                'additional_fields.soft_skills'    => 'Soft Skills',
                'additional_fields.uiux_design'    => 'UI/UX Design',
            ];

            // ✅ Merge skill & rating per index
            foreach ($sections as $prefix => $label) {
                $indexes = [];
                foreach (array_keys($originalErrors) as $key) {
                    if (preg_match('/^' . preg_quote($prefix, '/') . '\.(\d+)\.(skill|rating)$/', $key, $m)) {
                        $i = $m[1];
                        $field = $m[2];
                        $indexes[$i][$field] = true;
                    }
                }

                foreach ($indexes as $i => $set) {
                    if (!empty($set['skill']) && !empty($set['rating'])) {
                        $mergedMessage = "$label ($i) - Skill & Rating field is required.";
                        $newErrors["$prefix.$i.skill"] = [$mergedMessage];
                        $newErrors["$prefix.$i.rating"] = [$mergedMessage];
                    }
                }
            }

            // ✅ Group same messages & combine indexes
            $messageGroups = [];
            foreach ($newErrors as $field => $messages) {
                foreach ($messages as $message) {
                    if (preg_match('/^(.*)\((\d+)\)(.*)$/', $message, $m)) {
                        $label = trim($m[1]);
                        $index = $m[2];
                        $rest = trim($m[3]);
                        $groupKey = $label . $rest;
                        $messageGroups[$groupKey]['label'] = $label;
                        $messageGroups[$groupKey]['rest'] = $rest;
                        $messageGroups[$groupKey]['indexes'][] = $index;
                    } else {
                        $messageGroups[$message]['label'] = '';
                        $messageGroups[$message]['rest'] = $message;
                        $messageGroups[$message]['indexes'] = [];
                    }
                }
            }

            $finalMessages = [];
            foreach ($messageGroups as $group) {
                if (!empty($group['indexes'])) {
                    $uniqueIndexes = array_unique($group['indexes']);
                    sort($uniqueIndexes);
                    $finalMessages[] = "{$group['label']}(" . implode(',', $uniqueIndexes) . ") {$group['rest']}";
                } else {
                    $finalMessages[] = $group['rest'];
                }
            }

            // 🧠 Replace the validator's message bag (for frontend field highlight)
            $ref = new \ReflectionClass($validator);
            $prop = $ref->getProperty('messages');
            $prop->setAccessible(true);
            $prop->setValue($validator, new MessageBag($newErrors));

            // ✅ Throw ValidationException with custom response
            $exception = ValidationException::withMessages($newErrors);
            $exception->status = 422;
            $exception->response = response()->json([
                'message' => implode("\n", $finalMessages),
                'errors'  => $newErrors
            ], 422);

            throw $exception;
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
