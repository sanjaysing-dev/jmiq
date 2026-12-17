<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\DataTables\CompanyQuizQuestionDataTable;
use App\Models\CompanySectionQuiz;
use App\Models\CompanyQuizQuestion;
use App\Models\CompanyQuiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Brian2694\Toastr\Facades\Toastr;


class CompanyQuizQuestionController extends Controller
{
    public function index(CompanyQuizQuestionDataTable $dataTable, $section_id)
    {
        $sectionData = CompanySectionQuiz::findOrFail($section_id);
        $quiz_id = $sectionData->quiz_id;
        
        $dataTable->setSectionId($section_id); 
        return $dataTable->render('backend.company.question.index', compact('quiz_id','section_id'));
    }
       
    public function create($quiz_id)
    {
        $secData = CompanySectionQuiz::findOrFail($quiz_id);
        $test    = CompanyQuiz::findOrFail($secData->quiz_id);
        return view('backend.company.question.create',compact('test','secData'));
    }

        
    public function store(Request $request,$secid)
    {
        
        $secData= CompanySectionQuiz::findOrFail($secid);
        
    
        $qdata= CompanyQuizQuestion::where('section_id',$secid)->get();
    
    
        if($qdata){
            if (count($qdata) > $secData->question_count) {
                return redirect()->back()->withErrors(['You can only add up to ' . $secData->question_count . ' questions.']);
            }
        }else{
            if (count($request->questions) > $secData->question_count) {
                return redirect()->back()->withErrors(['You can only add up to ' . $secData->question_count . ' questions.']);
            }
        }

        foreach ($request->questions as $questionData) {
            $validated = Validator::make($questionData, [
                'question' => 'required|string',
                'type' => 'required|in:mcq,true_false,short_answer',
                'options' => 'required_if:type,mcq,true_false|array|min:2',
                'options.*' => 'required_if:type,mcq,true_false|string|distinct',
                'correct_answer' => 'required|string',
            ])->validate();

            CompanyQuizQuestion::create([
                'section_id' => $secid,
                'question' => $questionData['question'],
                'type' => $questionData['type'],
                'options' => in_array($questionData['type'], ['mcq', 'true_false']) ? json_encode($questionData['options']) : null,
                'correct_answer' => $questionData['correct_answer'],
            ]);
        }

        Toastr::success(__('create_successful'));
        return redirect()->route('company.question.index', $secData->id)->with('success', 'Questions added successfully.');
                    
    }

       
        
    public function edit($id)
    {
        $question = CompanyQuizQuestion::findOrFail($id);

        return view('backend.company.question.edit', compact('question'));
    }

        
    public function update(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string',
            'type' => 'required|in:mcq,true_false,short_answer',
            'options' => 'required_if:type,mcq,true_false|array|min:2',
            'correct_answer' => 'required|string',
        ]);

        $question = CompanyQuizQuestion::findOrFail($id);
        $question->update([
            'question' => $request->question,
            'type' => $request->type,
            'options' => $request->type !== 'short_answer' ? json_encode($request->options) : null,
            'correct_answer' => $request->correct_answer,
        ]);

        return redirect()->route('company.question.index', $question->section_id)->with('success', 'Question updated successfully.');
    }

    public function destroy($id)
    {
        $question = CompanyQuizQuestion::findOrFail($id);
        $question->delete();

        return response()->json([
            'success' => __('delete_successful'),
            'route'   => route('company.question.index', $question->section_id),
        ]);
    }
}
