@php
    $l = $settings['localization'] ?? [];
    $defLang = $l['default_language'] ?? 'tet';

    $languages = [
        'tet' => ['name' => 'Tetun (Lian Nasionál & Ofisiál)', 'flag' => '🇹🇱', 'code' => 'tet'],
        'pt' => ['name' => 'Português (Língua Oficial)', 'flag' => '🇵🇹', 'code' => 'pt'],
        'en' => ['name' => 'English (International Working Language)', 'flag' => '🇺🇸', 'code' => 'en'],
        'id' => ['name' => 'Bahasa Indonesia (Bahasa Kerja)', 'flag' => '🇮🇩', 'code' => 'id'],
    ];
@endphp

<form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
    @csrf
    <input type="hidden" name="group" value="localization">
    <input type="hidden" name="tab" value="lokalizasaun">

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-translate text-primary me-2"></i>Lian Padraun Sistema</h6>

            <div class="list-group rounded-4 border shadow-sm overflow-hidden mb-4">
                @foreach($languages as $code => $lang)
                    @php $isDef = ($defLang === $code); @endphp
                    <label class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3 cursor-pointer {{ $isDef ? 'bg-primary bg-opacity-10 border-primary' : '' }}">
                        <div class="d-flex align-items-center gap-3">
                            <span class="fs-4">{{ $lang['flag'] }}</span>
                            <div>
                                <div class="fw-bold text-dark">{{ $lang['name'] }}</div>
                                <small class="text-muted font-monospace">ISO Code: {{ $code }}</small>
                            </div>
                        </div>
                        <input class="form-check-input" type="radio" name="default_language" value="{{ $code }}" {{ $isDef ? 'checked' : '' }}>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card rounded-4 border p-4 bg-light shadow-sm">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle-fill text-info me-2"></i>Informasaun Multi-idioma</h6>
                <p class="text-muted small mb-3">
                    Sistema DB_MI no Agenda Ministru kria ho padraun primeira prioridade ba <strong>Lian Tetun</strong> no <strong>Português</strong> tuir Konstituisaun RDTL Artigu 13.
                </p>

                <div class="alert alert-warning border-0 rounded-3 small mb-0">
                    <i class="bi bi-check2-circle me-1"></i>
                    Bainhira troka lian padraun, mensajen validasaun, notifikasaun no kalendáriu sei adapta ba idioma ne'ebé hili.
                </div>
            </div>
        </div>
    </div>

    <div class="border-top pt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Konfigurasaun Lian)
        </button>
    </div>
</form>
