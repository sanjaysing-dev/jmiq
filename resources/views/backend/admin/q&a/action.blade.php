<div class="btn-group" role="group">
    <a href="{{ route('qandanswer.edit', $qa->id) }}" class="btn btn-sm btn-primary">Edit</a>
    <form action="{{ route('qandanswer.destroy', $qa->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to Delete?')" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
    </form>
</div>
