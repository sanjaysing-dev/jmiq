<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\TopicDataTable;
use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\ClassSubject;
use App\Models\Topic;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function index(TopicDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.topic.index');
    }

    public function create()
    {
        $classrooms = Classroom::all();
        $subjects   = ClassSubject::all()->unique('name');
        return view('backend.admin.topic.create', compact('classrooms', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string',
            'classroom_id'     => 'required',
            'class_subject_id' => 'required',
        ]);

        Topic::create([
            'name'             => $request->name,
            'classroom_id'     => $request->classroom_id,
            'class_subject_id' => $request->class_subject_id,
        ]);

        Toastr::success(__('Job create successful'));

        return redirect()->route('topic.index')->with('success', 'Jobs create successfully.');
    }

    public function edit($id)
    {
        $topic      = Topic::findOrFail($id);
        $classrooms = Classroom::all();
        return view('backend.admin.topic.edit', compact('topic', 'classrooms'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'classroom_id'     => 'required',
            'class_subject_id' => 'required',
            'name'             => 'required|string|max:255',
        ]);

        $topic                   = Topic::findOrFail($id);
        $topic->classroom_id     = $request->classroom_id;
        $topic->class_subject_id = $request->class_subject_id;
        $topic->name             = $request->name;
        $topic->save();

        Toastr::success(__('update_successful'));
        return redirect()->route('topic.index')->with('success', 'topic updated successfully.');
    }

    public function destroy(Topic $topic)
    {
        $topic->delete();
        Toastr::success(__('delete_successful'));
        $data = [
            'status'  => 'success',
            'message' => __('delete_successful'),
            'title'   => __('success'),
        ];

        return response()->json($data);
    }

    public function getSubjects(Request $request)
    {
        $classId = $request->class_id;

        // Assuming you have relationship: ClassRoom hasMany Subjects
        $subjects = ClassSubject::where('classroom_id', $classId)->get();

        return response()->json($subjects);
    }

     public function getSubjectsByClass(Request $request)
    {
        $classIds = $request->class_ids ?? [];
        $subjects = ClassSubject::whereIn('classroom_id', $classIds)->distinct('name')->get(['id', 'name']);
        return response()->json($subjects);
    }

      public function getTopicsBySubject(Request $request)
    {
         $classId   = $request->class_id;
        $subjectId = $request->subject_id;

        $topics = Topic::query()
            ->where('classroom_id', $classId) // must belong to class
            ->where('class_subject_id', $subjectId) // must belong to subject
            ->select('id', 'name')
            ->get();

        return response()->json($topics);
    }

}
