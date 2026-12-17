@extends('backend.layouts.master')
@section('title', __('Test Report'))
@section('content')
 <style>
      .yajra-dataTable table.dataTable tbody tr {
          height: 40px !important;
          line-height: 40px;
      }
      .yajra-dataTable table.dataTable td,
      .yajra-dataTable table.dataTable th {
          vertical-align: middle;
      }
      .yajra-dataTable table.dataTable td.text-end.no-wrap {
          white-space: nowrap;
          vertical-align: middle;
          padding-top: 0 !important;
          padding-bottom: 0 !important;
      }
    </style>
    <section class="oftions">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="oftions-content-right mb-12">
                        <a href="{{ route('result-category.index') }}"
                            class="btn btn-primary me-2">
                            <span>{{__('Result category') }}</span>
                        </a>
                    </div>
                    <div class="bg-white redious-border p-20 p-sm-30 pt-sm-30">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="default-list-table table-responsive yajra-dataTable">
                                        {{ $dataTable->table() }}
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
