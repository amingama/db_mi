@extends('layouts.app')

@section('page_title', 'Rejistu Foto Wajah (Face ID Enrollment)')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-person-bounding-box text-primary me-2"></i>Rejistu & Jestaun Foto Wajah (Face ID)
            </h3>
            <p class="text-muted small mb-0">
                Super Admin no Admin bele rejista, foti foto husi webcam/HP, ka atualiza foto oin funsionáriu atu sistema rekonhese oin durante absénsia dijitál.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('attendance.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Painél Absénsia
            </a>
            <a href="{{ route('funcionarios.create') }}" class="btn btn-primary rounded-pill px-3 shadow-sm">
                <i class="bi bi-person-plus-fill me-1"></i>Rejistu Funsionáriu Foun
            </a>
        </div>
    </div>

    <!-- Metric Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm bg-white p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Total Funsionáriu Ativu</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">{{ number_format($totalActive) }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm bg-white p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Wajah Rejistadu Ona (Enrolled)</span>
                        <h3 class="fw-bold text-success mt-1 mb-0">{{ number_format($totalEnrolled) }}</h3>
                        <small class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Prontu ba Face Scan</small>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-person-check-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm bg-white p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Wajah Seidauk Rejista (Mamuk)</span>
                        <h3 class="fw-bold text-warning mt-1 mb-0">{{ number_format($totalNotEnrolled) }}</h3>
                        <small class="text-muted"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Presiza foti foto</small>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-person-x-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search Form -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('attendance.face_enrollment.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0" placeholder="Buka naran, ID funsionáriu, kargu...">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <select name="departamento" class="form-select form-select-sm">
                        <option value="">-- Departamentu Hotu --</option>
                        @foreach($departamentos as $dep)
                            <option value="{{ $dep }}" {{ $departamento === $dep ? 'selected' : '' }}>{{ $dep }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Status Foto Wajah (Hotu) --</option>
                        <option value="enrolled" {{ $status === 'enrolled' ? 'selected' : '' }}>Rejistadu Ona (Iha Foto)</option>
                        <option value="not_enrolled" {{ $status === 'not_enrolled' ? 'selected' : '' }}>Seidauk Rejista (La Iha Foto)</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100 fw-bold">
                        <i class="bi bi-funnel-fill me-1"></i>Filtra
                    </button>
                    <a href="{{ route('attendance.face_enrollment.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill" title="Reset">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table of Employees -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-list-check me-2 text-primary"></i>Lista Funsionáriu & Foto Oin (Face ID)</h5>
            <span class="badge bg-light text-dark border px-3 py-2">
                Hatudu {{ $funcionarios->firstItem() ?? 0 }} - {{ $funcionarios->lastItem() ?? 0 }} husi {{ $funcionarios->total() }} funsionáriu
            </span>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th style="width: 80px;">Foto Oin</th>
                            <th>Naran & ID</th>
                            <th>Kargu & Pozisaun</th>
                            <th>Departamentu</th>
                            <th>Status Face ID</th>
                            <th class="text-end" style="width: 200px;">Aksaun Super Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($funcionarios as $f)
                            @php
                                $hasPhoto = !empty($f->fotografia) && file_exists(public_path($f->fotografia));
                                $photoUrl = $hasPhoto ? asset($f->fotografia) : 'https://ui-avatars.com/api/?name=' . urlencode($f->naran_kompletu) . '&size=128&background=e2e8f0&color=475569';
                            @endphp
                            <tr id="row-funcionario-{{ $f->id }}">
                                <td>
                                    <div class="position-relative d-inline-block">
                                        <img id="thumb-{{ $f->id }}" src="{{ $photoUrl }}" alt="{{ $f->naran_kompletu }}" class="rounded-3 shadow-sm border border-2 {{ $hasPhoto ? 'border-success' : 'border-warning' }} object-fit-cover" style="width: 54px; height: 64px;">
                                        @if($hasPhoto)
                                            <span class="position-absolute bottom-0 end-0 bg-success text-white rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 18px; height: 18px; font-size: 10px;" title="Face ID Ativu">
                                                <i class="bi bi-check-lg"></i>
                                            </span>
                                        @else
                                            <span class="position-absolute bottom-0 end-0 bg-warning text-dark rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 18px; height: 18px; font-size: 10px;" title="Seidauk Rejista">
                                                <i class="bi bi-exclamation"></i>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $f->naran_kompletu }}</div>
                                    <small class="text-muted font-monospace"><i class="bi bi-card-text me-1"></i>ID: {{ $f->numero_id }}</small>
                                </td>
                                <td>
                                    <div class="text-dark small fw-semibold">{{ $f->kargo_actual ?? $f->cargo ?? 'Sem Cargo' }}</div>
                                    <small class="text-muted">{{ $f->relasaun_juridiku ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="small text-secondary">{{ $f->departamento ?? '-' }}</div>
                                    <small class="text-muted">{{ $f->diresaun_nacional ?? $f->diresaun_geral ?? '' }}</small>
                                </td>
                                <td>
                                    <span id="badge-status-{{ $f->id }}">
                                        @if($hasPhoto)
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success fw-semibold px-2 py-1">
                                                <i class="bi bi-check-circle-fill me-1"></i>Rejistadu (Face ID)
                                            </span>
                                        @else
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning fw-semibold px-2 py-1">
                                                <i class="bi bi-clock-history me-1"></i>Seidauk Rejista
                                            </span>
                                        @endif
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="openEnrollFaceModal({{ $f->id }}, '{{ addslashes($f->naran_kompletu) }}', '{{ $f->numero_id }}', '{{ $hasPhoto ? asset($f->fotografia) : '' }}')">
                                            <i class="bi bi-camera-fill me-1"></i>{{ $hasPhoto ? 'Troka Foto' : 'Rejista Oin' }}
                                        </button>
                                        <a href="{{ route('funcionarios.edit', $f->id) }}" class="btn btn-sm btn-outline-secondary rounded-circle p-2" title="Hadi'a Perfil Kompletu" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-person-x fs-1 d-block mb-2 text-secondary"></i>
                                    La hetan dadus funsionáriu tuir filtru ne'ebé hili.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 d-flex justify-content-center">
                {{ $funcionarios->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Quick Face Enrollment Modal with Live Webcam & Native HP Camera -->
<div class="modal fade" id="enrollFaceModal" tabindex="-1" aria-labelledby="enrollFaceModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 bg-primary text-white p-4">
                <div>
                    <h5 class="modal-title fw-bold mb-1" id="enrollFaceModalLabel">
                        <i class="bi bi-person-bounding-box me-2"></i>Matrikula / Rejista Foto Wajah (Face ID)
                    </h5>
                    <p class="mb-0 small text-white-50">Foti foto direta husi webcam laptop ka telemóvel atu uza ba verifikasaun absénsia</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="stopEnrollWebcam()"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Employee Summary Banner -->
                <div class="p-3 bg-light rounded-3 border mb-4 d-flex align-items-center gap-3">
                    <img id="modalEmpThumb" src="" alt="Thumbnail" class="rounded-3 border border-2 border-white shadow-sm object-fit-cover" style="width: 58px; height: 68px;">
                    <div>
                        <h6 class="fw-bold mb-1 text-dark" id="modalEmpName">-</h6>
                        <div class="text-muted small font-monospace"><i class="bi bi-card-text me-1"></i>ID Funsionáriu: <span id="modalEmpId">-</span></div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Left: Camera Preview Stream -->
                    <div class="col-md-7">
                        <div class="border rounded-4 p-3 bg-dark text-white text-center position-relative" style="overflow: hidden;">
                            <div class="face-camera-box position-relative mx-auto rounded-3" style="width: 100%; height: 280px; background: #111; overflow: hidden;">
                                <!-- Face Guide Oval -->
                                <div class="face-oval-guide position-absolute top-50 start-50 translate-middle rounded-circle border border-3 border-warning" style="width: 160px; height: 210px; z-index: 5; pointer-events: none; box-shadow: 0 0 0 9999px rgba(0,0,0,0.45);">
                                    <div class="position-absolute top-0 start-50 translate-middle-x badge bg-warning text-dark font-monospace small px-2 py-1 mt-2">
                                        <i class="bi bi-person-bounding-box me-1"></i>Fatin Oin
                                    </div>
                                </div>

                                <video id="enrollWebcamVideo" autoplay playsinline webkit-playsinline muted style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></video>
                                <canvas id="enrollCanvas" class="d-none"></canvas>
                                <img id="enrollSnapshotPreview" src="" class="w-100 h-100 position-absolute top-0 start-0 d-none" style="object-fit: cover; z-index: 8;" alt="Snapshot Preview">
                            </div>

                            <input type="file" id="enrollNativeCameraInput" accept="image/*" capture="user" class="d-none">

                            <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                                <button type="button" class="btn btn-primary rounded-pill btn-sm px-3 fw-bold shadow-sm" id="btnEnrollTakeSnapshot" onclick="takeEnrollSnapshot()">
                                    <i class="bi bi-camera-fill me-1"></i>Foti Snapshot
                                </button>
                                <button type="button" class="btn btn-warning text-dark rounded-pill btn-sm px-3 fw-bold shadow-sm" onclick="triggerEnrollNativeCamera()">
                                    <i class="bi bi-phone-fill me-1"></i>Kamera HP
                                </button>
                                <button type="button" class="btn btn-outline-light rounded-pill btn-sm px-2" onclick="switchEnrollCamera()" title="Muda Kamera">
                                    <i class="bi bi-arrow-repeat"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger rounded-pill btn-sm px-3 d-none" id="btnEnrollRetake" onclick="retakeEnrollSnapshot()">
                                    <i class="bi bi-trash me-1"></i>Foti Fali
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Option to upload file + Instructions -->
                    <div class="col-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-cloud-arrow-up-fill text-primary me-2"></i>Ka Upload File Foto</h6>
                            <p class="text-muted small mb-2">Se la uza webcam, bele upload file foto pas (3x4) husi komputadór:</p>
                            <input type="file" id="enrollFileInput" class="form-control form-control-sm mb-3" accept="image/jpeg,image/png,image/jpg,image/webp">

                            <div class="alert alert-info border-0 rounded-3 p-3 small mb-0">
                                <strong class="d-block mb-1"><i class="bi bi-info-circle-fill me-1"></i>Diresaun Face ID:</strong>
                                <ul class="ps-3 mb-0" style="font-size: 0.78rem;">
                                    <li>Oin tenke hateke loos ba kamera.</li>
                                    <li>Labele uza ókulus metan ka máskara.</li>
                                    <li>Naroman sufisiente no oin klarak iha oval.</li>
                                    <li>Foto ne'e sei sai baze ba rekonhesimentu oin (face scan matching).</li>
                                </ul>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex gap-2">
                            <button type="button" class="btn btn-secondary rounded-pill w-50" data-bs-dismiss="modal" onclick="stopEnrollWebcam()">Kansela</button>
                            <button type="button" class="btn btn-success rounded-pill w-50 fw-bold shadow-sm" id="btnSaveEnrollFace" onclick="submitFaceEnrollment()">
                                <i class="bi bi-check-circle-fill me-1"></i>Rai Foto Oin
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentEnrollFuncId = null;
let enrollStream = null;
let currentEnrollFacingMode = 'user';
let capturedEnrollBase64 = null;

function openEnrollFaceModal(id, name, empId, photoUrl) {
    currentEnrollFuncId = id;
    capturedEnrollBase64 = null;

    document.getElementById('modalEmpName').textContent = name;
    document.getElementById('modalEmpId').textContent = empId;
    
    const fallback = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&size=128&background=e2e8f0&color=475569`;
    document.getElementById('modalEmpThumb').src = photoUrl ? photoUrl : fallback;

    // Reset controls
    document.getElementById('enrollFileInput').value = '';
    document.getElementById('enrollSnapshotPreview').classList.add('d-none');
    document.getElementById('btnEnrollRetake').classList.add('d-none');
    document.getElementById('btnEnrollTakeSnapshot').classList.remove('d-none');

    const modalEl = document.getElementById('enrollFaceModal');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    // Start webcam
    setTimeout(() => {
        startEnrollWebcam();
    }, 400);
}

async function startEnrollWebcam() {
    stopEnrollWebcam();
    const video = document.getElementById('enrollWebcamVideo');
    if (!video) return;

    try {
        const constraints = {
            video: {
                facingMode: currentEnrollFacingMode,
                width: { ideal: 640 },
                height: { ideal: 480 }
            },
            audio: false
        };

        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            enrollStream = await navigator.mediaDevices.getUserMedia(constraints);
        } else {
            throw new Error("getUserMedia not supported");
        }

        video.srcObject = enrollStream;
        await video.play();
    } catch (err) {
        console.warn("Enroll webcam error:", err);
        // Fallback simple video
        try {
            enrollStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            video.srcObject = enrollStream;
            await video.play();
        } catch (e2) {
            console.error("Webcam completely unavailable:", e2);
        }
    }
}

function stopEnrollWebcam() {
    if (enrollStream) {
        enrollStream.getTracks().forEach(t => t.stop());
        enrollStream = null;
    }
    const video = document.getElementById('enrollWebcamVideo');
    if (video) video.srcObject = null;
}

function switchEnrollCamera() {
    currentEnrollFacingMode = (currentEnrollFacingMode === 'user') ? 'environment' : 'user';
    startEnrollWebcam();
}

function triggerEnrollNativeCamera() {
    const input = document.getElementById('enrollNativeCameraInput');
    if (input) input.click();
}

// Native camera input listener
document.addEventListener("DOMContentLoaded", function () {
    const nativeInput = document.getElementById('enrollNativeCameraInput');
    if (nativeInput) {
        nativeInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (evt) {
                capturedEnrollBase64 = evt.target.result;
                const preview = document.getElementById('enrollSnapshotPreview');
                preview.src = capturedEnrollBase64;
                preview.classList.remove('d-none');
                document.getElementById('btnEnrollRetake').classList.remove('d-none');
                document.getElementById('btnEnrollTakeSnapshot').classList.add('d-none');
                stopEnrollWebcam();
            };
            reader.readAsDataURL(file);
        });
    }

    const fileInput = document.getElementById('enrollFileInput');
    if (fileInput) {
        fileInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (evt) {
                capturedEnrollBase64 = evt.target.result;
                const preview = document.getElementById('enrollSnapshotPreview');
                preview.src = capturedEnrollBase64;
                preview.classList.remove('d-none');
                document.getElementById('btnEnrollRetake').classList.remove('d-none');
                document.getElementById('btnEnrollTakeSnapshot').classList.add('d-none');
                stopEnrollWebcam();
            };
            reader.readAsDataURL(file);
        });
    }
});

function takeEnrollSnapshot() {
    const video = document.getElementById('enrollWebcamVideo');
    const canvas = document.getElementById('enrollCanvas');
    const preview = document.getElementById('enrollSnapshotPreview');
    if (!video || !canvas || !preview) return;

    const w = video.videoWidth || 640;
    const h = video.videoHeight || 480;

    canvas.width = w;
    canvas.height = h;
    const ctx = canvas.getContext('2d');

    // Flip horizontally to match selfie mirroring
    ctx.translate(w, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0, w, h);

    capturedEnrollBase64 = canvas.toDataURL('image/jpeg', 0.9);
    preview.src = capturedEnrollBase64;
    preview.classList.remove('d-none');

    document.getElementById('btnEnrollRetake').classList.remove('d-none');
    document.getElementById('btnEnrollTakeSnapshot').classList.add('d-none');
    stopEnrollWebcam();
}

function retakeEnrollSnapshot() {
    capturedEnrollBase64 = null;
    document.getElementById('enrollSnapshotPreview').classList.add('d-none');
    document.getElementById('btnEnrollRetake').classList.add('d-none');
    document.getElementById('btnEnrollTakeSnapshot').classList.remove('d-none');
    startEnrollWebcam();
}

async function submitFaceEnrollment() {
    if (!currentEnrollFuncId) {
        alert("Favor hili funsionáriu uluk.");
        return;
    }

    const fileInput = document.getElementById('enrollFileInput');
    let hasUpload = (fileInput && fileInput.files && fileInput.files.length > 0);

    if (!capturedEnrollBase64 && !hasUpload) {
        alert("Favor foti snapshot ka hili file foto oin uluk.");
        return;
    }

    const btn = document.getElementById('btnSaveEnrollFace');
    btn.disabled = true;
    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span>Rai hela...`;

    try {
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('funcionario_id', currentEnrollFuncId);

        if (hasUpload) {
            formData.append('fotografia', fileInput.files[0]);
        } else if (capturedEnrollBase64) {
            formData.append('photo_data', capturedEnrollBase64);
        }

        const resp = await fetch('{{ route("attendance.enroll_face") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const res = await resp.json();

        if (resp.ok && res.success) {
            // Update row UI
            const thumb = document.getElementById(`thumb-${currentEnrollFuncId}`);
            if (thumb && res.photo_url) {
                thumb.src = res.photo_url;
                thumb.classList.remove('border-warning');
                thumb.classList.add('border-success');
            }

            const badge = document.getElementById(`badge-status-${currentEnrollFuncId}`);
            if (badge) {
                badge.innerHTML = `<span class="badge bg-success bg-opacity-10 text-success border border-success fw-semibold px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Rejistadu (Face ID)</span>`;
            }

            const modalEl = document.getElementById('enrollFaceModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
            stopEnrollWebcam();

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Susessu!',
                    text: res.message || 'Foto oin funsionáriu salva ho susessu!',
                    timer: 2500,
                    showConfirmButton: false
                });
            } else {
                alert(res.message || 'Foto oin funsionáriu salva ho susessu!');
            }
        } else {
            alert(res.message || 'Iha erru ruma bainhira rai foto oin.');
        }
    } catch (err) {
        console.error(err);
        alert("Erru rede ka fallu iha submisaun foto.");
    } finally {
        btn.disabled = false;
        btn.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Rai Foto Oin`;
    }
}
</script>
@endpush
