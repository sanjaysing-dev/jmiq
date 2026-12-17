<?php
namespace App\Repositories;

use App\Models\Lecture;
use App\Traits\ImageTrait;
use Carbon\Carbon;

class LectureRepository
{
    use ImageTrait;

    public function all()
    {
        return Lecture::orderByDesc('id')->paginate(setting('pagination'));
    }

    public function store($request)
    {

        if (! arrayCheck('title', $request)) {
            $request['title'] = $request['title'];
        }
         if (arrayCheck('datetime', $request)) {
            $scheduledAt             = Carbon::parse($request['datetime'], config('app.timezone'));
            $request['scheduled_at'] = $scheduledAt->format('Y-m-d H:i:s');
        }
        if (! arrayCheck('course_id', $request)) {
            $request['course_id'] = $request['course_id'];
        }
        if (! arrayCheck('meeting_method', $request)) {
            $request['meeting_method'] = $request['meeting_method'];
        }
        if (! arrayCheck('meeting_id', $request)) {
            $request['meeting_id'] = $request['meeting_id'];
        }
        if (! arrayCheck('meeting_password', $request)) {
            $request['meeting_password'] = $request['meeting_password'];
        }
        if (! arrayCheck('description', $request)) {
            $request['description'] = $request['description'];
        }
        if (! arrayCheck('meeting_link', $request)) {
            $request['meeting_link'] = $request['meeting_link'];
        }

        $category = Lecture::create($request);

        return $category;
    }

    public function find($id)
    {
        return Lecture::find($id);
    }

    public function update($request, $id)
    {
        $category = Lecture::findOrfail($id);

      
       
        if (! arrayCheck('title', $request)) {
            $request['title'] = $request['title'];
        }
         if (arrayCheck('datetime', $request)) {
            $scheduledAt             = Carbon::parse($request['datetime'], config('app.timezone'));
            $request['scheduled_at'] = $scheduledAt->format('Y-m-d H:i:s');
        }
        if (! arrayCheck('course_id', $request)) {
            $request['course_id'] = $request['course_id'];
        }
        if (! arrayCheck('meeting_method', $request)) {
            $request['meeting_method'] = $request['meeting_method'];
        }
        if (! arrayCheck('meeting_id', $request)) {
            $request['meeting_id'] = $request['meeting_id'];
        }
        if (! arrayCheck('meeting_password', $request)) {
            $request['meeting_password'] = $request['meeting_password'];
        }
        if (! arrayCheck('description', $request)) {
            $request['description'] = $request['description'];
        }
        if (! arrayCheck('meeting_link', $request)) {
            $request['meeting_link'] = $request['meeting_link'];
        }
        $category->update($request);

        return $category;
    }

    public function destroy($id): int
    {
        return Lecture::destroy($id);
    }

    public function searchCategory($data, $relation = [])
    {
        return Lecture::query()
            ->when(arrayCheck('q', $data), function ($query) use ($data) {
                $query->where('title', 'like', '%' . $data['q'] . '%');
            })
            ->when(arrayCheck('q', $data), function ($query) use ($data) {
                $query->where('scheduled_at', 'like', '%' . $data['q'] . '%');
            })
            ->when(arrayCheck('q', $data), function ($query) use ($data) {
                $query->where('meeting_link', 'like', '%' . $data['q'] . '%');
            })
            ->when(arrayCheck('ids', $data), function ($query) use ($data) {
                $query->whereIn('id', $data['ids']);
            })
            ->when(arrayCheck('excluded_ids', $data), function ($query) use ($data) {
                $query->whereNotIn('id', $data['excluded_ids']);
            })
            ->when(arrayCheck('take', $data), function ($query) use ($data) {
                $query->take($data['take']);
            })
            ->when(arrayCheck('skip', $data), function ($query) use ($data) {
                $query->skip($data['skip']);
            })
            ->orderBy('id')
            ->get();

    }

}
