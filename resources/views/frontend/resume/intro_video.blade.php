@extends('frontend.layouts.master')
@section('title', __('Intro-video-record'))
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    html, body {
        overflow-x: hidden !important;
        overflow-y: auto !important;
    }
    #timer {
        font-weight: bold;
        color: green;
    }
    #videoLoader {
        padding: 20px;
    }
    #deleteLoader {
    display: block;
    margin: 0 auto;
}

</style>

<section class="py-5">
    <div class="container-fluid">
        <div class="row">
            @include('frontend.profile.sidebar')

            <div class="col-md-8">
                <div class="container py-4">
                    <h3 class="mb-4">Upload or Record Your Introduction Video</h3>

                    <div id="successMessage" class="alert alert-success d-none" role="alert">
                        Video uploaded successfully!
                    </div>

                    <div class="card border-0 shadow-sm mb-4 rounded-3 overflow-hidden">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-3 bg-light d-flex justify-content-center align-items-center" style="min-height: 160px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#0d6efd" class="bi bi-camera-video-fill" viewBox="0 0 16 16">
                                    <path d="M0 5a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v.5l3-1.5v7l-3-1.5V11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V5z"/>
                                </svg>
                            </div>
                            <div class="col-md-7 p-4">
                                <h5 class="fw-bold mb-2">Video profile</h5>
                                <p class="mb-1 text-muted small">Improve your hiring chances by <strong>30%</strong> by adding a video</p>
                                <p class="mb-2 text-muted small">Recruiters prefer candidates with a video profile</p>
                                <button id="showVideoOptions" class="btn btn-outline-dark d-flex align-items-center px-4 py-2 rounded-3 shadow-sm">
                                    <i class="fas fa-video me-2 fs-5"></i>
                                    <strong>Add Video</strong>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="videoButtons" class="d-none">
                        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#recordModal">🎥 Record Video</button>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#uploadModal">📁 Upload Video</button>
                    </div>

                    <div id="uploadedVideoSection" class="mt-5">
                        @php $video = Auth::user()->videoIntro; @endphp
                        @if($video)
                            <h5 class="text-center mb-3">Your Uploaded Video:</h5>
                            <div class="d-flex justify-content-center my-4">
                                <iframe src="{{ $video->video_path }}" width="640" height="360" frameborder="0" allow="autoplay; fullscreen" allowfullscreen class="shadow rounded"></iframe>
                            </div>
                            <div class="d-flex flex-column align-items-center" style="width: 100%;">
    <button class="btn btn-danger mt-2" id="deleteVideoBtn">
        🗑️ Delete Video
    </button>
    <div id="deleteLoader" class="spinner-border text-primary d-none mt-2" role="status" style="width: 1.5rem; height: 1.5rem;">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>


                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Record Modal -->
<div class="modal fade" id="recordModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title">Record Introduction Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

               
                <video id="preview" autoplay muted class="w-100 rounded shadow mb-3" style="aspect-ratio: 16 / 9; object-fit: cover;"></video>
                <div id="timer">00:00</div>
                <div id="videoLoader" class="text-center d-none mt-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Uploading...</span>
                    </div>
                    <p class="mt-2 text-muted">Uploading video, please wait...</p>
                </div>
                <button id="startBtn" class="btn btn-primary">Start</button>
                <button id="stopBtn" class="btn btn-warning" disabled>Stop</button>
                <button id="uploadBtn" class="btn btn-success" disabled>Upload</button>

            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow rounded-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="uploadModalLabel">Upload a Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="mb-3">
                    <input type="file" id="fileInput" class="form-control mb-3" accept="video/*" style="height: 48px; font-size: 1rem;">
                </div>
                <div class="text-center">
                    <button id="uploadFileBtn" class="btn btn-success px-4">Upload</button>
                    <div id="videoLoader" class="text-center d-none mt-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Uploading...</span>
                        </div>
                        <p class="mt-2 text-muted">Uploading video, please wait...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
document.getElementById('showVideoOptions')?.addEventListener('click', () => {
    document.getElementById('videoButtons').classList.remove('d-none');
    document.getElementById('showVideoOptions').classList.add('d-none');
});

let mediaRecorder, recordedBlobs = [], stream, timerInterval, seconds = 0;
const preview = document.getElementById('preview');
const startBtn = document.getElementById('startBtn');
const stopBtn = document.getElementById('stopBtn');
const uploadBtn = document.getElementById('uploadBtn');
const uploadFileBtn = document.getElementById('uploadFileBtn');
const fileInput = document.getElementById('fileInput');
const timerDisplay = document.getElementById('timer');
const uploadedVideoSection = document.getElementById('uploadedVideoSection');
const successMessage = document.getElementById('successMessage');
const videoLoader = document.getElementById('videoLoader');

function resetModalState() {
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('overflow');
    document.body.style.removeProperty('padding-right');
    document.documentElement.style.removeProperty('overflow');
}

function startTimer() {
    seconds = 0;
    timerDisplay.textContent = "00:00";
    timerInterval = setInterval(() => {
        seconds++;
        const mins = String(Math.floor(seconds / 60)).padStart(2, '0');
        const secs = String(seconds % 60).padStart(2, '0');
        timerDisplay.textContent = `${mins}:${secs}`;
    }, 1000);
}

function stopTimer() {
    clearInterval(timerInterval);
}

startBtn.addEventListener('click', async () => {
    stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
    preview.srcObject = stream;
    recordedBlobs = [];

    try {
        mediaRecorder = new MediaRecorder(stream, { mimeType: 'video/webm;codecs=vp8,opus' });
    } catch (e) {
        alert("Browser does not support recording: " + e.message);
        return;
    }

    mediaRecorder.ondataavailable = event => {
        if (event.data && event.data.size > 0) recordedBlobs.push(event.data);
    };

    mediaRecorder.onstop = () => {
        stream.getTracks().forEach(track => track.stop());
        startBtn.disabled = false;
        stopBtn.disabled = true;
        uploadBtn.disabled = false;
        stopTimer();
    };

    mediaRecorder.start();
    startBtn.disabled = true;
    stopBtn.disabled = false;
    uploadBtn.disabled = true;
    startTimer();
});

stopBtn.addEventListener('click', () => {
    if (mediaRecorder && mediaRecorder.state !== "inactive") mediaRecorder.stop();
});

uploadBtn.addEventListener('click', () => {
    const blob = new Blob(recordedBlobs, { type: 'video/webm' });
    const formData = new FormData();
    formData.append('video', blob, 'introduction.webm');
    uploadVideo(formData, 'recordModal');
});

uploadFileBtn.addEventListener('click', () => {
    const file = fileInput.files[0];
    if (!file) return alert("Please select a video file.");
    const formData = new FormData();
    formData.append('video', file);
    uploadVideo(formData, 'uploadModal');
});

function uploadVideo(formData, modalId) {
    videoLoader.classList.remove('d-none');
    fetch('{{ route("upload.video") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        videoLoader.classList.add('d-none');
        if (data.success) {
            const videoUrl = data.path;
            setTimeout(() => {
                uploadedVideoSection.innerHTML = `
                    <h5 class="text-center mb-3">Your Uploaded Video:</h5>
                    <div class="d-flex justify-content-center my-4">
                        <iframe src="${videoUrl}" width="640" height="360" frameborder="0" allow="autoplay; fullscreen" allowfullscreen class="shadow rounded"></iframe>
                    </div>
                    <div class="text-center position-relative">
                        <div id="deleteLoader" class="spinner-border text-primary d-none mb-2" role="status" style="width: 1.5rem; height: 1.5rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <button class="btn btn-danger mt-2" id="deleteVideoBtn">🗑️ Delete Video</button>
                    </div>
                `;
                setupDeleteHandler();
                successMessage.classList.remove('d-none');
                setTimeout(() => successMessage.classList.add('d-none'), 4000);

                const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
                if (modal) modal.hide();
                setTimeout(() => resetModalState(), 300);
            }, 600);
        } else {
            alert("Upload failed: " + (data.error || 'Unknown error'));
        }
    })
    .catch(() => {
        videoLoader.classList.add('d-none');
        alert("Upload failed.");
    });
}

function setupDeleteHandler() {
    const deleteBtn = document.getElementById('deleteVideoBtn');
    const deleteLoader = document.getElementById('deleteLoader');

    if (deleteBtn && deleteLoader) {
        deleteBtn.addEventListener('click', (e) => {
            e.preventDefault(); // Prevent form from submitting immediately

            if (!confirm("Are you sure you want to delete this video?")) return;

            // Show loader and disable button
            deleteLoader.classList.remove('d-none');
            deleteBtn.disabled = true;

            fetch('{{ route("delete.video") }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert("Error deleting video.");
                }
            })
            .catch(() => {
                alert("Error deleting video.");
            })
            .finally(() => {
                // Always hide loader and re-enable button
                deleteLoader.classList.add('d-none');
                deleteBtn.disabled = false;
            });
        });
    }
}

setupDeleteHandler();

document.getElementById('recordModal').addEventListener('hidden.bs.modal', () => {
    stopRecordingAndStream();
});

function stopRecordingAndStream() {
    if (mediaRecorder && mediaRecorder.state !== "inactive") {
        mediaRecorder.stop();
    }
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
        preview.srcObject = null;
    }

    startBtn.disabled = false;
    stopBtn.disabled = true;
    uploadBtn.disabled = true;
    stopTimer();
}
</script>
@endsection
