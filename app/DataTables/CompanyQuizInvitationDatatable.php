<?php

namespace App\DataTables;

use App\Models\CompanyQuizInvitation;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class CompanyQuizInvitationDatatable extends DataTable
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
        ->filterColumn('first_name', function ($query, $keyword) {
            $query->whereRaw("LOWER(users.first_name) like ?", ["%".strtolower($keyword)."%"]);
        })
        ->filterColumn('quiz_title', function ($query, $keyword) {
            $query->whereRaw("LOWER(company_quiz.title) like ?", ["%".strtolower($keyword)."%"]);
        })
        ->addIndexColumn()
        ->editColumn('first_name', function ($row) {
            return $row->first_name ?? '-';
        })
        ->editColumn('sent_invitation', function ($row) {
            if ($row->sent_invitation === 'true') {
                return $row->sent_invitation_date 
                    ? 'Sent on ' . \Carbon\Carbon::parse($row->sent_invitation_date)->format('d M Y h:i A') 
                    : 'Sent (date missing)';
            }
            return 'Not Sent';
        })
        ->editColumn('test_attempt', function ($row) {
            if ($row->test_attempt === 'true') {
                return $row->test_attempt_date
                    ? 'Attempted on ' . \Carbon\Carbon::parse($row->test_attempt_date)->format('d M Y h:i A')
                    : 'Attempted (date missing)';
            }
            return 'Not Attempted';
        })
        ->editColumn('cancel_invitation', function ($row) {
            if ($row->cancel_invitation === 'true') {
                return 'canceled';
            }
            return 'Active';
        })
        
        ->editColumn('test_start_date', function ($row) {
            return $row->test_start_date ? $row->test_start_date->format('d M Y h:i A') : '-';
        })
        ->editColumn('test_expire_date', function ($row) {
            return $row->test_expire_date ? $row->test_expire_date->format('d M Y h:i A') : '-';
        })
        ->addColumn('action', function ($invitation) {
            return view('backend.company.invitation.action', compact('invitation'));
        })
        ->with('DT_RowIndex', true);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\CompanyQuizInvitationDatatable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(CompanyQuizInvitation $model)
    {
        $company_id = auth()->user()->id;
        
        return $model->newQuery()
        ->select(
            'company_quiz_invitation.*',
            'users.first_name as first_name',
            'company_quiz.title as quiz_title'
        )
        ->join('users', 'users.id', '=', 'company_quiz_invitation.user_id')
        ->join('company_quiz', 'company_quiz.id', '=', 'company_quiz_invitation.quiz_id')
        ->where('company_quiz_invitation.company_id', $company_id);
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('companyquizinvitationdatatable-table')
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
            Column::make('first_name')
            ->title('User')
            ->orderable(true)
            ->searchable(true),
            Column::make('quiz_title')->title('Quiz'),
            Column::make('sent_invitation')->title('Invitation'),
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
        return 'CompanyQuizInvitation_' . date('YmdHis');
    }
}
