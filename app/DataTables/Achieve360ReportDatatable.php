<?php

namespace App\DataTables;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class Achieve360ReportDatatable extends DataTable
{
    /**
     * Build the DataTable class.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            // Student name column
           ->addColumn('student', function ($student) {
    return ucfirst($student->first_name . ' ' . $student->last_name);
})


            // Email column
            ->addColumn('email', function ($student) {
                return $student->email ?? '-';
            })

            // Education column
            ->addColumn('education', function ($student) {
                return ucfirst($student->education ?? '-');
            })

            // Report column (View Report button)
            ->addColumn('report', function ($student) {
                return '<a href="' . route('admin.student.report', $student->id) . '" class="btn btn-sm btn-primary">
                            View Report
                        </a>';
            })

            // Allow HTML rendering for the report button
            ->rawColumns(['report', 'student'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(): QueryBuilder
    {
        // Get only users with education = student or jobseeker
        return User::whereIn('education', ['student', 'jobseeker'])->newQuery();
    }

    /**
     * Optional method if you want to use HTML builder.
     */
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
                selectionFields();
            }')
            ->parameters([
                'dom'        => 'Blfrtip',
                'buttons'    => [
                    [],
                ],
                'lengthMenu' => [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                'language'   => [
                    'searchPlaceholder' => __('search'),
                    'lengthMenu'        => '_MENU_ '.__('list_per_page'),
                    'search'            => '',
                ],
            ]);
    }

    /**
     * Get the dataTable columns.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('id')
                ->data('DT_RowIndex')
                ->title('#')
                ->searchable(false)
                ->width(10),

            Column::computed('student')->title(__('Student')),
            Column::computed('email')->title(__('Email')),
            Column::computed('education')->title(__('Education')),
            Column::computed('report')->title(__('Report')),
        ];
    }

    /**
     * Get filename for export.
     */
    protected function filename(): string
    {
        return 'user_' . date('YmdHis');
    }
}
