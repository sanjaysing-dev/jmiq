<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\ManageQuestionOption;
use App\Models\ManageQuestion;
use Illuminate\Http\Request;

class ManageQuestionOptionController extends Controller
{
    
    public function index(Request $request)
    {
        
        $options = \App\Models\ManageQuestionOption::with('question')->paginate(10);
        return view('backend.company.manage-question-options.index', compact('options'));
    }

    public function create()
    {
        $questions = ManageQuestion::all();
        return view('backend.company.manage-question-options.create', compact('questions'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:manage_questions,id',
            'options.*.option_text' => 'required|string',
            'options.*.is_correct' => 'required|in:0,1',
        ]);

        foreach ($request->options as $option) {
            \App\Models\ManageQuestionOption::create([
                'question_id' => $request->question_id,
                'option_text' => $option['option_text'],
                'is_correct' => $option['is_correct'],
            ]);
        }

            return redirect()->route('company.manage-question-options.index')->with('success', 'Option added successfully.');
    }

    public function edit($id)
    {
        $option = ManageQuestionOption::findOrFail($id);
        $questions = ManageQuestion::all();
        return view('backend.company.manage-question-options.edit', compact('option', 'questions'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'question_id' => 'required|exists:manage_questions,id',
            'option_text' => 'required|string|max:191',
            'is_correct'  => 'required|boolean',
        ]);

        $option = ManageQuestionOption::findOrFail($id);
        $option->update($request->all());

        return redirect()->route('company.manage-question-options.index')
            ->with('success', 'Option updated successfully.');
    }

    public function destroy($id)
    {
        $option = ManageQuestionOption::findOrFail($id);
        $option->delete();

        return redirect()->route('company.manage-question-options.index')
            ->with('success', 'Option deleted successfully.');
    }
}
