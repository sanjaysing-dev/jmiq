{{-- Reply Button --}}
<li>
    <button type="button" 
            class="btn btn-sm btn-success" 
            data-bs-toggle="modal" 
            data-bs-target="#replyModal{{ $row->id }}">
        <i class="las la-reply"></i>
    </button>
</li>

{{-- Reply Modal --}}
<div class="modal fade" id="replyModal{{ $row->id }}" tabindex="-1" aria-labelledby="replyModalLabel{{ $row->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('expertchat.reply', $row->id) }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="replyModalLabel{{ $row->id }}">Send Reply</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            {{-- From --}}
            <div class="mb-3">
                <label class="form-label">From</label>
                <input type="text" class="form-control" value="{{ Auth::user()->name }} ({{ Auth::user()->email }})" readonly>
            </div>
            {{-- To --}}
            <div class="mb-3">
                <label class="form-label">To</label>
                <input type="text" class="form-control" value="{{ $row->name }} ({{ $row->email }})" readonly>
            </div>
            {{-- Question --}}
            <div class="mb-3">
                <label class="form-label">Question</label>
                <textarea class="form-control" rows="3" readonly>{{ $row->question }}</textarea>
            </div>
            {{-- Reply --}}
            <div class="mb-3">
                <label class="form-label">Your Reply</label>
                <textarea class="form-control" name="reply" rows="4" required></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Send</button>
        </div>
      </form>
    </div>
  </div>
</div>