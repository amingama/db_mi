@php
    $dt = $settings['datetime'] ?? [];
    $tz = $dt['default_timezone'] ?? 'Asia/Dili';
    $df = $dt['date_format'] ?? 'd/m/Y';
    $tf = $dt['time_format'] ?? 'H:i';
    $now = \Carbon\Carbon::now($tz);
@endphp

<form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
    @csrf
    <input type="hidden" name="group" value="datetime">
    <input type="hidden" name="tab" value="data_oras">

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Fuso Oráriu & Padronizasaun</h6>

            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Timezone Padraun (Fuso Oráriu)</label>
                <select name="default_timezone" class="form-select">
                    <option value="Asia/Dili" {{ $tz == 'Asia/Dili' ? 'selected' : '' }}>Asia/Dili (Timor-Leste, GMT+9)</option>
                    <option value="UTC" {{ $tz == 'UTC' ? 'selected' : '' }}>UTC (Coordinated Universal Time)</option>
                    <option value="Asia/Jakarta" {{ $tz == 'Asia/Jakarta' ? 'selected' : '' }}>Asia/Jakarta (WIB, GMT+7)</option>
                    <option value="Europe/Lisbon" {{ $tz == 'Europe/Lisbon' ? 'selected' : '' }}>Europe/Lisbon (Portugal, WET)</option>
                    <option value="Australia/Darwin" {{ $tz == 'Australia/Darwin' ? 'selected' : '' }}>Australia/Darwin (ACST, GMT+9:30)</option>
                </select>
                <div class="form-text text-muted">Aplikasaun uza fuso oráriu ne'e atu rejista absénsia, agenda no audit logs.</div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark">Formatasaun Data</label>
                    <select name="date_format" class="form-select">
                        <option value="d/m/Y" {{ $df == 'd/m/Y' ? 'selected' : '' }}>dd/mm/yyyy ({{ $now->format('d/m/Y') }})</option>
                        <option value="Y-m-d" {{ $df == 'Y-m-d' ? 'selected' : '' }}>yyyy-mm-dd ({{ $now->format('Y-m-d') }})</option>
                        <option value="d F Y" {{ $df == 'd F Y' ? 'selected' : '' }}>dd Mês yyyy ({{ $now->format('d M Y') }})</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark">Formatasaun Oras</label>
                    <select name="time_format" class="form-select">
                        <option value="H:i" {{ $tf == 'H:i' ? 'selected' : '' }}>24 Oras: HH:mm ({{ $now->format('H:i') }})</option>
                        <option value="h:i A" {{ $tf == 'h:i A' ? 'selected' : '' }}>12 Oras: hh:mm AM/PM ({{ $now->format('h:i A') }})</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card rounded-4 border-0 shadow-sm p-4 bg-primary text-white text-center">
                <i class="bi bi-clock fs-1 text-warning mb-2"></i>
                <div class="small text-white-50 text-uppercase tracking-wider">Relójiu Ofisiál Timor-Leste (Live)</div>
                <h1 class="display-5 fw-bold font-monospace text-warning my-2" id="liveTimeDisplay">{{ $now->format('H:i:s') }}</h1>
                <div class="small fw-semibold text-white mb-2">{{ $now->translatedFormat('l, d F Y') }}</div>
                <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 font-monospace small">
                    Fuso: {{ $tz }} (GMT+9)
                </span>
            </div>
        </div>
    </div>

    <div class="border-top pt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Fuso & Data)
        </button>
    </div>
</form>

<script>
    setInterval(() => {
        const d = new Date();
        const el = document.getElementById('liveTimeDisplay');
        if (el) {
            el.innerText = d.toLocaleTimeString('pt-PT', { timeZone: 'Asia/Dili', hour12: false });
        }
    }, 1000);
</script>
