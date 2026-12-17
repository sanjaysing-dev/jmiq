/**
 * Common Vimeo Upload Utility
 * ----------------------------
 * Works for any form containing:
 * - <input name="video" type="file">
 * - <input name="video_option" value="upload-video"> radio option
 * - <input id="title"> and <textarea id="short_description">
 * - <input id="vimeoUrl" type="hidden"> (optional)
 * - A progress bar with #uploadProgressBar and #uploadProgressText
 * - A button with id="uploadVimeoBtn"
 *
 * Usage:
 *   initVimeoUploader({
 *      uploadButton: '#uploadVimeoBtn',
 *      saveButton: '#saveBtn',
 *      route: vimeoUploadRoute, // Laravel route (e.g. "{{ route('admin.skill.vimeo.upload-link') }}")
 *   });
 */

function initVimeoUploader(config) {
    const {
        uploadButton,
        saveButton,
        route
    } = config;

    const uploadBtn = document.querySelector(uploadButton);
    const saveBtn = document.querySelector(saveButton);
    const fileInput = document.querySelector('input[name="video"]');
    const titleInput = document.querySelector('#title');
    const descInput = document.querySelector('#short_description');
    const progressBar = document.querySelector('#uploadProgressBar');
    const progressText = document.querySelector('#uploadProgressText');
    let uploadedVimeoUrl = null;

    if (!uploadBtn || !saveBtn || !route) {
        console.error("VimeoUploader: Missing configuration or elements.");
        return;
    }

    // Disable Save when upload-video selected
    document.querySelectorAll('input[name="video_option"]').forEach((input) => {
        input.addEventListener('change', function () {
            if (this.value === 'upload-video') {
                saveBtn.disabled = true;
                uploadBtn.style.display = 'inline-block';
            } else {
                saveBtn.disabled = false;
                uploadBtn.style.display = 'none';
            }
        });
    });

    // 🎥 Upload button handler
    uploadBtn.addEventListener('click', async function () {
        const file = fileInput?.files[0];
        const title = titleInput?.value.trim();
        const desc = descInput?.value.trim();

        clearErrors();

        if (!title) return showError('title', 'Title is required.');
        if (!desc) return showError('short_description', 'Short Description is required.');
        if (!file) return showError('video', 'Please choose a video file.');

        uploadBtn.disabled = true;
        uploadBtn.textContent = 'Uploading...';
        progressBar.parentElement.style.display = 'block';
        progressText.style.display = 'block';
        progressText.textContent = 'Preparing Vimeo upload...';

        try {
            // 1️⃣ Request upload link from Laravel
            const res = await fetch(route, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: new URLSearchParams({
                    video_size: file.size,
                    video_name: file.name,
                    title: title,
                    description: desc
                })
            });

            const data = await res.json();
            if (!data.upload_link) throw new Error('Failed to get Vimeo upload link.');

            const uploadLink = data.upload_link;
            const videoUri = data.video_uri;
            const publicUrl = data.public_url || `https://vimeo.com${videoUri}`;

            // 2️⃣ Upload to Vimeo
            progressText.textContent = 'Uploading video to Vimeo...';
            await uploadToVimeo(uploadLink, file, progressBar);

            // 3️⃣ Finalizing
            progressBar.style.width = '100%';
            progressBar.textContent = '100%';
            progressText.textContent = 'Finalizing Vimeo upload...';

            toastr.success('Vimeo upload complete!');

            // 🧠 Store Vimeo URL and reset file input
            uploadedVimeoUrl = publicUrl;
            document.querySelector('#vimeoUrl')?.setAttribute('value', uploadedVimeoUrl);
            fileInput.value = '';
            fileInput.required = false;
            fileInput.disabled = true;

            progressText.innerHTML = '<span class="text-success">✅ Video uploaded successfully!</span>';
            uploadBtn.style.display = 'none';
            saveBtn.disabled = false;
        } catch (error) {
            console.error(error);
            toastr.error(error.message || 'Vimeo upload failed.');
        } finally {
            uploadBtn.disabled = false;
            uploadBtn.textContent = 'Upload to Vimeo';
        }
    });

    // 📦 Helper: Vimeo upload via TUS protocol
    function uploadToVimeo(uploadLink, file, progressBar) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open('PATCH', uploadLink, true);
            xhr.setRequestHeader('Tus-Resumable', '1.0.0');
            xhr.setRequestHeader('Upload-Offset', '0');
            xhr.setRequestHeader('Content-Type', 'application/offset+octet-stream');

            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) {
                    const percent = Math.round((e.loaded / e.total) * 100);
                    progressBar.style.width = `${percent}%`;
                    progressBar.textContent = `${percent}%`;
                }
            });

            xhr.onload = () => (xhr.status === 204 ? resolve() : reject(new Error(`Vimeo upload failed (status: ${xhr.status})`)));
            xhr.onerror = () => reject(new Error('Network error during Vimeo upload.'));
            xhr.send(file);
        });
    }

    // 🧹 Helper: clear field errors
    function clearErrors() {
        document.querySelectorAll('.error').forEach(e => e.textContent = '');
    }

    // ⚙️ Helper: show validation errors
    function showError(field, message) {
        const el = document.querySelector(`[name="${field}"]`);
       
        toastr.error(message, 'Validation Error', { timeOut: 4000, progressBar: true });
    }
}
