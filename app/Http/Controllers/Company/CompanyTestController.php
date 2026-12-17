<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\DataTables\CompanyQuizDataTable;
use App\Models\CompanyQuiz;
use App\Models\CompanySectionQuiz;
use App\Models\CompanyDetails;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;



class CompanyTestController extends Controller
{

    public function index(CompanyQuizDataTable $dataTable)
    {
        $user = auth()->user();
        $company = CompanyDetails::where('user_id', $user->id)->first();

        return $dataTable
            ->with('company_id', $company->id)
            ->render('backend.company.quiz.index');
    }


    public function create()
    {
        $user    = auth()->user();
        $user_id = $user->id ;
        $company =  CompanyDetails::where('user_id', $user_id)->first();
        $company_id = $company->id;
        $data = [
            'company_id' => $company_id,
        ];
        return view('backend.company.quiz.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|numeric',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'starts_at'   => 'required|date|before:ends_at',
            'ends_at'     => 'required|date|after:starts_at',
        ]);

        $Quiz = CompanyQuiz::create($request->all());
        
        Toastr::success(__('create_successful'));

        return response()->json([
            'success' => true,
            'route'   => route('company.quiz.index'),
        ]);
    }

    public function edit($id)
    {
        $quiz = CompanyQuiz::where('id', $id)->first();

        $data = [
            'quiz' => $quiz,
        ];
        return view('backend.company.quiz.edit', $data);
    }

    public function update(Request $request,  $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'starts_at'   => 'required|date|before:ends_at',
            'ends_at'     => 'required|date|after:starts_at',
        ]);
        
        $quiz = CompanyQuiz::where('id', $id)->first();

        $quiz->update($request->all());

        Toastr::success(__('update_successful'));

        return response()->json([
            'success' => __('update_successful'),
            'route'   => route('company.quiz.index'),
        ]);

    }

    public function destroy($id)
    {
        $quiz = CompanyQuiz::where('id', $id)->first();

        $quiz->delete();
        Toastr::success(__('delete_successful'));
        
        return response()->json([
            'success' => __('delete_successful'),
            'route'   => route('company.quiz.index'),
        ]);
    }

    public function sectionIndex($quiz_id)
    {
        $sections = CompanyQuiz::with('sections')->findOrFail($quiz_id);
        return view('backend.company.section.index', compact('sections'));
    }

    public function sectioncreate($quiz_id)
    {
        return view('backend.company.section.create', compact('quiz_id'));
    }

    public function sectionstore(Request $request, $quiz_id)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'order'    => 'nullable|integer|min:1',
        ]);
        
        $section = CompanySectionQuiz::create([
            'quiz_id'        => $request->quiz_id,
            'title'          => $request->title,
            'duration'       => $request->duration,
            'question_count' => $request->question_count,
            'order'          => $request->order ?? 1,
        ]);


        return redirect()->route('company.quiz-section', ['quiz_id' => $quiz_id])
                 ->with('success', __('section created successfully'));


    }

     public function sectionedit($quiz_id)
    {
        $section = CompanySectionQuiz::findOrFail($quiz_id);
        return view('backend.company.section.edit', compact('section'));
    }

    public function sectionupdate(Request $request, $id)
    {
        
        $section = CompanySectionQuiz::findOrFail($id);

        $request->validate([
            'title' => [
                'required',                
                Rule::unique('company_quiz_section')
                ->where('quiz_id', $request->quiz_id)
                ->ignore($id),
                ],
            'duration' => 'required|integer|min:1',
            'question_count' => 'required|integer|min:1',
            'order' => [
                'required',
                'integer',
                Rule::unique('company_quiz_section')->where(function ($query) use ($request, $id) {
                    return $query->where('quiz_id', $request->quiz_id)
                                ->where('id', '!=', $id);
                }),
            ],
        ]);

        //echo "request: <pre>";print_r($request->all()); exit;

        $section->update([
            'title'          => $request->title,
            'duration'       => $request->duration,
            'question_count' => $request->question_count,
            'order'          => $request->order,
        ]);

        return redirect()->route('company.quiz-section', $section->quiz_id)->with('success', 'Section updated successfully.');
    }

    public function deletesection($id)
    {
        $section = CompanySectionQuiz::findOrFail($id);
        $section->delete();

        return response()->json([
            'success' => __('Section deleted successfully'),
            'route'   => route('company.quiz-section', $section->quiz_id),
        ]);
    }



}
