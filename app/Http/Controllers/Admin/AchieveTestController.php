<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\AchieveTestDataTable;
use App\Http\Controllers\Controller;
use App\Models\CategoryTest;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class AchieveTestController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(AchieveTestDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.achievetest.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('backend.admin.achievetest.create');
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
             'category'    => [
            'required',
            'unique:category-tests,category', 
        ],
        ]);
        

        $test = CategoryTest::create($request->all());
        Toastr::success(__('create_successful'));

         return response()->json([
            'success' => __('create_successful'),
            'route'   => route('addQuestions',$test->id),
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
    public function edit(CategoryTest $categoryTest)
    {

        return view('backend.admin.achievetest.edit', compact('categoryTest'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CategoryTest $categoryTest)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required',
        ]);

        $categoryTest->update($request->all());
        Toastr::success(__('update_successful'));
        return response()->json([
            'success' => __('update_successful'),
            'route'   => route('category-test.index'),
        ]);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(CategoryTest $categoryTest)
    {
        $categoryTest->delete();
        Toastr::success(__('delete_successful'));
        return response()->json([
            'success' => __('delete_successful'),
            'route'   => route('category-test.index'),
        ]);
    }

    public function addQuestions($id)
    {
        $test =CategoryTest::findOrFail($id);
        return view('backend.admin.achievetest.questions', compact('test'));
    }

    public function storeQuestions(Request $request, $id)
    {
        $request->validate([
            'questions'   => 'required|array',
            'questions.*' => 'required|string|max:255',
        ]);

        $test = CategoryTest::findOrFail($id);

        foreach ($request->questions as $questionText) {
            \App\Models\CategoryTestQuestion::create([
                'category_test_id' => $test->id,
                'question_text'    => $questionText,
            ]);
        }
         Toastr::success(__('Questions added successfully!'));
        
        return response()->json([
            'success' => __('create_successful'),
            'route'   => route('showQuestions',$id),
        ]);

    

    }

     public function showQuestions($id)
    {
        $test = CategoryTest::with('questions')->findOrFail($id);
        return view('backend.admin.achievetest.show-questions', compact('test'));
    }

    public function deleteQuestion($id)
{
    $question = \App\Models\CategoryTestQuestion::findOrFail($id);
    $testId = $question->category_test_id;

    $question->delete();

    Toastr::success(__('Questions deleted successfully!'));
    return redirect()->route('showQuestions', $testId);
}


}
