<?php

namespace App\DataTables;

use App\Models\SkillDevelopmentDiscussion;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class SkillDevelopmentDiscussionDataTable extends DataTable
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
            ->editColumn('answer', function ($data) {
                return strip_tags($data->answer);
            })
            ->addColumn('action', function ($row) {
                return view('backend.admin.skill_development_discussion.action', compact('row'))->render();
            });
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\SkillDevelopmentDiscussionDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(SkillDevelopmentDiscussion $model)
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('skill-development-discussion-table')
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
            Column::make('id'),
            Column::make('question')->title('Question'),
            Column::make('answer')->title('Answer'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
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
        return 'SkillDevelopmentDiscussion_' . date('YmdHis');
    }
}
