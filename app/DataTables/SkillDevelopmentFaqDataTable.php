<?php

namespace App\DataTables;

use App\Models\SkillDevelopmentFaq;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class SkillDevelopmentFaqDataTable extends DataTable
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
            ->addColumn('skill', function ($row) {
                return $row->skill ? $row->skill->title : '-';
            })
            ->editColumn('faq_description', function ($faq) {
                return strip_tags($faq->faq_description);
            })
            ->addColumn('action', function ($row) {
                return view('backend.admin.skill_development_faq.action', compact('row'))->render();
            });
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\SkillDevelopmentFaqDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(SkillDevelopmentFaq $model)
    {
        return $model->newQuery()->with('skill');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('skill-development-faq-table')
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
            Column::make('faq_title')->title('FAQ Title'),
            Column::make('faq_description')->title('FAQ Description'),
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
        return 'SkillDevelopmentFaq_' . date('YmdHis');
    }
}
