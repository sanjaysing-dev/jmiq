<?php
namespace App\Repositories;

use App\Models\ExamCategory;
use App\Traits\ImageTrait;

class ExamCategoryRepository
{
    use ImageTrait;

    public function all()
    {
        return ExamCategory::orderByDesc('id')->paginate(setting('pagination'));
    }

    public function store($request)
    {
        if (! arrayCheck('name', $request)) {
            $request['name'] = $request['name'];
        }

        $category = ExamCategory::create($request);

        return $category;
    }

    public function find($id)
    {
        return ExamCategory::find($id);
    }

    public function update($request, $id)
    {
        $category = ExamCategory::findOrfail($id);
        $data     = $request;

        if (arrayCheck('lang', $request) && $request['lang'] != 'en') {
            $request['name'] = $category->name;
        }
        $category->update($request);

        // if ($request['translate_id']) {
        //     $request['lang'] = $request['lang'] ?: 'en';
        //     $this->langUpdate($data);
        // } else {
        //     $this->langStore($data, $category);
        // }

        return $category;
    }

    public function destroy($id): int
    {
        return ExamCategory::destroy($id);
    }

    public function searchCategory($data, $relation = [])
    {
        return ExamCategory::query()
            ->when(arrayCheck('q', $data), function ($query) use ($data) {
                $query->where('name', 'like', '%' . $data['q'] . '%');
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
