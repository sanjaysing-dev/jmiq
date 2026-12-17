<?php

namespace App\DataTables;

use App\Models\CareerLanguageTraining;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class CareerLanguageTrainingDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('created_at', fn($row) => $row->created_at?->format('d M Y h:i A') ?? '-')
            ->editColumn('updated_at', fn($row) => $row->updated_at?->format('d M Y h:i A') ?? '-')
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
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return view('backend.admin.career-program.language-training.action', compact('row'));
            })

            ->rawColumns(['action', 'video_path']);
    }


    public function query(): QueryBuilder
    {
        return CareerLanguageTraining::query();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('career_language_training-id')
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

    public function getColumns(): array
    {
        return [
            Column::computed('id')->data('DT_RowIndex')->title('#')->searchable(false)->width(10),
            Column::make('title')->title(__('Title')),
            Column::make('video_path')->title(__('Video')),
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

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'CareerLanguageTraining_' . date('YmdHis');
    }
}
