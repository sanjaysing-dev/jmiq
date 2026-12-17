<?php

namespace App\DataTables;

use App\Models\SkillDevelopmentCourse;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SkillDevelopmentCoursesDataTable extends DataTable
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
        ->editColumn('video_url', function ($row) {
                if (!$row->video_url) {
                    return '-';
                }

                // Extract Vimeo video ID from URL
                preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $row->video_url, $matches);
                $videoId = $matches[1] ?? null;

                if (!$videoId) {
                    return '<a href="' . $row->video_url . '" target="_blank">View</a>';
                }

                // Construct thumbnail URL (default: medium size)
                $thumbnailUrl = "https://vumbnail.com/{$videoId}.jpg";

                return '<a href="' . $row->video_url . '" target="_blank">
                            <img src="' . $thumbnailUrl . '" alt="Thumbnail" style="width: 100px; height: auto; border-radius: 5px;">
                        </a>';
            })
        ->addColumn('action', function ($skill) {
            return view('backend.admin.skill.action', compact('skill'));
        })
        ->addColumn('categories', function ($row) {
            return implode(', ', $row->getCategoryTitles());
        })
        ->rawColumns(['categories', 'video_url', 'action']);
    }

    public function query(): QueryBuilder
    {
        return SkillDevelopmentCourse::query();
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
                    'lengthMenu'        => '_MENU_ '.__('per_page'),
                    'search'            => '',
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('id')->data('DT_RowIndex')->title('#')->searchable(false)->width(10),
            Column::make('title')->title(__('Title')),
            Column::make('categories')->title(__('Categories')),
            Column::make('video_url')->title(__('Video')),
            Column::make('created_at')->title(__('CreatedAt')),
            Column::make('updated_at')->title(__('UpdatedAt')),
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
        return 'SkillDevelopmentCourses_' . date('YmdHis');
    }
}
