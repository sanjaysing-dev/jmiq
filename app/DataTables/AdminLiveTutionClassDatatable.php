<?php

namespace App\DataTables;

use App\Models\Lecture;
use App\Models\Subject;
use App\Models\TutionClass;
use App\Models\ClassSubscription;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Carbon\Carbon;


class AdminLiveTutionClassDatatable extends DataTable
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

                ->addColumn('room_id', function ($row) {
                    $now = Carbon::now();

                    if (empty($row->booking_slots)) {
                        return '<span class="badge bg-secondary">No slot available</span>';
                    }

                    $slots = json_decode($row->booking_slots, true);
                    if (!is_array($slots) || empty($slots)) {
                        return '<span class="badge bg-secondary">Invalid slot data</span>';
                    }

                    $output = '';

                    foreach ($slots as $index => $slot) {
                        if (empty($slot['from']) || empty($slot['to'])) {
                            continue;
                        }

                        // Parse slot times (assume today’s date)
                        $from = Carbon::parse($slot['from']);
                        $to = Carbon::parse($slot['to']);

                        $formattedFrom = $from->format('h:i A');
                        $formattedTo = $to->format('h:i A');

                        if ($now->between($from, $to)) {
                            $output .= '<div class="mb-1"><a href="' . route('admin.start-tutuion-class', $row->room_id) . '" target="_blank" class="badge bg-success">Start Live Class (' . $formattedFrom . ' - ' . $formattedTo . ')</a></div>';
                        } elseif ($now->lessThan($from)) {
                            $output .= '<div class="mb-1"><span class="badge bg-warning text-dark">You can start the class at ' . $formattedFrom . ' - ' . $formattedTo . '</span></div>';
                        } else {
                            $output .= '<div class="mb-1"><span class="badge bg-danger">Slot time is over for the day (' . $formattedFrom . ' - ' . $formattedTo . ')</span></div>';
                        }
                    }

                    return $output ?: '<span class="badge bg-secondary">No valid slots found</span>';
                })



            ->addColumn('action', function ($category) {
                return view('backend.admin.lecture.action', compact('category'));
            })

            ->rawColumns(['booking_slots', 'room_id', 'action']);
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
            Column::computed('room_id')
                ->title(__('Live class'))
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'upcoming_exam_category' . date('YmdHis');
    }
}
