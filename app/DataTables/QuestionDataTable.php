<?php

namespace App\DataTables;

use App\Models\Question;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class QuestionDataTable extends DataTable
{
    public $test_id; // Holds test ID passed from controller

    public function setTestId($test_id)
    {
        $this->test_id = $test_id;
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('created_at', fn($row) => $row->created_at ? $row->created_at->format('d M Y h:i A') : '-')
            ->editColumn('updated_at', fn($row) => $row->updated_at ? $row->updated_at->format('d M Y h:i A') : '-')
            ->addColumn('action', fn($category) => view('backend.admin.question.action', compact('category')));
    }

    public function query(): QueryBuilder
    {
        $query = Question::query();

        if ($this->test_id) {
            $query->where('section_id', $this->test_id);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('question-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->setTableAttribute('style', 'width:99.8%')
            ->parameters([
                'dom'        => 'Blfrtip',
                'buttons'    => [],
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],
                'language'   => [
                    'searchPlaceholder' => __('Search'),
                    'lengthMenu'        => '_MENU_ '.__('per page'),
                    'search'            => '',
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('id')
                ->data('DT_RowIndex')
                ->title('#')
                ->searchable(false)
                ->width(10),
            Column::make('type')->title(__('Type')),
            Column::make('question')->title(__('Question')),
            Column::make('created_at')->title(__('Created At')),
            Column::make('updated_at')->title(__('Updated At')),
            Column::computed('action')
                ->title(__('Action'))
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->addClass('text-center')
                ->width(10),
        ];
    }

    protected function filename(): string
    {
        return 'questions_' . date('YmdHis');
    }
}
