<?php

namespace App\DataTables;

use App\Models\CompanyQuiz;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class CompanyQuizDataTable extends DataTable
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
             ->editColumn('starts_at', function ($row) {
                return $row->starts_at ? $row->starts_at->format('d M Y h:i A') : '-';
            })
             ->editColumn('ends_at', function ($row) {
                return $row->ends_at ? $row->ends_at->format('d M Y h:i A') : '-';
            })
            ->addColumn('action', function ($quiz) {
                return view('backend.company.quiz.action', compact('quiz'));
            })
            ->rawColumns(['action']) 
            ->with('DT_RowIndex', true);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\CompanyQuizDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(CompanyQuiz $model)
    {
        $companyId = $this->company_id;  

        return $model->newQuery()
            ->where('company_id', $companyId);
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('companyquizdatatable-table')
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
            Column::make('title')->title('Title'),
            Column::make('starts_at')->title('Start'),
            Column::make('ends_at')->title('End'),
            Column::make('created_at')->title('Created At'),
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
        return 'CompanyQuiz_' . date('YmdHis');
    }
}
