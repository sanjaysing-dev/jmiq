@extends('backend.layouts.master')
@section('title', __('categories'))
@section('content')
    <section class="oftions">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-top d-flex justify-content-between align-items-center">
                        <h3 class="section-title">{{__('Technology List') }}</h3>
                        @if(hasPermission('technologies.create'))
                            <div class="oftions-content-right mb-12">
                                <a href="{{ route('technologies.create') }}"
                                   class="d-flex align-items-center btn sg-btn-primary gap-2">
                                    <i class="las la-plus"></i>
                                    <span>{{__('Create New Technology') }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="bg-white redious-border p-20 p-sm-30 pt-sm-30">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="default-list-table table-responsive yajra-dataTable">
    {{ $dataTable->table() }}

    <style>
      /* Scope to this page only */
      .yajra-dataTable table.dataTable tbody tr {
          height: 40px !important;
          line-height: 40px;
      }
      .yajra-dataTable table.dataTable td,
      .yajra-dataTable table.dataTable th {
          vertical-align: middle;
      }
      /* Keep the Action column compact and on one line */
      .yajra-dataTable table.dataTable td.text-end.no-wrap {
          white-space: nowrap;
          vertical-align: middle;
          padding-top: 0 !important;
          padding-bottom: 0 !important;
      }
    </style>
</div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('backend.common.delete-script')
@endsection
@push('js')
    {{ $dataTable->scripts() }}
@endpush
