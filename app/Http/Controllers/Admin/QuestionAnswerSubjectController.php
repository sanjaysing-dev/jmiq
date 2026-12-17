<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\QuestionAnswerDataTable;
use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\ClassSubject;
use App\Models\QuestionAnswer;
use App\Models\Topic;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuestionAnswerSubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(QuestionAnswerDataTable $dataTable)
    {

        return $dataTable->render('backend.admin.q&a.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $classrooms = Classroom::all();
        $subjects   = ClassSubject::all()->unique('name');
        $topics     = Topic::all();

        return view('backend.admin.q&a.create', compact('classrooms', 'subjects', 'topics'));
    }

    public function store(Request $request)
    {
        // ✅ Let Laravel handle validation normally
        $request->validate([
            'classroom_id'     => 'required',
            'class_subject_id' => 'required',
            'topic_id'         => 'required',
            'question'         => 'required|string',
            'answer'           => 'required|string',
            'keywords'         => 'nullable|string',
        ]);

        try {

            if (empty($request->keywords)) {
                $slug = Str::slug(substr($request->question, 0, 50));
            } else {
                $slug = $request->keywords;
            }

            $qa = QuestionAnswer::create([
                'question' => $request->question,
                'answer'   => $request->answer,
                'keywords' => $slug,
                'slug'     => Str::slug(substr($request->question, 0, 50)),
            ]);

            // Sync pivot relations
            $qa->classrooms()->sync($request->classroom_id);
            $qa->subjects()->sync($request->class_subject_id);
            $qa->topics()->sync($request->topic_id);

            Toastr::success(__('create_successful'));
            return redirect()->route('qandanswer.index');

        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );

            return back()->withInput()->withErrors(['error' => 'Something went wrong.']);
        }
    }

    
    public function edit($id)
{
    $qandanswer = QuestionAnswer::with(['classrooms', 'subjects', 'topics'])->findOrFail($id);

    $classrooms = Classroom::all();

    // get first related IDs for preselect
    $selectedClass   = optional($qandanswer->classrooms->first())->id;
    $selectedSubject = optional($qandanswer->subjects->first())->id;
    $selectedTopic   = optional($qandanswer->topics->first())->id;

    return view('backend.admin.q&a.edit', compact('qandanswer', 'classrooms', 'selectedClass', 'selectedSubject', 'selectedTopic'));
}


    public function update(Request $request, $id)
    {
        $request->validate([
            'classroom_id'     => 'required',
            'class_subject_id' => 'required',
            'topic_id'         => 'required',
            'question'         => 'required|string',
            'answer'           => 'nullable|string',
            'keywords'         => 'required|string',
        ]);

        $qa = QuestionAnswer::findOrFail($id);

        $qa->update([
            'question' => $request->question,
            'answer'   => $request->answer,
            'keywords' => $request->keywords,
        ]);

        // Sync pivot tables
        $qa->classrooms()->sync($request->classroom_id);
        $qa->subjects()->sync($request->class_subject_id);
        $qa->topics()->sync($request->topic_id);

        Toastr::success(__('update_successful'));
        return redirect()->route('qandanswer.index')->with('success', 'Question Answer updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $qa = QuestionAnswer::findOrFail($id);
            $qa->delete();

            Toastr::success(__('delete_successful'));
            return redirect()->route('qandanswer.index')
                ->with('success', 'Question Answer deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('qandanswer.index')
                ->with('error', 'Error deleting Question Answer: ' . $e->getMessage());
        }
    }

}
