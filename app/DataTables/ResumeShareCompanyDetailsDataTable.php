<?php

namespace App\DataTables;

use App\Models\ResumeShareCompanyDetail;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class ResumeShareCompanyDetailsDataTable extends DataTable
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
            ->addColumn('action', function ($row) {
                return view('backend.admin.resume-share-details.action', compact('row'))->render();
            });
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\ResumeShareCompanyDetailsDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(ResumeShareCompanyDetail $model)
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
                    ->setTableId('resume-share-company-detail-table')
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
            Column::make('DT_RowIndex')->title('S.No')->orderable(false)->searchable(false),
            Column::make('company_name')->title('Company Name'),
            Column::make('phone'),
            Column::make('email'),
            Column::make('website'),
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
        return 'ResumeShareCompanyDetails_' . date('YmdHis');
    }
}
