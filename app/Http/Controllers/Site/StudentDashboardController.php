<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentQuery;


class StudentDashboardController extends Controller
{
    public function support(){
        $studentQuery = StudentQuery::where('user_id', auth()->id())->get();
        return view('frontend.profile.student-dashboard.support', compact('studentQuery'));
    }

    public function submit_query(Request $request){

        $user_id = auth()->user()->id ;
        $request->validate([
            'title'             => 'required|string|max:150',
            'query'             => 'required|string|max:500',

        ]);

        $query = StudentQuery::create([
            'user_id'     => $user_id,
            'title'       => $request->input('title'),
            'query'       => $request->input('query'),
        ]);
        
        return response()->json(['status' => 'success', 'message' => 'Query submitted successfully.']);

    }
}