<?php

namespace App\DataTables;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TopicDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('classroom_id', function ($row) {
                return $row->classroom ? $row->classroom->name : '-';
            })

            ->editColumn('class_subject_id', function ($row) {
                return $row->subject ? $row->subject->name : '-';
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at 
                    ? $row->created_at->format('d M Y h:i A') 
                    : '-';
            })

            ->addColumn('action', function ($row) {
                return view('backend.admin.topic.action', compact('row'));
            })
            ->rawColumns(['action']);
    }

    public function query(): QueryBuilder
    {
        // eager load relationships to avoid N+1
        return Topic::with(['classroom', 'subject'])->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableAttribute('style', 'width:99.8%')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->parameters([
                'dom'        => 'Blfrtip',
                'buttons'    => [[]],
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],
                'language'   => [
                    'searchPlaceholder' => __('Search...'),
                    'lengthMenu'        => '_MENU_ per page',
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

             Column::make('classroom_id')->title(__('Class Name')),

            Column::make('class_subject_id')->title(__('Subject Name')),

            Column::make('name')->title(__('Topic Name')),

            Column::make('created_at')->title(__('Created On')),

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
        return 'topics_' . date('YmdHis');
    }
}
