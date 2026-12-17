<?php

namespace App\DataTables;

use App\Models\SystemLog;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class SystemLogDataTable extends DataTable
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
            ->addIndexColumn()
            ->addColumn('error_message', function ($log) {
                return view('backend.admin.system_logs.error_message', compact('log'));
            }) 
            ->addColumn('trace', function ($log) {
                return view('backend.admin.system_logs.trace', compact('log'));
            }) 
            ->addColumn('action', function ($log) {
                return view('backend.admin.system_logs.action', compact('log'));
             });
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\SystemLogDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(SystemLog $model)
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('systemlogdatatable-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->dom('Bfrtip')
                    ->orderBy(1)
                    ->buttons(
                        Button::make('create'),
                        Button::make('export'),
                        Button::make('print')
                    );
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->searchable(false)->orderable(false)->width(10),
            Column::make('error_message')->title(__('Error')),
           Column::make('trace')->title(__('Trace')),
            Column::make('controller_function')->title(__('Controller')),
            Column::make('created_at')->title(__('Ctreated At')),
            Column::computed('action')
                ->title(__('Action'))
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'SystemLog_' . date('YmdHis');
    }
}
