@php
    $srv = $extraData['serverInfo'] ?? [];
@endphp

<div>
    <!-- Server Specifications Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-4 border p-3 bg-light">
                <small class="text-muted">PHP Version</small>
                <h4 class="fw-bold text-dark mb-0">{{ $srv['php_version'] ?? PHP_VERSION }}</h4>
                <small class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Kompativel</small>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-4 border p-3 bg-light">
                <small class="text-muted">Laravel Framework</small>
                <h4 class="fw-bold text-danger mb-0">v{{ $srv['laravel_version'] ?? app()->version() }}</h4>
                <small class="text-muted">LTS Edition</small>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-4 border p-3 bg-light">
                <small class="text-muted">Database Engine</small>
                <h4 class="fw-bold text-primary mb-0">MySQL / MariaDB</h4>
                <small class="text-muted font-monospace">{{ $srv['db_version'] ?? 'v8.0+' }}</small>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-4 border p-3 bg-light">
                <small class="text-muted">Memory Limit</small>
                <h4 class="fw-bold text-warning text-dark mb-0">{{ $srv['memory_limit'] ?? '512M' }}</h4>
                <small class="text-muted">Max Exec: {{ $srv['max_execution_time'] ?? '120s' }}</small>
            </div>
        </div>
    </div>

    <!-- Disk Storage & Cache Actions -->
    <div class="row g-4 mb-4">
        <!-- Disk Storage Progress -->
        <div class="col-lg-6">
            <div class="card h-100 rounded-4 border p-4 bg-white shadow-sm">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-hdd-fill text-primary me-2"></i>Espasu Armazenamentu Disku</h6>
                <div class="d-flex justify-content-between mb-1 small">
                    <span class="text-muted">Espasu Livre:</span>
                    <strong class="text-success">{{ $srv['disk_free_space'] ?? 'Disponivel' }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-3 small">
                    <span class="text-muted">Kapasidade Totál:</span>
                    <strong class="text-dark">{{ $srv['disk_total_space'] ?? 'N/A' }}</strong>
                </div>

                <div class="progress rounded-pill mb-3" style="height: 10px;">
                    <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: 25%"></div>
                </div>

                <div class="p-3 bg-light rounded-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Max Upload File:</span>
                        <span class="font-monospace fw-bold">{{ $srv['upload_max_filesize'] ?? '64M' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Post Max Size:</span>
                        <span class="font-monospace fw-bold">{{ $srv['post_max_size'] ?? '64M' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Maintenance Actions -->
        <div class="col-lg-6">
            <div class="card h-100 rounded-4 border p-4 bg-white shadow-sm d-flex flex-column justify-content-between">
                <div>
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-stars text-warning me-2"></i>Otimizasaun & Limpeza Cache</h6>
                    <p class="text-muted small mb-3">
                        Hamos cache temporáriu husi Blade Views, Routes, Config no Cache Application hodi garante katak alterasaun hotu aplika kedas ho lalais.
                    </p>
                </div>

                <form action="{{ route('konfigurasaun_sistema.clear_cache') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger rounded-pill w-100 fw-bold py-2 shadow-sm">
                        <i class="bi bi-trash-fill me-1"></i>Hamos Cache Sistema Hotu (Clear All Cache)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
