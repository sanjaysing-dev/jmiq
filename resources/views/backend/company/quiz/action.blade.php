<ul class="d-flex gap-30 justify-content-end align-items-center">
    <li>
        <div class="card-header d-flex justify-content-between">
            <a href="{{ route('company.quiz-section',$quiz->id) }}" class="btn btn-sm btn-outline-info">View Sections</a>
        </div>
    </li>
    <li>
        <a href="{{ route('company.quiz.edit',$quiz->id) }}"><i class="las la-edit"></i></a>
    </li>

    <li>
        <a href="javascript:void(0)"
            onclick="delete_row('{{ route('company.quiz.destroy', $quiz->id) }}')"
            data-toggle="tooltip"
            data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
    </li>
</ul>


