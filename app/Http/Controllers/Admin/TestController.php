<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\TestDataTable;
use App\Http\Controllers\Controller;
use App\Models\Test;
use App\Models\TestSection;
use App\Repositories\CourseRepository;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestController extends Controller
{
    protected $cource;
    public function __construct(CourseRepository $cource)
    {
        $this->cource = $cource;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(TestDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.test.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'cources' => $this->cource->alldata(),
        ];
        return view('backend.admin.test.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request

     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'audience'    => 'required|in:student,jobseeker',
            'starts_at'   => 'required|date|before:ends_at',
            'ends_at'     => 'required|date|after:starts_at',
            'course_id'   => 'required',
        ]);

        $test = Test::create($request->all());
        Toastr::success(__('create_successful'));

        return response()->json([
            'success' => true,
            'route'   => route('sections.create', $test->id),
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
    public function edit(Test $test)
    {
        $data = [
            'cources' => $this->cource->alldata(),
        ];
        return view('backend.admin.test.edit', $data, compact('test'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Test $test)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'audience'    => 'required|in:student,jobseeker',
            'starts_at'   => 'required|date|before:ends_at',
            'ends_at'     => 'required|date|after:starts_at',
            'course_id'   => 'required',
        ]);

        $test->update($request->all());
        Toastr::success(__('update_successful'));
        return response()->json([
            'success' => __('update_successful'),
            'route'   => route('test.index'),
        ]);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Test $test)
    {
        $test->delete();
        Toastr::success(__('delete_successful'));
        return response()->json([
            'success' => __('delete_successful'),
            'route'   => route('test.index'),
        ]);
    }

    public function sectioncreate($testId)
    {
        return view('backend.admin.section.create', compact('testId'));
    }

    public function sectionstore(Request $request)
    {
     $request->validate([
        'title'    => 'required|string|max:255|unique:testsections,title,NULL,id,test_id,' . $request->test_id,
        'duration' => 'required|integer|min:1',
        'order'    => 'nullable|integer|min:1|unique:testsections,order,NULL,id,test_id,' . $request->test_id,
    ]);

        $section = TestSection::create([
            'test_id'        => $request->test_id,
            'title'          => $request->title,
            'duration'       => $request->duration,
            'question_count' => $request->question_count,
            'order'          => $request->order ?? 1,
        ]);

        $secData = TestSection::findOrFail($section->id);
        $test    = Test::findOrFail($secData->test_id);
        return view('backend.admin.question.create', compact('test', 'secData'));

    }

    public function sectionindex($testId)
    {
        $test = Test::with('sections')->findOrFail($testId);
        return view('backend.admin.section.index', compact('test'));
    }

    public function sectionedit($id)
{
    $section = TestSection::findOrFail($id);
    return view('backend.admin.section.edit', compact('section'));
}

public function sectionupdate(Request $request, $id)
{
    $section = TestSection::findOrFail($id);

    $request->validate([
        'title' => [
            'required',
            Rule::unique('testsections')->where('test_id', $request->test_id)->ignore($id),
        ],
        'duration' => 'required|integer|min:1',
        'question_count' => 'required|integer|min:1',
        'order' => [
            'required',
            'integer',
            Rule::unique('testsections')->where(function ($query) use ($request, $id) {
                return $query->where('test_id', $request->test_id)
                             ->where('id', '!=', $id);
            }),
        ],
    ]);

    $section->update([
        'title'          => $request->title,
        'duration'       => $request->duration,
        'question_count' => $request->question_count,
        'order'          => $request->order,
    ]);

    return redirect()->route('tests.sections.index', $section->test_id)->with('success', 'Section updated successfully.');
}

}
