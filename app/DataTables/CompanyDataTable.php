<?php

namespace App\DataTables;

use App\Models\CompanyDetails;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class CompanyDataTable extends DataTable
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
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d M Y h:i A') : '-';
            })
            ->addColumn('action', function ($company) {
                return view('backend.admin.company.action', compact('company'));
            })
            ->rawColumns(['action']) 
            ->with('DT_RowIndex', true); 
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\CompanyDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(CompanyDetails $model)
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
                    ->setTableId('companydatatable-table')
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
            Column::make('DT_RowIndex')
                ->title(__('S.No'))
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center'),
            Column::make('company_name')->title(__('Company')),
            Column::make('industry')->title(__('Industry')),
            Column::make('number_of_employees')->title(__('Total Employee')),
            Column::make('created_at'),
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
    protected function filename(): string
    {
        return 'Company_' . date('YmdHis');
    }
}
