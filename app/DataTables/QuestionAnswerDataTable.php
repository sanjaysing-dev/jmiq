<?php
namespace App\DataTables;

use App\Models\QuestionAnswer;
use Str;
use Yajra\DataTables\Services\DataTable;

class QuestionAnswerDataTable extends DataTable
{
    /**
     * Build DataTable class.
     */
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)

            ->addColumn('classrooms', function ($qa) {
                return $qa->classrooms->pluck('name')->implode(', ');
            })
            ->addColumn('subjects', function ($qa) {
                return $qa->subjects->pluck('name')->implode(', ');
            })
            ->addColumn('topics', function ($qa) {
                return $qa->topics->pluck('name')->implode(', ');
            })
            ->addColumn('action', function ($qa) {
                return view('backend.admin.q&a.action', compact('qa'))->render();
            })
            ->addColumn('question', function ($qa) {
                return Str::limit(strip_tags($qa->question), 20); // 50 chars only
            })
            ->addColumn('answer', function ($qa) {
                return Str::limit(strip_tags($qa->answer), 20); // 50 chars only
            })
            ->rawColumns(['action']);
    }

    /**
     * Get query source of dataTable.
     */
    public function query(QuestionAnswer $model)
    {
        return $model->newQuery()->with(['classrooms', 'subjects', 'topics'])->latest('id');
    }

    /**
     * Optional method for html builder.
     */
    public function html()
    {
        return $this->builder()
            ->setTableId('question-answer-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(1)
            ->parameters([
                'dom'        => 'Blfrtip',
                'buttons'    => [[]],
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],
                'language'   => [
                    'searchPlaceholder' => __('search'),
                    'lengthMenu'        => '_MENU_ ' . __('per_page'),
                    'search'            => '',
                ],
            ]);
    }

    /**
     * Define table columns.
     */
    protected function getColumns()
    {
        return [
            'question',
            'answer',
            'keywords',
            ['data' => 'classrooms', 'name' => 'classrooms.name', 'title' => 'Classes'],
            ['data' => 'subjects', 'name' => 'subjects.name', 'title' => 'Subjects'],
            ['data' => 'topics', 'name' => 'topics.name', 'title' => 'Topics'],
            ['data' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false],
        ];
    }

    /**
     * File export name.
     */
    protected function filename(): string
    {
        return 'QuestionAnswers_' . date('YmdHis');
    }
}
