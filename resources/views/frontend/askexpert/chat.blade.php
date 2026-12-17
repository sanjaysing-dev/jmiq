@extends('frontend.layouts.master')
@section('title', 'Chat with Expert')

@section('content')
<div class="chat-wrapper py-5">
    <h2 class="text-center mb-4">Welcome {{ $name }} ({{ ucfirst($role) }})</h2>

    <div class="chatbox card shadow-lg" style="max-width:650px;margin:auto; border-radius:15px;">
        <div class="card-header bg-primary text-white fw-bold" style="border-top-left-radius:15px; border-top-right-radius:15px;">
            Expert Career Chat
        </div>

        <div id="messages" class="messages p-3" style="height:420px; overflow-y:auto; background:#f8f9fa;">
            <div class="message expert mb-3">
                <div class="bubble expert-bubble">
                    Hi, this is our virtual assistant! 👋 <br>
                    Tell us how we can help.
                </div>
            </div>
        </div>

        <div class="card-footer p-3 bg-white" style="border-bottom-left-radius:15px; border-bottom-right-radius:15px;">
            <div class="input-group">
                <input type="text" id="userMessage" class="form-control p-4" placeholder="Type your message...">
                <button id="sendBtn" class="btn btn-primary px-4">Send</button>
            </div>
        </div>
    </div>
</div>

<style>
    .chat-wrapper {
        min-height: 100vh;
    }

    .message {
        display: flex;
        margin-bottom: 12px;
    }
    .message.user {
        justify-content: flex-end;
    }
    .message.expert {
        justify-content: flex-start;
    }

    /* Bubble common */
    .bubble {
        max-width: 80%;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 15px;
        line-height: 1.5;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        word-wrap: break-word;
    }

    /* Expert bubble */
    .expert-bubble {
        background: #ffffff;
        border: 1px solid #e1e1e1;
        color: #333;
    }

    /* User bubble */
    .user-bubble {
        background: #007bff;
        color: white;
    }

    /* Scrollbar style */
    .messages::-webkit-scrollbar {
        width: 8px;
    }
    .messages::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.2);
        border-radius: 4px;
    }
</style>

<script>
document.getElementById('sendBtn').addEventListener('click', sendMessage);
document.getElementById('userMessage').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') sendMessage();
});

function sendMessage() {
    let input = document.getElementById('userMessage');
    let text = input.value.trim();
    if (text === '') return;

    let messages = document.getElementById('messages');

    // User message bubble
    let userDiv = document.createElement('div');
    userDiv.className = 'message user';
    userDiv.innerHTML = `<div class="bubble user-bubble">${text}</div>`;
    messages.appendChild(userDiv);

    input.value = '';

    // Typing message
    let typingDiv = document.createElement('div');
    typingDiv.className = 'message expert';
    typingDiv.innerHTML = `<div class="bubble expert-bubble text-muted fst-italic">Expert is typing...</div>`;
    messages.appendChild(typingDiv);
    messages.scrollTop = messages.scrollHeight;

    // API request
    fetch("{{ route('ask-expert.chat') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ message: text })
    })
    .then(res => res.json())
    .then(data => {
        typingDiv.remove();
        let expertDiv = document.createElement('div');
        expertDiv.className = 'message expert';
        expertDiv.innerHTML = `<div class="bubble expert-bubble">${data.expert}</div>`;
        messages.appendChild(expertDiv);
        messages.scrollTop = messages.scrollHeight;
    })
    .catch(err => {
        typingDiv.innerHTML = `<div class="bubble expert-bubble text-danger">Error getting reply, please try again.</div>`;
    });
}
</script>
@endsection
