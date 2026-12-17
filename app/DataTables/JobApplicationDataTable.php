<?php

namespace App\DataTables;

use App\Models\JobApplication;
use App\Models\JobPost;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class JobApplicationDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
{
    return (new EloquentDataTable($query))
        ->addIndexColumn()
        ->addColumn('applicant', function ($row) {
            return $row->user?->name ?? 'N/A';
        })
        ->addColumn('email', function ($row) {
            return $row->user?->email ?? 'N/A';
        })
         ->addColumn('usertype', function ($row) {
            return $row->user?->education ?? 'N/A';
        })
        ->addColumn('job_title', function ($row) {
            return $row->job?->title ?? 'N/A';
        })
        ->editColumn('resume', function ($row) {
            return $row->resume
                ? '<a href="' . route('admin.download.resume', $row->id) . '" class="btn btn-sm btn-primary"><i class="las la-download"></i> Download</a>'
                : '<span class="text-muted">N/A</span>';
        })
        ->editColumn('cover_letter', function ($row) {
            return $row->cover_letter
                ? '<a href="' . route('admin.download.portfolio', $row->id) . '" class="btn btn-sm btn-info"><i class="las la-download"></i> Download</a>'
                : '<span class="text-muted">N/A</span>';
        })
        ->editColumn('created_at', function ($row) {
            return $row->created_at->format('d M Y');
        })
        ->rawColumns(['resume', 'cover_letter']);
}


    public function query(): QueryBuilder
{
    $query = JobApplication::with(['user', 'job']);

    // Filter by job_id from request
    if (request()->has('job_id') && request('job_id') !== '') {
        $query->where('job_id', request('job_id'));
    }

    return $query->orderBy('job_applications.created_at', 'desc');
}


    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableAttribute('style', 'width:99.8%')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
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
        Column::computed('id')
            ->data('DT_RowIndex')
            ->title('#')
            ->searchable(false)
            ->orderable(false)
            ->width(10),

        Column::make('applicant')->title(__('Applicant'))->orderable(false)->searchable(true),
        Column::make('email')->title(__('Email'))->orderable(false)->searchable(true),
        Column::make('usertype')->title(__('User Type'))->orderable(false)->searchable(true),
        Column::make('job_title')->title(__('Job Title'))->orderable(false)->searchable(true),
        Column::make('resume')->title(__('Resume'))->orderable(false)->searchable(true),
        Column::make('cover_letter')->title(__('Portfolio'))->orderable(false)->searchable(true),
        Column::make('created_at')->title(__('Applied On')),
    ];
}



    protected function filename(): string
    {
        return 'applications_' . date('YmdHis');
    }
}
