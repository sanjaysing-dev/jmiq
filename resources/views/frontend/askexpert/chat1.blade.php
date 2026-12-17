@extends('frontend.layouts.master')
@section('title', 'Chat with Expert')

@section('content')
<div class="container mt-4">
    <h2>Welcome {{ $name }} ({{ ucfirst($role) }})</h2>

    <div class="chatbox border rounded p-3 bg-white shadow-sm" style="max-width:500px;margin:auto;">
        <div id="messages" class="messages border p-2 mb-3" style="height:300px; overflow-y:auto;">
            <div class="message expert text-success">Hello {{ $name }}, how can I help you today?</div>
        </div>

        <div class="input-group">
            <input type="text" id="userMessage" class="form-control" placeholder="Type your message...">
            <button class="btn btn-primary" onclick="sendMessage()">Send</button>
        </div>
    </div>
</div>

<script>
async function sendMessage() {
    let input = document.getElementById('userMessage');
    let text = input.value.trim();
    if (text === '') return;

    let messages = document.getElementById('messages');

    // Show user message
    let userDiv = document.createElement('div');
    userDiv.className = 'message text-end text-primary mb-2';
    userDiv.innerText = text;
    messages.appendChild(userDiv);

    input.value = '';

    // Send to Laravel API
    let response = await fetch("{{ route('ask-expert.chat') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ message: text })
    });

    let data = await response.json();

    // Show expert reply
    let replyDiv = document.createElement('div');
    replyDiv.className = 'message text-start text-success mb-2';
    replyDiv.innerText = data.expert;
    messages.appendChild(replyDiv);

    messages.scrollTop = messages.scrollHeight;
}
</script>
@endsection
