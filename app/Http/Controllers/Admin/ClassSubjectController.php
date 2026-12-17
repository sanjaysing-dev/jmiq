<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\ClassSubject;
use Illuminate\Http\Request;
use App\Models\Topic;

class ClassSubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $classrooms = Classroom::with('subjects')->get();

        return view('backend.admin.class_subjects.index', compact('classrooms'));
    }

    public function create()
    {
        $classrooms = Classroom::all();
        return view('backend.admin.class_subjects.create', compact('classrooms'));
    }

    public function store(Request $request)
{
    $request->validate([
        'classroom_id' => 'required|exists:classrooms,id',
        'name' => [
            'required',
            'string',
            'max:255',
            function ($attribute, $value, $fail) use ($request) {
                $exists = ClassSubject::where('classroom_id', $request->classroom_id)
                    ->whereRaw('LOWER(name) = ?', [strtolower($value)])
                    ->exists();

                if ($exists) {
                    $fail('The subject already exists for this class.');
                }
            }
        ],
    ]);

    $classSubject = ClassSubject::create([
        'classroom_id' => $request->classroom_id,
        'name' => $request->name,
    ]);


    return redirect()->route('class-subjects.index')->with('success', 'Subject assigned to class!');
}


    public function edit(ClassSubject $classSubject)
    {
        $classrooms = Classroom::all();
        return view('backend.admin.class_subjects.edit', compact('classSubject', 'classrooms'));
    }

    public function update(Request $request, ClassSubject $classSubject)
{
    $request->validate([
        'classroom_id' => 'required|exists:classrooms,id',
        'name' => [
            'required',
            'string',
            'max:255',
            function ($attribute, $value, $fail) use ($request, $classSubject) {
                $exists = ClassSubject::where('classroom_id', $request->classroom_id)
                    ->whereRaw('LOWER(name) = ?', [strtolower($value)])
                    ->where('id', '!=', $classSubject->id)
                    ->exists();

                if ($exists) {
                    $fail('The subject already exists for this class.');
                }
            }
        ],
    ]);

    $classSubject->update([
        'classroom_id' => $request->classroom_id,
        'name' => $request->name,
    ]);

   

    return redirect()->route('class-subjects.index')->with('success', 'Subject updated!');
}

    public function destroy(ClassSubject $classSubject)
    {
        $classSubject->delete();
        return redirect()->route('class-subjects.index')->with('success', 'Subject deleted!');
    }
}
