@extends('backend.layouts.master')
@section('title', __('Subject'))
@section('content')

<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-top d-flex justify-content-between align-items-center mb-3">
                    <h3 class="section-title">{{ __('Subjects') }}</h3>
                    <div class="oftions-content-right">
                        <a href="{{ route('class-subjects.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="las la-plus"></i>
                            <span>{{ __('Add Subject') }}</span>
                        </a>
                    </div>
                </div>
               @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

                <div class="bg-white rounded shadow-sm p-4">
                    @foreach ($classrooms as $classroom)
                        <div class="mb-5">
                            <h5 class="mb-3">{{ $classroom->name }}</h5>

                            @if ($classroom->subjects->count())
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>{{ __('Subject') }}</th>
                                                <th class="text-end">{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($classroom->subjects as $subject)
                                                <tr>
                                                    <td>{{ $subject->name }}</td>
                                                    <td class="text-end">
                                                        <a href="{{ route('class-subjects.edit', $subject) }}" class="btn btn-sm btn-warning me-2">
                                                            <i class="las la-edit"></i> {{ __('Edit') }}
                                                        </a>
                                                        <form action="{{ route('class-subjects.destroy', $subject) }}" method="POST" class="d-inline">
                                                            @csrf @method('DELETE')
                                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                                <i class="las la-trash"></i> {{ __('Delete') }}
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">{{ __('No subjects assigned.') }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
