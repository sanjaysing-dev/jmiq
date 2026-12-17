<?php

namespace App\DataTables;

use App\Models\ClassSubscription;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Carbon\Carbon;

class TutionClassSubscriptionDataTable extends DataTable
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
                return optional($row->user)->name ?? '-';
            })

            ->addColumn('class_topic', function ($row) {
                return optional($row->tutionClass)->topic_title ?? '-';
            })

            ->editColumn('prefered_date', function ($row) {
                return $row->prefered_date
                    ? Carbon::parse($row->prefered_date)->format('d-m-y')
                    : '-';
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? Carbon::parse($row->created_at)->format('d-m-y')
                    : '-';
            })

            ->editColumn('payment_status', function ($row) {
                $status = strtolower($row->payment_status);
                $badgeClass = match ($status) {
                    'success' => 'success',
                    'failed' => 'danger',
                    'pending' => 'warning',
                    default => 'secondary',
                };
                return '<span class="badge bg-' . $badgeClass . '">' . ucfirst($status) . '</span>';
            })

            ->rawColumns(['payment_status']); // Allow HTML badges
    }

    /**
     * Get query source of dataTable.
     */
    public function query(ClassSubscription $model): QueryBuilder
    {
        // ✅ Include relationships for user and class
        return $model->newQuery()->with(['user', 'tutionClass']);
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html()
    {
        return $this->builder()
            ->setTableId('tution_class_subscriptions-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(0)
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload'),
            ]);
    }

    /**
     * Get columns.
     */
    protected function getColumns()
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('user_name')->title('User'),
            Column::make('class_topic')->title('Class Topic'),

            Column::make('prefered_date')->title('Preferred Date'),
            Column::make('prefered_slot')->title('Preferred Slot'),
            Column::make('payment_method')->title('Payment Method'),
            Column::make('amount_paid')->title('Amount Paid (₹)'),
            Column::make('currency')->title('Currency'),
            Column::make('order_id')->title('Order ID'),
            Column::make('payment_status')->title('Payment Status'),
            Column::make('created_at')->title('Created At'),
        ];
    }

    /**
     * Get filename for export.
     */
    protected function filename(): string
    {
        return 'TutionClassSubscription_' . date('YmdHis');
    }
}
