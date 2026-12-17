<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManageQuestionOption;
use App\Models\ManageQuestion;
use Illuminate\Http\Request;

class ManageQuestionOptionController extends Controller
{
    
    public function index(Request $request)
{
    $query = ManageQuestionOption::with('question');

    // Search by option text OR question text
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('option_text', 'like', "%{$search}%")
              ->orWhereHas('question', function ($sub) use ($search) {
                  $sub->where('question_text', 'like', "%{$search}%");
              });
        });
    }

    // Filter by correctness
    if ($request->filled('is_correct')) {
        $query->where('is_correct', $request->is_correct);
    }

    $perPage = $request->get('per_page', 10);

    if ($perPage === 'all') {
        $options = $query->get();
    } else {
        $options = $query->paginate((int) $perPage)
                         ->appends($request->query());
    }

    return view('backend.admin.manage-question-options.index', compact('options'));
}
    public function create()
    {
        $questions = ManageQuestion::all();
        return view('backend.admin.manage-question-options.create', compact('questions'));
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

        return redirect()->route('manage-question-options.index')->with('success', 'Option added successfully.');
}



   

    public function edit($id)
    {
        $option = ManageQuestionOption::findOrFail($id);
        $questions = ManageQuestion::all();
        return view('backend.admin.manage-question-options.edit', compact('option', 'questions'));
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

        return redirect()->route('manage-question-options.index')
            ->with('success', 'Option updated successfully.');
    }

    public function destroy($id)
    {
        $option = ManageQuestionOption::findOrFail($id);
        $option->delete();

        return redirect()->route('manage-question-options.index')
            ->with('success', 'Option deleted successfully.');
    }
}
