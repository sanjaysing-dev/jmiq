<?php

namespace App\DataTables;

use App\Models\LectureSubscription;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class LectureSubscriptionDataTable extends DataTable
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
            ->addColumn('user_name', function ($row) {
                return optional($row->user)->name;
            })
            ->addColumn('lecture_title', function ($row) {
                return optional($row->lecture)->title;
            })
            ->addColumn('course_title', function ($row) {
                return optional($row->course)->title;
            });
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\LectureSubscriptionDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(LectureSubscription $model): QueryBuilder
    {
        return $model->newQuery()->with(['user', 'lecture', 'course']);
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
            return $this->builder()
            ->setTableId('lecture_subscriptions-id')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::make('id'),
            Column::make('user_name')->title('User'),
            Column::make('lecture_title')->title('Lecture'),
            Column::make('course_title')->title('Course'),
            Column::make('preferred_date'),
            Column::make('payment_method'),
            Column::make('amount_paid'),
            Column::make('wallet_used'),
            Column::make('currency'),
            Column::make('order_id'),
            Column::make('payment_status'),
            Column::make('payment_id'),            
            Column::make('created_at'),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename():string
    {
        return 'LectureSubscription_' . date('YmdHis');
    }
}
