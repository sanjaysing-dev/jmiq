<?php

namespace App\DataTables;

use App\Models\AskExpertUser;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ExpertChatDatatable extends DataTable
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
            ->editColumn('created_at', fn($row) => $row->created_at?->format('d M Y h:i A') ?? '-')
            ->editColumn('status', function ($row) {
                if ($row->status === 'pending') {
                    return '<span class="badge bg-warning">Pending</span>';
                }
                return '<span class="badge bg-success">Success</span>';
            })
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return view('backend.admin.expert-chat.action', compact('row'));
            })
            ->rawColumns(['status', 'action']); // allow HTML rendering
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\ExpertChatDatatable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(AskExpertUser $model)
    {
        return $model->newQuery()->latest('created_at');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('ask_expert_users-id')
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
            Column::computed('id')->data('DT_RowIndex')->title('#')->searchable(false)->width(10),
            Column::make('name')->title(__('Name')),
            Column::make('email')->title(__('Email')),
            Column::make('phone')->title(__('Phone')),
            Column::make('role')->title(__('Role')),
            Column::make('question')->title(__('Question')),
            Column::make('status')->title(__('Status')),
            Column::make('created_at')->title(__('CreatedAt')),
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(80)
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
        return 'ExpertChat_' . date('YmdHis');
    }
}