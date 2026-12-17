<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Live Class - {{ $username }}</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ static_asset('frontend/css/lecture-by-user-style.css') }}?v={{ time() }}">

</head>
<body class="bg-light">

<a href="{{url('/')}}"><img src="https://justmyiq.com/public/logo.png" class="_home_logo"></a>
<div class="_class_container">
  <div class="row" id="videoContainer">
    <!-- Left side: teacher -->
    <div class="col-md-9" id="teacherArea">
      <div class="box video-box teacher-live" >
        <h6 class="mb-2">{{ $liveClass->topic_title ?? '' }}</h6>
        <div id="employerVideoWrapper"></div>
      </div>
      <div id="whiteboardContainer" class="whiteboard-container">
        <canvas id="whiteboardCanvas" width="800" height="300" style="display:none; background:#fff; border:1px solid #ccc;"></canvas>

      </div>
      <!-- Controls -->
        <div class="container mb-4">
          <div class="d-flex flex-wrap gap-2 justify-content-center mt-3">
            <button id="leaveBtn" onclick="leaveRoom()" class="control-btn leave">
              <i class="fas fa-door-open"></i>
            </button>
            <button id="micBtn" onclick="toggleAudio()" class="control-btn active">
              <i class="fas fa-microphone"></i>
            </button>
            <button id="camBtn" onclick="toggleVideo()" class="control-btn active">
              <i class="fas fa-video"></i>
            </button>
          </div>

          <div id="status" class="text-center mt-2 text-success small"></div>
        </div>
      <!-- Feedback Section -->
      <div class="mt-4">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif
      </div>

    </div>

    <!-- Right side: Student -->
    <div class="col-md-3 d-flex flex-column mt-4" id="studentArea">
        
      <div class="box video-box mt-4" id="teacherVideoSmall" style="display:none;">
            <div id="teacherVideoWrapper"></div>
        </div>

        <div class="box video-box" id="studentVideoSmall">
            <div id="jobseekerVideoWrapper"></div>
        </div>

      <div class="box">

        <div id="chatBox" class="border p-2 mb-2 rounded bg-white" style="height: 100px; overflow-y: auto; font-size: 0.9rem;">
        </div>

        <div class="d-flex">
          <input type="text" id="chatInput" class="form-control form-control-sm me-2" placeholder="Type a message..." />
          <button id="sendChat" class="btn btn-sm btn-primary">Send</button>
        </div>
      </div>


    </div>

  </div>
</div>

<script>
    const username = "{{ $username }}";
    const role = "{{ $role }}"; 
    const roomId = "{{ $room }}";

    let wsProtocol = window.location.protocol === "https:" ? "wss:" : "ws:";
    let wsHost = window.location.hostname;
    let wsPort = 3000;
    let wsUrl = `${wsProtocol}//${wsHost}:${wsPort}`;
    const ws = new WebSocket(wsUrl);

    // let wsUrl =  "wss://" + window.location.hostname + ":3000";
    // const ws = new WebSocket(wsUrl);
    let localStream;
    let peers = {};
    let mediaRecorder;
    let recordedChunks = [];
    let isRecording = false;

    // Helper to add video
    function addVideoElement(stream, wrapperId, labelText, muted = false) {
        const wrapper = document.getElementById(wrapperId);
        wrapper.innerHTML = ""; // clear existing video
        const video = document.createElement("video");
        video.autoplay = true;
        video.playsInline = true;
        video.className = "w-100 rounded";
        video.srcObject = stream;
        if (muted) video.muted = true;
        const label = document.createElement("div");
        label.className = "video-label";
        label.innerText = labelText;
        wrapper.appendChild(video);
        wrapper.appendChild(label);
    }

    // Get media & place local video
    navigator.mediaDevices.getUserMedia({ video: true, audio: true })
        .then(stream => {
            localStream = stream;
            if (role === "teacher" || role === "admin") {
                addVideoElement(stream, "employerVideoWrapper", username + " (You)", true);
            } else {
                addVideoElement(stream, "jobseekerVideoWrapper", username + " (You)", true);
            }
            ws.send(JSON.stringify({ type: "join", name: username, role: role, room: roomId }));
        });

    // Handle WebSocket messages
    ws.onmessage = async (message) => {
        const data = JSON.parse(message.data);
        switch (data.type) {
            case "new-user":
                createOffer(data.name);
                break;
            case "offer":
                await createAnswer(data.name, data.offer);
                break;
            case "answer":
                await peers[data.name].setRemoteDescription(new RTCSessionDescription(data.answer));
                break;
            case "candidate":
                if (peers[data.name]) {
                    peers[data.name].addIceCandidate(new RTCIceCandidate(data.candidate));
                }
                break;
            case "leave":
                if (peers[data.name]) {
                    peers[data.name].close();
                    delete peers[data.name];
                    document.getElementById(`remote-${data.name}`)?.remove();
                }
                break;
        }
    };

    function createPeerConnection(peerName) {
        const pc = new RTCPeerConnection({
            iceServers: [{ urls: "stun:stun.l.google.com:19302" }]
        });

        pc.onicecandidate = (e) => {
            if (e.candidate) {
                ws.send(JSON.stringify({
                    type: "candidate",
                    candidate: e.candidate,
                    name: username,
                    target: peerName,
                    room: roomId
                }));
            }
        };

        pc.ontrack = (event) => {
            if (role === "teacher" || role === "admin") {
                addVideoElement(event.streams[0], "jobseekerVideoWrapper", peerName);
            } else {
                addVideoElement(event.streams[0], "employerVideoWrapper", peerName);
            }
        };

        localStream.getTracks().forEach(track => pc.addTrack(track, localStream));
        peers[peerName] = pc;
        return pc;
    }

    async function createOffer(peerName) {
        const pc = createPeerConnection(peerName);
        const offer = await pc.createOffer();
        await pc.setLocalDescription(offer);
        ws.send(JSON.stringify({ type: "offer", offer, name: username, target: peerName, room: roomId }));
    }

    async function createAnswer(peerName, offer) {
        const pc = createPeerConnection(peerName);
        await pc.setRemoteDescription(new RTCSessionDescription(offer));
        const answer = await pc.createAnswer();
        await pc.setLocalDescription(answer);
        ws.send(JSON.stringify({ type: "answer", answer, name: username, target: peerName, room: roomId }));
    }

    // Recording controls
    function startRecording() {
        if (!localStream) return;
        recordedChunks = [];
        mediaRecorder = new MediaRecorder(localStream);
        mediaRecorder.ondataavailable = e => recordedChunks.push(e.data);
        mediaRecorder.onstop = uploadRecording;
        mediaRecorder.start();
        isRecording = true;
        document.getElementById("status").innerText = "Recording...";
    }

    function stopRecording() {
        if (mediaRecorder && mediaRecorder.state !== "inactive") {
            mediaRecorder.stop();
            isRecording = false;
            document.getElementById("status").innerText = "Recording stopped.";
        }
    }

    function uploadRecording() {
        if (!recordedChunks.length) return;
        const blob = new Blob(recordedChunks, { type: "video/webm" });
        const formData = new FormData();
        formData.append("video", blob, `interview-${Date.now()}.webm`);
        formData.append("room_id", roomId);

        fetch("/upload-recording", {
            method: "POST",
            headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
            body: formData
        });
    }

    function leaveRoom() {
        ws.send(JSON.stringify({ type: "leave", name: username, room: roomId }));
        uploadRecording();
        window.close();
    }


    function toggleAudio() {
      if (localStream) {
        const audioTrack = localStream.getAudioTracks()[0];
        audioTrack.enabled = !audioTrack.enabled;
        const micBtn = document.getElementById("micBtn");
        const micIcon = micBtn.querySelector("i");

        if (audioTrack.enabled) {
          micIcon.className = "fas fa-microphone";
          micBtn.classList.remove("inactive");
          micBtn.classList.add("active");
          document.getElementById("status").innerText = "Mic On";
        } else {
          micIcon.className = "fas fa-microphone-slash";
          micBtn.classList.remove("active");
          micBtn.classList.add("inactive");
          document.getElementById("status").innerText = "Mic Off";
        }
      }
    }

function toggleVideo() {
  if (localStream) {
    const videoTrack = localStream.getVideoTracks()[0];
    videoTrack.enabled = !videoTrack.enabled;
    const camBtn = document.getElementById("camBtn");
    const camIcon = camBtn.querySelector("i");

    if (videoTrack.enabled) {
      camIcon.className = "fas fa-video";
      camBtn.classList.remove("inactive");
      camBtn.classList.add("active");
      document.getElementById("status").innerText = "Camera On";
    } else {
      camIcon.className = "fas fa-video-slash";
      camBtn.classList.remove("active");
      camBtn.classList.add("inactive");
      document.getElementById("status").innerText = "Camera Off";
    }
  }
}

</script>

 <script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundle.min.js') }}"></script>
 <script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
<script>
  const boardSocket = io(`${window.location.protocol}//${window.location.hostname}:6001`, {
    transports: ["websocket"],
    secure: window.location.protocol === "https:"
  });

  const studentCanvas = document.getElementById("whiteboardCanvas");
  const studentCtx = studentCanvas.getContext("2d");

  const _employerVideoWrapper = document.getElementById("employerVideoWrapper");
  const _teacherVideoSmall = document.getElementById("teacherVideoSmall");


  boardSocket.emit("joinRoom", "{{ $room }}");



 // when teacher draws, reflect same on student canvas
boardSocket.on("draw", (data) => {
  studentCanvas.style.display = "block"; 
  _employerVideoWrapper.style.display="none";
  studentCtx.lineWidth = 2;
  studentCtx.lineCap = "round";
  studentCtx.strokeStyle = "#000";
  studentCtx.lineTo(data.x, data.y);
  studentCtx.stroke();
  studentCtx.moveTo(data.x, data.y);

   navigator.mediaDevices.getUserMedia({ video: true, audio: true })
        .then(stream => {
            localStream = stream;
            if (role === "teacher" || role === "admin") {
                addVideoElement(stream, "teacherVideoWrapper", " ", true);
            } else {
                addVideoElement(stream, "teacherVideoWrapper", " ", true);
                
            }
            ws.send(JSON.stringify({ type: "join", name: username, role: role, room: roomId }));
        });

      _teacherVideoSmall.style.display="block";  

});

// when teacher clears board
boardSocket.on("clearCanvas", () => {
  studentCtx.clearRect(0, 0, studentCanvas.width, studentCanvas.height);
});

  /* chat features */
  const chatSocket = io(`${window.location.protocol}//${window.location.hostname}:6001`, {
    transports: ["websocket"],
    secure: window.location.protocol === "https:"
  });

  const chatBox = document.getElementById("chatBox");
  const chatInput = document.getElementById("chatInput");
  const sendBtn = document.getElementById("sendChat");

  chatSocket.emit("joinRoom", "{{ $room }}");

  sendBtn.addEventListener("click", sendMessage);
  chatInput.addEventListener("keypress", function (e) {
    if (e.key === "Enter") sendMessage();
  });

  function sendMessage() {
    const message = chatInput.value.trim();
    if (!message) return;

    const msgData = {
      user: "{{ $username }}",
      role: "{{ $role }}",
      roomId: "{{ $room }}",
      message: message,
      time: new Date().toLocaleTimeString()
    };

    chatSocket.emit("chatMessage", msgData);
    chatInput.value = "";
  }

  chatSocket.on("chatMessage", (data) => {
    const div = document.createElement("div");
    div.innerHTML = `<strong>${data.user}:</strong> ${data.message} <span class="text-muted" style="font-size:0.8rem;">(${data.time})</span>`;
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight; 
  });


function toggleWhiteboard(isOpen) {
  const canvas = document.getElementById("whiteboardCanvas");
  const container = document.getElementById("videoContainer");

  if (isOpen) {
    canvas.style.display = "block";
    container.classList.add("whiteboard-active");
  } else {
    canvas.style.display = "none";
    container.classList.remove("whiteboard-active");
  }
}


</script>
 

</body>
</html>
