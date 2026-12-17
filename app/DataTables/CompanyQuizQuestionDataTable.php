<?php

namespace App\DataTables;

use App\Models\CompanyQuizQuestion;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class CompanyQuizQuestionDataTable extends DataTable
{
    
    public function setSectionId($section_id)
    {
        $this->section_id = $section_id;
        return $this;
    }

    public function dataTable($query)
    {
        return datatables()
        ->eloquent($query)
            ->addIndexColumn()
            ->editColumn('created_at', function ($row) {
            return $row->created_at ? $row->created_at->format('d M Y h:i A') : '-';
        })
            ->editColumn('updated_at', function ($row) {
            return $row->updated_at ? $row->updated_at->format('d M Y h:i A') : '-';
        })
        ->addColumn('action', function ($questions) {
            return view('backend.company.question.action', compact('questions'));
        })
        ->rawColumns(['action']) 
        ->with('DT_RowIndex', true);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\CompanyQuizQuestionDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(CompanyQuizQuestion $model)
    {
        return $model->newQuery()
        ->where('section_id', $this->section_id);
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('companyquizquestiondatatable-table')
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
            Column::make('question')->title('Question'),
            Column::make('type')->title('Type'),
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
        return 'CompanyQuizQuestion_' . date('YmdHis');
    }
}
