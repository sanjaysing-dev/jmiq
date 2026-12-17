<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;
use App\DataTables\QuestionDataTable;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Test;
use Illuminate\Support\Facades\Validator;
use App\Models\TestSection;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(QuestionDataTable $dataTable, $secid)
{
     $secData= TestSection::findOrFail($secid);
     $testId=$secid;
    $dataTable->setTestId($testId); // set the test ID on the DataTable
    return $dataTable->render('backend.admin.question.index', compact('testId'));
}
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($testId)
    {
       $secData = TestSection::findOrFail($testId);
        $test    = Test::findOrFail($secData->test_id);
       return view('backend.admin.question.create',compact('test','secData'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,$secid)
    {
         $secData= TestSection::findOrFail($secid);
        
       
        $qdata= Question::where('section_id',$secid)->get();
       
       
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

        Question::create([
            'section_id' => $secid,
            'question' => $questionData['question'],
            'type' => $questionData['type'],
            'options' => in_array($questionData['type'], ['mcq', 'true_false']) ? json_encode($questionData['options']) : null,
            'correct_answer' => $questionData['correct_answer'],
        ]);
    }

    return redirect()->route('question.index', $secData->id)->with('success', 'Questions added successfully.');
        
         Toastr::success(__('create_successful'));
            return response()->json([
                'success' => __('create_successful'),
                'route'   => route('test.index'),
            ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
{
    $question = Question::findOrFail($id);

    return view('backend.admin.question.edit', compact('question'));
}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'question' => 'required|string',
        'type' => 'required|in:mcq,true_false,short_answer',
        'options' => 'required_if:type,mcq,true_false|array|min:2',
        'correct_answer' => 'required|string',
    ]);

    $question = Question::findOrFail($id);
    $question->update([
        'question' => $request->question,
        'type' => $request->type,
        'options' => $request->type !== 'short_answer' ? json_encode($request->options) : null,
        'correct_answer' => $request->correct_answer,
    ]);

    return redirect()->route('question.index', $question->section_id)->with('success', 'Question updated successfully.');
}

public function destroy($id)
{
    $question = Question::findOrFail($id);
    $question->delete();

    return redirect()->route('question.index', $question->section_id)->with('success', 'Question deleted successfully.');
}
}
