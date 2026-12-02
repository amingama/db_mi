@extends('layouts.app')

@section('title', 'Submisaun Haruka Ona ho Susesu')

@section('content')
<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white text-center">
                <!-- Top Header Banner -->
                <div class="p-5 text-white position-relative" style="background: linear-gradient(135deg, #0b3c68 0%, #157347 100%);">
                    <div class="display-3 mb-2 text-warning">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Submisaun Haruka Ona ho Susesu!</h3>
                    <p class="text-white-50 mb-0">
                        Obrigado barak ba ita-boot nia kontribuisaun ba dezenvolvimentu Ministério do Interior.
                    </p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <!-- Security / Anonymity Confirmation -->
                    <div class="alert alert-success border-0 rounded-3 mb-4 text-start d-flex align-items-center">
                        <i class="bi bi-shield-check-fill fs-3 text-success me-3"></i>
                        <div class="small">
                            <strong>100% Anónimu:</strong> Ita-boot nia identidade la rai iha sistema. Destinatáriu sei simu submisaun ne'e nu'udar <code>ANÓNIMU</code>.
                        </div>
                    </div>

                    <!-- Protocol & Tracking Token Box -->
                    <div class="bg-light border rounded-4 p-4 mb-4 text-start">
                        <h6 class="text-uppercase text-muted fw-bold small mb-3">Informasaun Segura ba Akompañamentu</h6>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-semibold mb-1">Númeru Protokolu Ofisiál:</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-hash text-primary"></i></span>
                                <input type="text" id="protocolInput" class="form-control font-monospace fw-bold bg-white text-primary fs-5" value="{{ $suggestion->protocol_number }}" readonly>
                                <button class="btn btn-outline-primary" type="button" onclick="copyToClipboard('protocolInput', 'btnProtoCopy')">
                                    <span id="btnProtoCopy"><i class="bi bi-clipboard me-1"></i>Kopia</span>
                                </button>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label text-muted small fw-semibold mb-1">Tracking Token Privadu (Xave Segredu):</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-key-fill text-warning"></i></span>
                                <input type="text" id="tokenInput" class="form-control font-monospace fw-bold bg-white text-dark small" value="{{ $suggestion->tracking_token }}" readonly>
                                <button class="btn btn-outline-warning text-dark" type="button" onclick="copyToClipboard('tokenInput', 'btnTokenCopy')">
                                    <span id="btnTokenCopy"><i class="bi bi-clipboard me-1"></i>Kopia</span>
                                </button>
                            </div>
                            <div class="form-text small mt-1">
                                <i class="bi bi-info-circle me-1"></i>Kopia no rai token ne'e ho segredu. Uza token ne'e bainhira ita hakarak akompaña resposta ka haruka klarifikasaun anónimu.
                            </div>
                        </div>
                    </div>

                    <!-- Details Summary -->
                    <div class="text-start mb-4">
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Títulu Submisaun:</span>
                                <span class="fw-semibold text-dark">{{ $suggestion->title }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Kategoria:</span>
                                <span class="badge bg-light text-dark border">{{ $suggestion->category_name }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Destinatáriu:</span>
                                <span class="fw-semibold text-primary">{{ $suggestion->recipient_title ?? ucwords(str_replace('_', ' ', $suggestion->recipient_level)) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Nivel Prioridade:</span>
                                @if($suggestion->priority === 'urjente')
                                    <span class="badge bg-danger">Urjente</span>
                                @elseif($suggestion->priority === 'importante')
                                    <span class="badge bg-warning text-dark">Importante</span>
                                @else
                                    <span class="badge bg-info text-dark">Normal</span>
                                @endif
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Data & Oras:</span>
                                <span class="text-muted">{{ $suggestion->created_at->format('d/m/Y H:i:s') }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('sugestaun.track', ['code' => $suggestion->tracking_token]) }}" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-clock-history me-1"></i> Akompaña Agora
                        </a>
                        <a href="{{ route('sugestaun.my_submissions') }}" class="btn btn-outline-dark rounded-pill px-4">
                            <i class="bi bi-person-fill-lock me-1"></i> Ha'u nia Submisaun
                        </a>
                        <a href="{{ route('sugestaun.create') }}" class="btn btn-warning fw-bold text-dark rounded-pill px-4">
                            <i class="bi bi-plus-circle me-1"></i> Haruka Foun
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyToClipboard(elementId, btnId) {
        const copyText = document.getElementById(elementId);
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value);

        const btn = document.getElementById(btnId);
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check-lg text-success me-1"></i>Kopiadu!';
        setTimeout(() => {
            btn.innerHTML = originalHtml;
        }, 2000);
    }
</script>
@endpush
@endsection
