<?php

namespace App\Repositories;

use App\Models\Country;

class CountryRepository
{
    public function all(): \Illuminate\Database\Eloquent\Collection
    {
        return Country::all();
    }

    public function activeCountries()
    {
        return Country::active()->get();
    }

    public function store($request)
    {
        return Country::create($request);
    }

    public function find($id)
    {
        return Country::find($id);
    }

    public function update($request, $id)
    {
        return Country::find($id)->update($request);
    }

    public function delete($id): int
    {
        return Country::destroy($id);
    }

    public function statusChange($request)
    {
        $id = $request['id'];

        return Country::find($id)->update($request);
    }

    public function getCode($id)
    {
        return Country::find($id)->phonecode;
    }

     public function searchCountry($data, $relation = [])
    {
        return Country::query()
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
            ->orderBy('status')
            ->active()
            ->get();

    }
}
