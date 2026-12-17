<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Live Class - {{ $username }}</title>
  <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">
  <!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  <style>
    .bg-light {
    background: #3d4754 !important;
     }
    .box {
      border-radius: 8px;
      padding: 5px;
      margin: -20px 0 0px 0;
      
    }
    .video-box video {
      width: 100%;
      height: 120px;
      border-radius: unset !important;
      background: #fff;
      object-fit: cover;
    }
    /* .teacher-live video{
        height: 370px !important;
    } */
    .video-label {
      font-size: 13px;
      font-weight: bold;
      margin-top: 5px;
      text-align: center;
      color: #fff;
    }
    .feedback-box {
      border: 1px solid #ccc;
      border-radius: 8px;
      padding: 15px;
      background: #fff;
      margin-bottom: 20px;
    }
    .job-instruction {
    white-space: pre-line;     /* keeps line breaks, wraps text */
    word-wrap: break-word;     /* breaks long words */
    overflow-wrap: break-word; /* modern alternative */
    font-size: 1rem;           /* adjust size if needed */
    line-height: 1.6;          /* better readability */
    padding: 5px 0;            /* breathing room */
}
.whiteboard-container {
    display: none;
    width: 100%;
    height: 300px;
    background: #f8f9fa;
    border: 1px solid #ccd0d3;
    border-radius: 5px;
    position: relative;
}
.teacher-live {
    position: relative;
}

.floating-video {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 180px !important;
    height: 120px !important;
    border-radius: 6px;
    z-index: 2000;
    background: #000;
}
#whiteboardCanvas {
    width: 100% !important;
    height: 300px !important;
}
.floating-video-box {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 160px !important;
    height: 110px !important;
    z-index: 5000;
    background: #000;
    border-radius: 8px;
    padding: 0;
    box-shadow: 0 0 12px rgba(0,0,0,0.4);
    overflow: hidden;
    cursor: grab;
}
.floating-video-box video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.whiteboard-container {
    position: relative !important; /* ✅ important for positioning */
}
.video-controls button i {
    color: #fff !important;
    font-size: 18px;
}
.video-controls {
    gap: 6px !important;
}
.whiteboard-icon.slash::after {
    content: "";
    position: absolute;
    width: 28px;
    height: 2.2px;
    background: #fff;
    top: 42%;
    left: -1px;
    transform: rotate(45deg);
}
.whiteboard-icon {
    position: relative;
}
#videoControls {
    position: relative;
    z-index: 9999; /* ✅ Always on top */
    margin-top: 10px !important; /* ✅ Add space from whiteboard */
}

#whiteboardContainer {
    margin-bottom: 20px !important;
}
._class_container{
    padding: 10px 20px 0px 20px;
    margin: 0 20px 0 20px;
    border-radius: 15px;
}
.h6, h6 {
    font-size: 1rem;
    color: #fff !important;
}
._home_logo{
    width: 200px;
    padding: 5px 0px 0px 20px;
}
.btn-icon {
  width: 45px;
  height: 45px;
  border-radius: 50%;          
  align-items: center;
  justify-content: center;
  background-color: #007bff;   
  border: none;
  color: #fff;
  font-size: 18px;
  transition: all 0.3s ease;
}
.btn-icon1 {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    align-items: center;
    justify-content: center;
    background-color: #F44336;
    border: none;
    color: #fff;
    font-size: 18px;
    transition: all 0.3s 
ease;
}
.btn-icon:active {
  transform: scale(0.95);
}
 .teacher-live video{
        height: 300px !important;
    }
    .video-box-small {
    width: 100%;
    height: 150px !important;
    margin-bottom: 10px;
}
.video-box-small video {
    height: 115px !important; /* shrink the actual video when in right column */
}

  </style>
</head>
<body class="bg-light">
<a href="{{url('/')}}"><img src="https://justmyiq.com/public/logo.png" class="_home_logo"></a>
<div class="my-4 _class_container">
  <div class="row">
    <!-- Left side: teacher -->
    <div class="col-md-9">
      <div id="videoContainer">
      <div class="box video-box teacher-live">
        <h6 id="lectureHeading" class="mb-2">{{ $liveClass->topic_title ?? '' }}</h6>
        <div id="employerVideoWrapper"></div>
      </div>
      </div>
      <div id="whiteboardContainer" class="whiteboard-container">
        <canvas id="whiteboardCanvas" width="800" height="400"></canvas>
        <button class="btn btn-sm btn-danger mt-2" id="clearBoard">🧹 Clear Board</button>

      </div>
      <!-- Controls -->
<div class="container">
  <div class="d-flex flex-wrap gap-2 justify-content-center">
    
   <div class="video-controls" id="videoControls">

    <!-- Whiteboard -->
    <button type="button" id="whiteboardBtn" class="btn btn-primary btn-sm btn-icon" title="Whiteboard">
      <i class="fas fa-chalkboard whiteboard-icon"></i>
    </button>

    @if(in_array($role, ['company', 'admin']))
    <!-- Recording Toggle -->
    <button id="recordBtn" onclick="toggleRecording()" class="btn btn-primary btn-sm btn-icon" title="Record">
        <i class="fa-solid fa-record-vinyl"></i>
    </button>
    @endif

    <!-- Leave Room -->
    <button onclick="leaveRoom()" class="btn btn-danger btn-sm btn-icon1" title="Leave Room">
        <i class="fas fa-door-open"></i>
    </button>

    <!-- Audio -->
    <button id="audioBtn" onclick="toggleAudio()" class="btn btn-primary btn-sm btn-icon" title="Mute / Unmute">
        <i class="fa-solid fa-microphone"></i>
    </button>

    <!-- Video -->
    <button id="videoBtn" onclick="toggleVideo()" class="btn btn-primary btn-sm btn-icon" title="Video On / Off">
        <i class="fa-solid fa-video"></i>
    </button>

</div>

  </div>

  <div id="status" class="text-center mt-2 text-white small"></div>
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

    <!-- Right side: student -->
    <div class="col-md-3 mt-4">
        <div class="box video-box">
          <div id="jobseekerVideoWrapper"></div>
        </div>
        <div class="box mt-2">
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
    const role = "{{ $role }}"; // "company", "admin", "jobseeker"
    const roomId = "{{ $room }}";

    let wsUrl =  "wss://" + window.location.hostname + ":3000";
    const ws = new WebSocket(wsUrl);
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

    // Audio / Video / Leave
    function leaveRoom() {
        ws.send(JSON.stringify({ type: "leave", name: username, room: roomId }));
        uploadRecording();
        window.close();
    }

    // ✅ Audio Toggle with Red Cross
function toggleAudio() {
    const audioTrack = localStream.getAudioTracks()[0];
    audioTrack.enabled = !audioTrack.enabled;

    const icon = document.querySelector("#audioBtn i");

    if (audioTrack.enabled) {
        icon.className = "fa-solid fa-microphone";
        icon.style.color = "";
        document.getElementById("audioBtn").title = "Mute Audio";
    } else {
        icon.className = "fa-solid fa-microphone-slash";
        icon.style.color = "red";
        document.getElementById("audioBtn").title = "Unmute Audio";
    }
}

// ✅ Video Toggle with Red Slash
function toggleVideo() {
    const videoTrack = localStream.getVideoTracks()[0];
    videoTrack.enabled = !videoTrack.enabled;

    const icon = document.querySelector("#videoBtn i");

    if (videoTrack.enabled) {
        icon.className = "fa-solid fa-video";
        icon.style.color = "";
        document.getElementById("videoBtn").title = "Turn Off Video";
    } else {
        icon.className = "fa-solid fa-video-slash";
        icon.style.color = "red";
        document.getElementById("videoBtn").title = "Turn On Video";
    }
}

   // ✅ Recording Toggle Button Function (FINAL)
function toggleRecording() {
    const icon = document.querySelector("#recordBtn i");

    if (isRecording) {
        stopRecording();
        icon.className = "fa-solid fa-record-vinyl";
        icon.style.color = "";
        document.getElementById("recordBtn").title = "Start Recording";
        document.getElementById("status").innerText = "Recording stopped.";
    } else {
        startRecording();
        icon.className = "fa-solid fa-square";
        icon.style.color = "red";
        document.getElementById("recordBtn").title = "Stop Recording";
        document.getElementById("status").innerText = "Recording...";
    }

    isRecording = !isRecording; // ✅ toggle state last
}

// ✅ Start Recording
function startRecording() {
    if (!localStream) return;

    recordedChunks = [];
    mediaRecorder = new MediaRecorder(localStream);

    mediaRecorder.ondataavailable = e => recordedChunks.push(e.data);
    mediaRecorder.onstop = uploadRecording;

    mediaRecorder.start();
}

// ✅ Safe Stop Recording (FINAL)
function stopRecording() {
    if (mediaRecorder && mediaRecorder.state === "recording") {
        mediaRecorder.stop();
    }
}


</script>

<!-- ✅ Whiteboard Socket.IO integration -->
<script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
<script>
  const boardSocket = io(`${window.location.protocol}//${window.location.hostname}:6001`, {
    transports: ["websocket"],
    secure: window.location.protocol === "https:"
  });

  const board = document.getElementById("whiteboardCanvas");
  const ctx = board.getContext("2d");
  let drawing = false;

  boardSocket.emit("joinRoom", "{{ $room }}");

  board.addEventListener("mousedown", (e) => {
    drawing = true;
    ctx.beginPath();
    draw(e);
  });

  board.addEventListener("mouseup", () => drawing = false);
  board.addEventListener("mousemove", draw);

 document.getElementById("clearBoard").addEventListener("click", () => {
    ctx.clearRect(0, 0, board.width, board.height);
    boardSocket.emit("clearCanvas", { roomId: "{{ $room }}", role: "{{ $role }}" });
});


  function draw(e) {
    if (!drawing) return;
    const rect = board.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;

    ctx.lineWidth = 2;
    ctx.lineCap = "round";
    ctx.strokeStyle = "#000";
    ctx.lineTo(x, y);
    ctx.stroke();
    ctx.moveTo(x, y);

    boardSocket.emit("draw", { x, y, roomId: "{{ $room }}" });
  }

  boardSocket.on("draw", (data) => {
    ctx.lineWidth = 2;
    ctx.lineCap = "round";
    ctx.strokeStyle = "#000";
    ctx.lineTo(data.x, data.y);
    ctx.stroke();
    ctx.moveTo(data.x, data.y);
  });

  boardSocket.on("clearCanvas", () => {
    ctx.clearRect(0, 0, board.width, board.height);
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
  
</script>
<script>
let boardActive = false;

document.getElementById("whiteboardBtn").addEventListener("click", function () {
    const videoContainer = document.getElementById("videoContainer");
    const whiteboard = document.getElementById("whiteboardContainer");
    const videoBox = document.querySelector(".teacher-live");
    const heading = document.getElementById("lectureHeading");
    const icon = this.querySelector("i");
    const studentCol = document.querySelector(".col-md-3"); // Right-side column
    const videoLabel = document.querySelector("#employerVideoWrapper .video-label"); 

    if (!videoBox) return;

    if (!boardActive) {
        whiteboard.style.display = "block";
        // Move teacher video to student column instead of whiteboard
        studentCol.insertBefore(videoBox, studentCol.firstChild);
        videoBox.classList.add("video-box-small"); // shrink class
        if(videoLabel) videoLabel.style.display = "none";
        heading.style.display = "none";
        icon.classList.add("slash"); 
        this.title = "Close Whiteboard";
        boardActive = true;
    } else {
        whiteboard.style.display = "none";
        videoContainer.appendChild(videoBox);
        videoBox.classList.remove("video-box-small");

    // Show label again
        if(videoLabel) videoLabel.style.display = "block";
        heading.style.display = "block";
        icon.classList.remove("slash");
        this.title = "Whiteboard";
        boardActive = false;
    }
});

</script>


 <script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundle.min.js') }}"></script>
</body>
</html>
