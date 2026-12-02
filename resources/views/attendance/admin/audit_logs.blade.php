@extends('layouts.app')

@section('page_title', 'Históriku Auditoria Absénsia (Audit Logs)')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-shield-shaded text-danger me-2"></i>Históriku Auditoria Absénsia (Audit Logs)</h3>
            <p class="text-muted small mb-0">Rastreamentu seguransa no atividade hotu iha sistema absénsia dijitál</p>
        </div>
    </div>

    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>Data & Oras</th>
                            <th>Utilizador</th>
                            <th>Asaun (Action)</th>
                            <th>Deskrisaun</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="font-monospace small">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $log->user?->name ?? 'Sistema' }}</div>
                                    <small class="text-muted">{{ $log->user?->role ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary font-monospace">{{ $log->action }}</span>
                                </td>
                                <td class="small">{{ $log->description }}</td>
                                <td class="font-monospace small text-muted">{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                                    Seidauk iha rejistu audit log.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
