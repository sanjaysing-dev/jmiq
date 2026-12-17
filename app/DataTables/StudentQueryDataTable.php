<?php

namespace App\DataTables;

use App\Models\StudentQuery;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class StudentQueryDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('student_name', function ($row) {
                return $row->user->name ?? 'N/A';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d M Y h:i A') : '—';
            })
            ->addColumn('action', function ($row) {
                return view('backend.admin.student-dashboard.action', compact('row'))->render();
            })
            ->rawColumns(['action']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\StudentQuery $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(StudentQuery $model)
    {
        // Join with user for username
        return $model->newQuery()->with('user');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
            ->setTableId('studentquerydatatable-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(3, 'desc')
            ->buttons(
                Button::make('export'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload')
            );
    }

    /**
     * Define DataTable columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::make('student_name')->title('Student Name'),
            Column::make('title')->title('Title'),
            Column::make('query')->title('Query'),
            Column::make('created_at')->title('Query Submitted'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename():string
    {
        return 'StudentQuery_' . date('YmdHis');
    }
}
