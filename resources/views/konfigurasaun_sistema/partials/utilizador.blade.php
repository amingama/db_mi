@php
    $totalUsers = $extraData['totalUsers'] ?? 0;
    $superAdminCount = $extraData['superAdminCount'] ?? 0;
    $adminCount = $extraData['adminCount'] ?? 0;
    $userCount = $extraData['userCount'] ?? 0;
    $recentUsers = $extraData['recentUsers'] ?? [];
@endphp

<div>
    <!-- Role Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-4 border p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Utilizadór</div>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalUsers }}</h3>
                    </div>
                    <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-circle"><i class="bi bi-people-fill fs-4"></i></div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-4 border p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Super Admin</div>
                        <h3 class="fw-bold text-danger mb-0">{{ $superAdminCount }}</h3>
                    </div>
                    <div class="p-3 bg-danger bg-opacity-10 text-danger rounded-circle"><i class="bi bi-shield-shaded fs-4"></i></div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-4 border p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Admin (Departamentu)</div>
                        <h3 class="fw-bold text-primary mb-0">{{ $adminCount }}</h3>
                    </div>
                    <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-circle"><i class="bi bi-person-badge-fill fs-4"></i></div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card rounded-4 border p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Utilizadór / Staff</div>
                        <h3 class="fw-bold text-success mb-0">{{ $userCount }}</h3>
                    </div>
                    <div class="p-3 bg-success bg-opacity-10 text-success rounded-circle"><i class="bi bi-person-fill fs-4"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Role-Based Access Control (RBAC) Matrix Summary -->
    <div class="card rounded-4 border p-4 bg-white shadow-sm mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-shield-check text-success me-2"></i>Estrutura Asesu & Permisaun (RBAC Matrix)</h6>
            <div class="d-flex gap-2">
                <a href="{{ route('users.index') }}#menu-autorizasaun" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold">
                    <i class="bi bi-shield-lock-fill me-1"></i>Autorizasaun Menu (Karta, GPS, Agenda)
                </a>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">
                    <i class="bi bi-person-gear me-1"></i>Jere Konta Utilizadór Hotu
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Módulu Sistema</th>
                        <th class="text-center">Super Admin</th>
                        <th class="text-center">Admin (Gabinete/DNRH)</th>
                        <th class="text-center">Utilizadór / Staff</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-semibold">Agenda Ministru do Interior</td>
                        <td class="text-center"><span class="badge bg-success">Kontrolu Total</span></td>
                        <td class="text-center"><span class="badge bg-primary">Kria & Atualiza</span></td>
                        <td class="text-center"><span class="badge bg-info text-dark">Haree Publikadu</span></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Absénsia Dijitál (Clock In/Out)</td>
                        <td class="text-center"><span class="badge bg-success">Kontrolu Total & IP</span></td>
                        <td class="text-center"><span class="badge bg-primary">Dashboard & Relatóriu</span></td>
                        <td class="text-center"><span class="badge bg-info text-dark">Rejistu Selfie & GPS</span></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Sugestões e Crítica Digital</td>
                        <td class="text-center"><span class="badge bg-success">Arkivu & Status</span></td>
                        <td class="text-center"><span class="badge bg-primary">Responde tuir Kargu</span></td>
                        <td class="text-center"><span class="badge bg-warning text-dark">Haruka Anónimu</span></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Konfigurasaun Sentrál</td>
                        <td class="text-center"><span class="badge bg-success">Akesu Escluzivu</span></td>
                        <td class="text-center"><span class="badge bg-secondary">La Autorizadu</span></td>
                        <td class="text-center"><span class="badge bg-secondary">La Autorizadu</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Users Table -->
    <div class="card rounded-4 border p-4 bg-white shadow-sm">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Utilizadór Rejistadu Recente</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Naran</th>
                        <th>Email</th>
                        <th>Role / Kargu</th>
                        <th>Data Rejistu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers as $u)
                        <tr>
                            <td class="fw-bold">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                <span class="badge role-badge-{{ $u->role }} rounded-pill px-2 py-1">
                                    {{ $u->role_label }}
                                </span>
                            </td>
                            <td>{{ $u->created_at ? $u->created_at->format('d/m/Y H:i') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Seidauk iha utilizadór.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
