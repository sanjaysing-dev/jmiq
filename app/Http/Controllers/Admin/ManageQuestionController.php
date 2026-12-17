<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManageQuestion;
use App\Models\ManageCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Technology;

class ManageQuestionController extends Controller
{
    public function index(Request $request)
{
    $query = ManageQuestion::with('category');

    // Filter by question text (search)
    if ($request->filled('question')) {
        $search = $request->question;
        $query->where('question_text', 'like', "%{$search}%");
    }

    // (Optional) filter by category if you want
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    $perPage = $request->get('per_page', 10);

    if ($perPage === 'all') {
        $questions = $query->get();
    } else {
        $questions = $query->paginate((int)$perPage)
                           ->appends($request->query());
    }

    // For category dropdown (if needed)
    $categories = ManageCategory::all();

    return view('backend.admin.manage-questions.index', compact('questions', 'categories'));
}

    public function create()
    {
        $categories = ManageCategory::all();
        $technologies = Technology::orderBy('name')->get();
        return view('backend.admin.manage-questions.create', compact('categories','technologies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'   => 'required|exists:manage_categories,id',
            'question_text' => 'required|string',
            'type'          => 'required|in:mcq,true_false,short',
            'marks'         => 'required|integer|min:1',
        ]);

        ManageQuestion::create([
            'category_id'   => $request->category_id,
            'title' => $request->title,
            'difficulty' => $request->difficulty,
            'question_text' => $request->question_text,
            'type'          => $request->type,
            'marks'         => $request->marks,
            'time_limit'         => $request->time_limit,
             'technology_ids' => $request->technology_ids,
            'created_by'    => Auth::id(), // current user
            'tags'  => $request->tags, 
        ]);

        return redirect()->route('manage-question-options.index')->with('success', 'Question created successfully.');
    }

    public function edit($id)
    {
        $question = ManageQuestion::findOrFail($id);
        $categories = ManageCategory::all();
         $technologies = Technology::orderBy('name')->get();
        return view('backend.admin.manage-questions.edit', compact('question', 'categories','technologies'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id'   => 'required|exists:manage_categories,id',
            'question_text' => 'required|string',
            'type'          => 'required|in:mcq,true_false,short',
            'marks'         => 'required|integer|min:1',
        ]);

        $question = ManageQuestion::findOrFail($id);

        $question->update([
            'category_id'   => $request->category_id,
            'question_text' => $request->question_text,
            'type'          => $request->type,
            'marks'         => $request->marks,
            'title'         => $request->title,
            'difficulty'         => $request->difficulty,
            'time_limit'         => $request->time_limit,
             'technology_ids' => $request->technology_ids,
             'tags'  => $request->tags, 
        ]);

        return redirect()->route('manage-questions.index')->with('success', 'Question updated successfully.');
    }

    public function destroy($id)
    {
        $question = ManageQuestion::findOrFail($id);
        $question->delete();

        return redirect()->route('manage-questions.index')->with('success', 'Question deleted successfully.');
    }
}
