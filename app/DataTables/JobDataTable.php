<?php

namespace App\DataTables;

use App\Models\JobPost;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class JobDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('status', function ($row) {
                return $row->status 
                    ? '<span class="badge bg-success">Active</span>' 
                    : '<span class="badge bg-secondary">Inactive</span>';
            })
            ->editColumn('job_type', function ($row) {
                return ucfirst($row->job_type);
            })
            ->editColumn('application_deadline', function ($row) {
                return $row->application_deadline 
                    ? Carbon::parse($row->application_deadline)->format('d M Y h:i A') 
                    : '-';
            })
            ->addColumn('applications_count', function ($row) {
                $count = $row->applications_count ?? 0;

                // clickable link to job applicants list
                if($count>0){
                 $url = route('all-user-job-list', $row->id);
                }else{
                    $url = "#"; 
                }
                return '<a href="' . $url . '" class="badge bg-primary">' . $count . '</a>';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at 
                    ? $row->created_at->format('d M Y h:i A') 
                    : '-';
            })
            ->addColumn('action', function ($category) {
                return view('backend.admin.jobs.action', compact('category'));
            })
            ->rawColumns(['status', 'action', 'applications_count']); // 👈 added here
    }

    public function query(): QueryBuilder
    {
        $query = JobPost::withCount('applications'); // 👈 count applications

        // Filters
        if (request()->has('status') && request('status') !== '') {
            $query->where('status', request('status'));
        }

        if (request()->has('job_type') && request('job_type') !== '') {
            $query->where('job_type', request('job_type'));
        }

        if (request()->has('date') && request('date') !== '') {
            $query->whereDate('application_deadline', request('date'));
        }

        return $query->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableAttribute('style', 'width:99.8%')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->parameters([
                'dom'        => 'Blfrtip',
                'buttons'    => [[]],
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],
                'language'   => [
                    'searchPlaceholder' => __('Search...'),
                    'lengthMenu'        => '_MENU_ per page',
                    'search'            => '',
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('id')->data('DT_RowIndex')->title('#')->searchable(false)->width(10),
            Column::make('title')->title(__('Job Title')),
            Column::make('company_name')->title(__('Company')),
            Column::make('location')->title(__('Location')),
            Column::make('job_type')->title(__('Job Type')),
            Column::make('application_deadline')->title(__('Deadline')),

            // ✅ Corrected column
            Column::computed('applications_count')
                ->title(__('Applicants'))
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->addClass('text-center')
                ->width(10),

            Column::make('status')->title(__('Status')),
            Column::make('created_at')->title(__('Posted On')),
            Column::computed('action')
                ->title(__('Action'))
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->addClass('text-center')
                ->width(10),
        ];
    }

    protected function filename(): string
    {
        return 'jobs_' . date('YmdHis');
    }
}
