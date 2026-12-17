@extends('backend.layouts.master')
@section('title', __('Questions for Test'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Questions for Test: ') }} <strong>{{ $test->title }}</strong></h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    @if($test->questions->count() > 0)
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('Question Text') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($test->questions as $key => $question)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $question->question_text }}</td>
                                        <td>
                                            <form action="{{ route('deleteQuestion', $question->id ?? 0) }}" method="POST" onsubmit="return confirm('Delete this question?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">{{ __('No questions added yet.') }}</p>
                    @endif

                    <a href="{{ route('addQuestions', $test->id) }}" class="btn btn-primary mt-3">{{ __('+ Add More Questions') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
