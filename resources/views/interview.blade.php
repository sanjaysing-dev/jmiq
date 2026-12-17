<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Interview Room - {{ $username }}</title>
  <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    .bg-light {
      --bs-bg-opacity: 1;
      /* background-color: rgba(var(--bs-light-rgb), var(--bs-bg-opacity)) !important; */
      background: #3d4754 !important;
    }
    .box {
      margin-bottom: 20px;
    }
    h6.mb-2 {
      color: #fff;
    }
    h6 {
      color: #fff;
    }
    .video-label {
      color: #fff;
      display: none;
    }
    .video-box video {
      width: 100%;
      height: 250px;
      border-radius: unset !important;
      background: #000;
      object-fit: cover;
    }
    .video-label {
      font-size: 13px;
      font-weight: bold;
      margin-top: 5px;
      text-align: center;
    }
    .feedback-box {
      border-radius: 8px;
    }
    ._instruct {
      border: 1px solid #fff;
      padding: 5px 10px 0 10px;
    }
    .job-instruction {
      word-wrap: break-word;     /* breaks long words */
      overflow-wrap: break-word; /* modern alternative */
      font-size: 1rem;           /* adjust size if needed */
      line-height: 1.6;          /* better readability */
      padding: 5px 0;            /* breathing room */
      color: #000;
    }
    ._home_logo {
      width: 200px;
      padding: 5px 0px 0px 20px;
    }
    /* Control buttons (round like your screenshot) */
    .controls {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 12px;
    }

    .control-btn {
      width: 50px;
      height: 50px;
      border: none;
      border-radius: 50%;
      font-size: 22px;
      color: white;
      cursor: pointer;
      transition: all 0.2s ease;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .control-btn.blue {
      background-color: #007bff;
    }

    .control-btn.red {
      background-color: #dc3545;
    }

    .control-btn:hover {
      opacity: 0.85;
      transform: scale(1.05);
    }

    .modal-header {
      border-bottom: none;
    }
    /* Custom modal size & center alignment */
    .custom-modal {
      max-width: 50%; /* half the page width */
      margin: auto; /* center horizontally */
    }

    /* Modal content appearance */
    .modal-content {
      border-radius: 10px;
    }

    /* Optional styling for instructions text */
    .job-instruction {
      line-height: 1.6;
      font-size: 1rem;
    }
    .modal-content {
      width: 85% !important;
    }
    /* Employer video smaller height */
    #employerVideoWrapper video {
      height: 150px !important;
    }
  </style>
</head>
<body class="bg-light">
<a href="http://127.0.0.1:8000"><img src="https://justmyiq.com/public/logo.png" class="_home_logo"></a>
<div class="p-4">
  <div class="row">
    <!-- Left side: Jobseeker -->
    <div class="col-md-8">
      <div class="box video-box">
        <h6 class="mb-2">Jobseeker</h6>
        <div id="jobseekerVideoWrapper"></div>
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

    <!-- Right side: Employer -->
    <div class="col-md-4">
      <div class="box video-box">
        <h6 class="mb-2">Employer</h6>
        <div id="employerVideoWrapper"></div>
      </div>

      @if($role === 'company' || $role === 'admin')
        <!-- Employer/Admin gives feedback to Jobseeker -->
        <div class="feedback-box mt-4">
          <form method="POST" action="{{ route('feedback.store') }}">
            @csrf
            <input type="hidden" name="receiver_role" value="jobseeker">
            <input type="hidden" name="room_id" value="{{ $room }}">
            <textarea name="feedback" class="form-control mb-2" rows="3" placeholder="Write feedback..." required></textarea>
            <select name="interview_status" class="form-control mb-2" required>
              <option value="">Update Status</option>
              <option value="shortlisted">Shortlisted</option>
              <option value="rejected">Rejected</option>
              <option value="hold">Hold</option>
            </select>  <br> 
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      @else
        <!-- Jobseeker gives feedback to Employer -->
        <div class="feedback-box mt-4">
          <form method="POST" action="{{ route('feedback.store') }}">
            @csrf
            <input type="hidden" name="receiver_role" value="employer">
            <input type="hidden" name="room_id" value="{{ $room }}">
            <textarea name="feedback" class="form-control mb-2" rows="3" placeholder="Write feedback for employer..."></textarea>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      @endif

      <!-- 🆕 Key Instructions Button -->
      <button type="button" class="mt-4 btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#instructionModal">
        📘 View Key Instructions
      </button>
    </div>
  </div>
</div>

<!-- 🆕 Key Instructions Modal -->
<div class="modal fade" id="instructionModal" tabindex="-1" aria-labelledby="instructionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered custom-modal">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white py-2">
        <h5 class="modal-title" id="instructionModalLabel">Key Instructions</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-dark">
        <p class="job-instruction mb-0">
          {!! nl2br(e($jobdata->job->instruction ?? 'No instructions provided.')) !!}
        </p>
      </div>
    </div>
  </div>
</div>

<!-- Controls -->
<div class="container mb-4">
  <div class="d-flex flex-wrap gap-2 justify-content-center">
    <div class="controls">
      @if(in_array($role, ['company', 'admin']))
        <button onclick="startRecording()" class="control-btn blue" title="Start Recording">
          <i class="fa-solid fa-compact-disc"></i>
        </button>
        <button onclick="stopRecording()" class="control-btn blue" title="Stop Recording">
          <i class="fa-solid fa-stop"></i>
        </button>
      @endif

      <button onclick="leaveRoom()" class="control-btn red" title="Leave Room">
        <i class="fa-solid fa-door-open"></i>
      </button>

      <button id="micBtn" onclick="toggleAudio()" class="control-btn blue" title="Mute/Unmute">
        <i class="fa-solid fa-microphone"></i>
      </button>

      <button id="videoBtn" onclick="toggleVideo()" class="control-btn blue" title="Video On/Off">
        <i class="fa-solid fa-video"></i>
      </button>
    </div>
    <div id="status" class="mt-2 text-success small"></div>
  </div>
</div>

<!-- Hidden canvas used only for recording both videos -->
<canvas id="recordCanvas" width="1280" height="720" style="display:none;"></canvas>

<script>
  const username = "{{ $username }}";
  const role = "{{ $role }}"; // "company", "admin", "jobseeker"
  const roomId = "{{ $room }}";

  let wsUrl = "wss://" + window.location.hostname + ":3000";
  const ws = new WebSocket(wsUrl);

  let localStream;
  let remoteStream;
  let localVideoEl;
  let remoteVideoEl;
  let peers = {};

  let mediaRecorder;
  let recordedChunks = [];
  let isRecording = false;
  let drawAnimationId;

  // Helper to add video and return the created element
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

      return video;
  }

  // Get media & place local video
  navigator.mediaDevices.getUserMedia({ video: true, audio: true })
      .then(stream => {
          localStream = stream;
          if (role === "company" || role === "admin") {
              localVideoEl = addVideoElement(stream, "employerVideoWrapper", username + " (You)", true);
          } else {
              localVideoEl = addVideoElement(stream, "jobseekerVideoWrapper", username + " (You)", true);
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
          // Save remoteStream once
          if (!remoteStream) {
              remoteStream = event.streams[0];
          }

          if (role === "company" || role === "admin") {
              remoteVideoEl = addVideoElement(event.streams[0], "jobseekerVideoWrapper", peerName);
          } else {
              remoteVideoEl = addVideoElement(event.streams[0], "employerVideoWrapper", peerName);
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

  // Start drawing loop for recording (side-by-side)
  function startCanvasDrawLoop(canvas, ctx) {
      const draw = () => {
          if (!isRecording) return;

          const w = canvas.width;
          const h = canvas.height;

          ctx.clearRect(0, 0, w, h);

          // Left: local
          if (localVideoEl && localVideoEl.readyState >= 2) {
              ctx.drawImage(localVideoEl, 0, 0, w / 2, h);
          }

          // Right: remote
          if (remoteVideoEl && remoteVideoEl.readyState >= 2) {
              ctx.drawImage(remoteVideoEl, w / 2, 0, w / 2, h);
          }

          drawAnimationId = requestAnimationFrame(draw);
      };

      draw();
  }

  // Recording controls (canvas capture)
  function startRecording() {
      if (!localVideoEl) return;

      const canvas = document.getElementById("recordCanvas");
      const ctx = canvas.getContext("2d");

      const canvasStream = canvas.captureStream(30); // 30 FPS

      // Build a combined stream: canvas video + audio tracks
      const mixedStream = new MediaStream();

      // Video from canvas
      canvasStream.getVideoTracks().forEach(track => mixedStream.addTrack(track));

      // Add local audio tracks
      if (localStream) {
          localStream.getAudioTracks().forEach(track => mixedStream.addTrack(track));
      }

      // Add remote audio tracks (if available)
      if (remoteStream) {
          remoteStream.getAudioTracks().forEach(track => mixedStream.addTrack(track));
      }

      recordedChunks = [];
      mediaRecorder = new MediaRecorder(mixedStream);

      mediaRecorder.ondataavailable = e => {
          if (e.data.size > 0) {
              recordedChunks.push(e.data);
          }
      };

      mediaRecorder.onstop = () => {
          cancelAnimationFrame(drawAnimationId);
          uploadRecording(); // will also redirect afterwards
      };

      isRecording = true;
      document.getElementById("status").innerText = "Recording...";
      startCanvasDrawLoop(canvas, ctx);
      mediaRecorder.start();
  }

  function stopRecording() {
      if (mediaRecorder && mediaRecorder.state !== "inactive") {
          isRecording = false;
          mediaRecorder.stop();
          document.getElementById("status").innerText = "Recording stopped.";
      }
  }

  // Redirect helper
  function redirectAfterRecording() {
      // change this to wherever you want to send them after leaving
      window.location.href = "/"; 
  }

  // Async upload that runs after recorder stops
  async function uploadRecording() {
      if (!recordedChunks.length) {
          redirectAfterRecording();
          return;
      }

      const blob = new Blob(recordedChunks, { type: "video/webm" });
      const formData = new FormData();
      formData.append("video", blob, `interview-${Date.now()}.webm`);
      formData.append("room_id", roomId);

      try {
          await fetch("/upload-recording", {
              method: "POST",
              headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
              body: formData
          });
      } catch (e) {
          console.error("Upload failed:", e);
      } finally {
          redirectAfterRecording();
      }
  }

  // Audio / Video / Leave
  function leaveRoom() {
      ws.send(JSON.stringify({ type: "leave", name: username, room: roomId }));

      if (isRecording) {
          // stopRecording -> mediaRecorder.onstop -> uploadRecording -> redirect
          stopRecording();
      } else {
          // Not recording; just redirect (any previous recording already uploaded on stop)
          redirectAfterRecording();
      }
  }

  function toggleAudio() {
      if (!localStream) return;
      const track = localStream.getAudioTracks()[0];
      if (!track) return;
      track.enabled = !track.enabled;
      const icon = document.getElementById("micBtn").querySelector("i");
      icon.className = track.enabled ? "fa-solid fa-microphone" : "fa-solid fa-microphone-slash";
      document.getElementById("status").innerText = track.enabled ? "Mic On" : "Mic Off";
  }

  function toggleVideo() {
      if (!localStream) return;
      const track = localStream.getVideoTracks()[0];
      if (!track) return;
      track.enabled = !track.enabled;
      const icon = document.getElementById("videoBtn").querySelector("i");
      icon.className = track.enabled ? "fa-solid fa-video" : "fa-solid fa-video-slash";
      document.getElementById("status").innerText = track.enabled ? "Camera On" : "Camera Off";
  }
</script>

<script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundle.min.js') }}"></script>
</body>
</html>
