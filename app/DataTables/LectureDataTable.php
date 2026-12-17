<?php

namespace App\DataTables;

use App\Models\Lecture;
use App\Models\Subject;
use App\Models\TutionClass;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class LectureDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('scheduled_at', function ($row) {
                return $row->scheduled_at ? $row->scheduled_at->format('d M Y h:i A') : '-';
            })

            ->editColumn('subject_id', function ($row) {
                return $row->subject ? $row->subject->title : '-';
            })

            ->editColumn('topic_tags', function ($row) {
                if (empty($row->topic_tags)) {
                    return '-';
                }

                $tags = is_array($row->topic_tags)
                    ? $row->topic_tags
                    : json_decode($row->topic_tags, true);

                if (!is_array($tags)) {
                    return '-';
                }

                return implode(', ', $tags);
            })

            ->editColumn('booking_slots', function ($row) {
                if (empty($row->booking_slots)) return '-';

                $slots = json_decode($row->booking_slots, true);

                if (!is_array($slots)) return '-';

                $formatted = collect($slots)
                    ->map(function ($slot) {
                        return isset($slot['from'], $slot['to'])
                            ? "{$slot['from']} to {$slot['to']}"
                            : null;
                    })
                    ->filter()
                    ->implode('<br>');

                return $formatted ?: '-';
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d M Y h:i A') : '-';
            })

            ->editColumn('updated_at', function ($row) {
                return $row->updated_at ? $row->updated_at->format('d M Y h:i A') : '-';
            })

            ->addColumn('action', function ($category) {
                return view('backend.admin.lecture.action', compact('category'));
            })
            ->rawColumns(['booking_slots', 'action']); 
    }



    public function query(): QueryBuilder
    {
        return TutionClass::with('subject'); 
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
            Column::make('class_id')->title(__('Class')),
            Column::make('subject_id')->title(__('Subject')),
            Column::make('topic_title')->title(__('Topic')),
            Column::make('topic_duration')->title(__('Duration (in minutes)')),
            Column::make('topic_tags')->title(__('Tags')),
            Column::make('price_inr')->title(__('Price INR')),
            Column::make('booking_slots')->title(__('Booking Slots')),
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
        return 'upcoming_exam_category' . date('YmdHis');
    }
}
