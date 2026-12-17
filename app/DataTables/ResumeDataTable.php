<?php

namespace App\DataTables;

use App\Models\Resume;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ResumeDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d M Y h:i A') : '-';
            })
            ->editColumn('updated_at', function ($row) {
                return $row->updated_at ? $row->updated_at->format('d M Y h:i A') : '-';
            })
            ->editColumn('image', function ($row) {
    $url = asset("public/public/images/".$row->image); // or Storage::url() if using storage
    return '<img src="' . $url . '" height="50">';
})

            ->editColumn('status', function ($row) {
    $checked = $row->status === 'active' ? 'checked' : '';
    return '
        <div class="form-check form-switch">
            <input  class="form-check-input toggle-status" onchange="updateStatus(this);" id="toggle-status" type="checkbox"
                   data-id="' . $row->id . '" ' . $checked . '>
        </div>
    ';
})

            ->addColumn('action', function ($row) {
    return '
        <div class="d-inline-flex">
            <a href="' . route('resume.edit', $row->id) . '" class="btn btn-sm btn-warning me-1" title="Edit">
                <i class="fas fa-edit"></i> EDIT
            </a>
            
            <form action="' . route('resume.destroy', $row->id) . '" method="POST" onsubmit="return confirm(\'Are you sure?\')">
                ' . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash"></i> DELETE
                </button>
            </form>

        </div>
    ';
})

           
            ->rawColumns(['image', 'status', 'action']);
    }

    public function query(): QueryBuilder
    {
        return Resume::query();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->setTableAttribute('style', 'width:99.8%')
            ->footerCallback('function ( row, data, start, end, display ) {
                $(".dataTables_length select").addClass("form-select form-select-lg without_search mb-3");
            }')
            ->parameters([
                'dom'        => 'Blfrtip',
                'buttons'    => [[]],
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],
                'language'   => [
                    'searchPlaceholder' => __('search'),
                    'lengthMenu'        => '_MENU_ ' . __('per_page'),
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
                ->width(10),

            Column::make('name')->title(__('Name')),
            Column::make('type')->title(__('Type'))->orderable(false)->searchable(false),
            Column::make('image')->title(__('Image')),
            Column::make('status')->title(__('Status'))->orderable(false)->searchable(false),
            Column::make('updated_at')->title(__('Updated At')),

            Column::computed('action')
                ->title(__('Action'))
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->addClass('text-center')
                ->width(10),
        ];
    }
}
