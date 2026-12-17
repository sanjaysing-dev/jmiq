<?php

namespace App\DataTables;

use App\Models\VideoIntro;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class IntroVideoDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('created_at', fn($row) =>
                $row->created_at ? $row->created_at->format('d M Y h:i A') : '-'
            )

            ->editColumn('updated_at', fn($row) =>
                $row->updated_at ? $row->updated_at->format('d M Y h:i A') : '-'
            )

            ->editColumn('image', function ($row) {
                $url = asset("public/images/" . $row->image);
                return '<img src="' . $url . '" height="50">';
            })

            ->editColumn('video_path', function ($row) {
                if ($row->video_path) {
                    return '<a href="' . $row->video_path . '" target="_blank" rel="noopener noreferrer"
                        style="color: #0d6efd; text-decoration: none;"
                        onmouseover="this.style.color=\'#084298\'"
                        onmouseout="this.style.color=\'#0d6efd\'">'
                        . $row->video_path .
                        '</a>';
                }
                return '-';
            })

            ->addColumn('action', function ($row) {
                return '

                        <!-- Delete Form -->
                        <form action="' . route('video-introduction.destroy', $row->id) . '" method="POST"
                              class="delete-form" data-id="' . $row->id . '"
                              onsubmit="return confirm(\'Are you sure you want to delete this video?\')">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-danger delete-btn">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                ';
            })

            ->rawColumns(['image', 'status', 'action', 'video_path']);
    }

    public function query(): QueryBuilder
    {
        return VideoIntro::query();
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

            Column::make('id')->title(__('ID')),
            Column::make('user_id')->title(__('User ID'))->orderable(false)->searchable(false),
            Column::make('video_path')->title(__('Video URL')),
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
