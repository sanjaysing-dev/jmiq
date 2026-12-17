<?php

namespace App\DataTables;

use App\Models\CategoryTest;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AchieveTestDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            // ✅ Display category name based on relationship
            ->editColumn('category', function ($row) {
                return $row->categorydata ? $row->categorydata->name : '-';
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d M Y h:i A') : '-';
            })

            ->editColumn('updated_at', function ($row) {
                return $row->updated_at ? $row->updated_at->format('d M Y h:i A') : '-';
            })

            ->addColumn('action', function ($category) {
                return view('backend.admin.achievetest.action', compact('category'));
            });
    }

    public function query(): QueryBuilder
    {
        // ✅ Eager-load category relationship to prevent N+1 queries
        return CategoryTest::with('categorydata')->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->setTableAttribute('style', 'width:99.8%')
            ->footerCallback('function ( row, data, start, end, display ) {
                $(".dataTables_length select").addClass("form-select form-select-lg without_search mb-3");
            }')
            ->parameters([
                'dom'        => 'Blfrtip',
                'buttons'    => [[]],
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],
                'language'   => [
                    'searchPlaceholder' => __('search'),
                    'lengthMenu'        => '_MENU_ '.__('per_page'),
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

            Column::make('title')
                ->title(__('Title')),

            // ✅ Use computed category name column
            Column::make('category')
                ->title(__('Category Name')),

            Column::make('created_at')
                ->title(__('Created At')),

            Column::make('updated_at')
                ->title(__('Updated At')),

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
        return 'achieve_test_' . date('YmdHis');
    }
}
