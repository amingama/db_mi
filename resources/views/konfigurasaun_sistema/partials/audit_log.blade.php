@php
    $logs = $extraData['auditLogs'] ?? null;
@endphp

<div>
    <!-- Search & Filter Card -->
    <div class="card rounded-4 border p-3 bg-light shadow-sm mb-4">
        <form action="{{ route('konfigurasaun_sistema.index') }}" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="tab" value="audit_log">

            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buka asaun, IP address ka valór..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-4">
                <select name="module" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Módulu Hotu --</option>
                    <option value="general" {{ request('module') == 'general' ? 'selected' : '' }}>Konfigurasaun Jeral</option>
                    <option value="branding" {{ request('module') == 'branding' ? 'selected' : '' }}>Branding & Logo</option>
                    <option value="theme" {{ request('module') == 'theme' ? 'selected' : '' }}>Template no Tema</option>
                    <option value="dashboard" {{ request('module') == 'dashboard' ? 'selected' : '' }}>Dashboard</option>
                    <option value="sidebar" {{ request('module') == 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                    <option value="email" {{ request('module') == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="security" {{ request('module') == 'security' ? 'selected' : '' }}>Seguransa</option>
                    <option value="backup" {{ request('module') == 'backup' ? 'selected' : '' }}>Backup</option>
                </select>
            </div>

            <div class="col-md-3 text-md-end">
                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                    <i class="bi bi-funnel-fill me-1"></i>Filtra
                </button>
                @if(request('search') || request('module'))
                    <a href="{{ route('konfigurasaun_sistema.index', ['tab' => 'audit_log']) }}" class="btn btn-sm btn-outline-secondary rounded-pill">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Audit Table -->
    <div class="card rounded-4 border p-4 bg-white shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-secondary me-2"></i>Rejistu Audit Trail Sistema</h6>
            <form action="{{ route('konfigurasaun_sistema.clear_audit_logs') }}" method="POST" onsubmit="return confirm('Hamos audit logs tuan liu loron 30?')">
                @csrf
                <input type="hidden" name="days" value="30">
                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                    <i class="bi bi-trash me-1"></i>Hamos Logs > 30 Loron
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Data & Oras</th>
                        <th>Utilizadór</th>
                        <th>Asaun</th>
                        <th>Módulu</th>
                        <th>IP Address</th>
                        <th>Detallu Alterasaun</th>
                    </tr>
                </thead>
                <tbody>
                    @if($logs && $logs->count() > 0)
                        @foreach($logs as $l)
                            <tr>
                                <td class="text-nowrap font-monospace" style="font-size: 0.75rem;">{{ $l->created_at ? $l->created_at->format('d/m/Y H:i:s') : '-' }}</td>
                                <td class="fw-semibold text-dark">{{ $l->user?->name ?? 'Sistema' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $l->action }}</span></td>
                                <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $l->module }}</span></td>
                                <td class="font-monospace text-muted">{{ $l->ip_address ?? '-' }}</td>
                                <td class="small" style="max-width: 250px;">
                                    @if($l->new_values)
                                        <code class="text-truncate d-inline-block" style="max-width: 240px;" title="{{ $l->new_values }}">
                                            {{ Str::limit($l->new_values, 60) }}
                                        </code>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-journal-x fs-2 d-block mb-1"></i>
                                Seidauk iha audit log ba kritéria ida ne'e.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if($logs && $logs->hasPages())
            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
