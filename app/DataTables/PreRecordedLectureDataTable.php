<?php

namespace App\DataTables;

use App\Models\PreRecordedLecture;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PreRecordedLectureDataTable extends DataTable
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
            ->editColumn('video_path', function ($row) {
                if (!$row->video_path) {
                    return '-';
                }

                // Extract Vimeo video ID from URL
                preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $row->video_path, $matches);
                $videoId = $matches[1] ?? null;

                if (!$videoId) {
                    return '<a href="' . $row->video_path . '" target="_blank">View</a>';
                }

                // Construct thumbnail URL (default: medium size)
                $thumbnailUrl = "https://vumbnail.com/{$videoId}.jpg";

                return '<a href="' . $row->video_path . '" target="_blank">
                            <img src="' . $thumbnailUrl . '" alt="Thumbnail" style="width: 100px; height: auto; border-radius: 5px;">
                        </a>';
            })
            ->addColumn('course_name', function ($row) {
                return $row->course->title ?? 'N/A';
            })
            ->addColumn('action', function ($category) {
                return view('backend.admin.pre_recorded_lectures.action', compact('category'));
            })
            ->rawColumns(['video_path', 'action']);
    }

    public function query(): QueryBuilder
    {
        return PreRecordedLecture::with('course')->newQuery();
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

            Column::make('title')->title(__('Title')),
            Column::make('course_name')->title(__('Course'))->orderable(false)->searchable(false),
            Column::make('price_usd')->title(__('USD Price')),
            Column::make('price_inr')->title(__('INR Price')),
            Column::make('video_path')->title(__('Video')),
            Column::make('created_at')->title(__('Created At')),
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

    protected function filename(): string
    {
        return 'pre_recorded_lectures_' . date('YmdHis');
    }
}