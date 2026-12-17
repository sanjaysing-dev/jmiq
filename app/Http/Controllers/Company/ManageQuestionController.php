<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\ManageQuestion;
use App\Models\ManageCategory;
use App\Models\ManageSubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Technology;

class ManageQuestionController extends Controller
{
    public function index()
    {
         $questions = ManageQuestion::with('category')->paginate(10);
         return view('backend.company.manage-questions.index', compact('questions'));
    }

    public function create()
    {
        $categories = ManageCategory::all();
        $subCategories = ManageSubCategory::all();
        $technologies = Technology::orderBy('name')->get();
        return view('backend.company.manage-questions.create', compact('categories','technologies', 'subCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'   => 'required|exists:manage_categories,id',
            'sub_category_id'   => 'required|exists:manage_sub_categories,id',
            'question_text' => 'required|string',
            'type'          => 'required|in:mcq,true_false,short',
            'marks'         => 'required|integer|min:1',
        ]);

        ManageQuestion::create([
            'category_id'   => $request->category_id,
            'sub_category_id'   => $request->sub_category_id,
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

        return redirect()->route('company.manage-question-options.index')->with('success', 'Question created successfully.');
    }

    public function edit($id)
    {
        $question = ManageQuestion::findOrFail($id);
        $categories = ManageCategory::all();
        $subCategories = ManageSubCategory::all();
         $technologies = Technology::orderBy('name')->get();
        return view('backend.company.manage-questions.edit', compact('question', 'categories','technologies', 'subCategories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id'   => 'required|exists:manage_categories,id',
            'sub_category_id'   => 'required|exists:manage_sub_categories,id',
            'question_text' => 'required|string',
            'type'          => 'required|in:mcq,true_false,short',
            'marks'         => 'required|integer|min:1',
        ]);

        $question = ManageQuestion::findOrFail($id);

        $question->update([
            'category_id'   => $request->category_id,
            'sub_category_id'   => $request->sub_category_id,
            'question_text' => $request->question_text,
            'type'          => $request->type,
            'marks'         => $request->marks,
            'title'         => $request->title,
            'difficulty'         => $request->difficulty,
            'time_limit'         => $request->time_limit,
             'technology_ids' => $request->technology_ids,
             'tags'  => $request->tags, 
        ]);

        return redirect()->route('company.manage-questions.index')->with('success', 'Question updated successfully.');
    }

    public function destroy($id)
    {
        $question = ManageQuestion::findOrFail($id);
        $question->delete();

        return redirect()->route('company.manage-questions.index')->with('success', 'Question deleted successfully.');
    }
}
