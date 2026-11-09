{{--
    Reusable file input with live preview + camera capture.
    Usage: <x-file-upload name="attachments[]" multiple accept="image/*,.pdf" />
    Selected files and camera photos are kept in one list and submitted through the same input.
--}}
@props([
    'name',
    'accept'   => 'image/*,.pdf',
    'multiple' => false,
    'help'     => null,
])

@php $uid = 'fu_' . \Illuminate\Support\Str::random(6); @endphp

<div class="file-upload" id="{{ $uid }}" data-multiple="{{ $multiple ? '1' : '0' }}">
    <input type="file" name="{{ $name }}" class="d-none fu-input" accept="{{ $accept }}" {{ $multiple ? 'multiple' : '' }}>
    {{-- Fallback for browsers without webcam access (e.g. non-HTTPS): opens the phone camera directly --}}
    <input type="file" class="d-none fu-capture" accept="image/*" capture="environment">

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-primary btn-sm fu-browse">
            <i class="fas fa-upload me-1"></i>Upload File{{ $multiple ? 's' : '' }}
        </button>
        <button type="button" class="btn btn-outline-success btn-sm fu-camera">
            <i class="fas fa-camera me-1"></i>Capture Photo
        </button>
    </div>
    @if($help)<div class="form-text">{{ $help }}</div>@endif

    <div class="fu-preview d-flex flex-wrap gap-2 mt-2"></div>
</div>

@once
@push('styles')
<style>
    .fu-item { width: 130px; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; background: #f8f9fa; position: relative; font-size: 0.72rem; }
    .fu-item .fu-thumb { width: 100%; height: 95px; object-fit: cover; display: block; background: #fff; }
    .fu-item .fu-icon { height: 95px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #dc3545; background: #fff; }
    .fu-item .fu-meta { padding: 4px 6px; }
    .fu-item .fu-name { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: 600; }
    .fu-item .fu-remove { position: absolute; top: 4px; right: 4px; width: 22px; height: 22px; padding: 0; line-height: 1; border-radius: 50%; }
    #fuCameraVideo { width: 100%; max-height: 60vh; background: #000; border-radius: 8px; }
</style>
@endpush

@push('scripts')
{{-- One shared camera modal for every upload field on the page --}}
<div class="modal fade" id="fuCameraModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-camera me-2"></i>Capture Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <video id="fuCameraVideo" autoplay playsinline muted></video>
                <canvas id="fuCameraCanvas" class="d-none"></canvas>
                <div id="fuCameraError" class="alert alert-warning d-none mt-2 mb-0"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary me-auto" id="fuCameraSwitch">
                    <i class="fas fa-sync-alt me-1"></i>Switch Camera
                </button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success text-white" id="fuCameraSnap">
                    <i class="fas fa-camera me-1"></i>Take Photo
                </button>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    const canUseWebcam = !!(window.isSecureContext && navigator.mediaDevices && navigator.mediaDevices.getUserMedia);
    const modalEl = document.getElementById('fuCameraModal');
    const video   = document.getElementById('fuCameraVideo');
    const canvas  = document.getElementById('fuCameraCanvas');
    const errBox  = document.getElementById('fuCameraError');
    let stream = null, facing = 'environment', activeWidget = null;

    function formatSize(b) {
        if (b < 1024) return b + ' B';
        if (b < 1048576) return (b / 1024).toFixed(1) + ' KB';
        return (b / 1048576).toFixed(1) + ' MB';
    }

    function initWidget(root) {
        const input    = root.querySelector('.fu-input');
        const capture  = root.querySelector('.fu-capture');
        const preview  = root.querySelector('.fu-preview');
        const multiple = root.dataset.multiple === '1';
        let files = [];

        // Push our file list back into the real input so it is submitted with the form
        function sync() {
            const dt = new DataTransfer();
            files.forEach(f => dt.items.add(f));
            input.files = dt.files;
            render();
        }

        function add(newFiles) {
            newFiles = Array.from(newFiles);
            files = multiple ? files.concat(newFiles) : newFiles.slice(0, 1);
            sync();
        }

        function render() {
            preview.innerHTML = '';
            files.forEach((f, i) => {
                const item = document.createElement('div');
                item.className = 'fu-item';
                const isImage = f.type.startsWith('image/');
                const media = isImage
                    ? `<img class="fu-thumb" src="${URL.createObjectURL(f)}" alt="">`
                    : `<div class="fu-icon"><i class="fas fa-file-${f.type === 'application/pdf' ? 'pdf' : 'alt'}"></i></div>`;
                item.innerHTML = media +
                    `<div class="fu-meta"><div class="fu-name" title="${f.name}">${f.name}</div>
                     <div class="text-muted">${formatSize(f.size)}</div></div>
                     <button type="button" class="btn btn-danger btn-sm fu-remove" title="Remove"><i class="fas fa-times"></i></button>`;
                if (isImage) item.querySelector('img').addEventListener('click', () => window.open(URL.createObjectURL(f)));
                item.querySelector('.fu-remove').addEventListener('click', () => { files.splice(i, 1); sync(); });
                preview.appendChild(item);
            });
        }

        // The hidden input's own change replaces its FileList, so read then rebuild from our list
        input.addEventListener('change', () => {
            const picked = Array.from(input.files).filter(f => !files.includes(f));
            add(picked);
        });
        capture.addEventListener('change', () => { add(capture.files); capture.value = ''; });
        root.querySelector('.fu-browse').addEventListener('click', () => input.click());
        root.querySelector('.fu-camera').addEventListener('click', () => {
            if (!canUseWebcam) { capture.click(); return; }
            activeWidget = { add };
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
        root.closest('form')?.addEventListener('reset', () => { files = []; sync(); });
    }

    async function startCamera() {
        stopCamera();
        errBox.classList.add('d-none');
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: facing }, audio: false });
            video.srcObject = stream;
        } catch (e) {
            errBox.textContent = 'Camera not available: ' + e.message;
            errBox.classList.remove('d-none');
        }
    }
    function stopCamera() {
        if (stream) stream.getTracks().forEach(t => t.stop());
        stream = null;
    }

    modalEl.addEventListener('shown.bs.modal', startCamera);
    modalEl.addEventListener('hidden.bs.modal', stopCamera);
    document.getElementById('fuCameraSwitch').addEventListener('click', () => {
        facing = facing === 'environment' ? 'user' : 'environment';
        startCamera();
    });
    document.getElementById('fuCameraSnap').addEventListener('click', () => {
        if (!stream || !activeWidget) return;
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        canvas.toBlob(blob => {
            const stamp = new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19);
            activeWidget.add([new File([blob], `camera-${stamp}.jpg`, { type: 'image/jpeg' })]);
            bootstrap.Modal.getInstance(modalEl).hide();
        }, 'image/jpeg', 0.9);
    });

    document.querySelectorAll('.file-upload').forEach(initWidget);
})();
</script>
@endpush
@endonce
