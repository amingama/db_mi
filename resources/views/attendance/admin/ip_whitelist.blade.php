@extends('layouts.app')

@section('page_title', 'Jestaun IP Address Whitelist')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-router-fill text-primary me-2"></i>Jestaun IP Address Autorizadu</h3>
            <p class="text-muted small mb-0">Rejista no jere lista IP Address ka Subnet CIDR ne'ebé autorizadu ba absénsia</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#createIpModal">
                <i class="bi bi-plus-circle me-1"></i>Aumenta IP Foun
            </button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th>Etiketa / Naran Rede</th>
                                    <th>IP Address / CIDR</th>
                                    <th>Status</th>
                                    <th>Nota</th>
                                    <th class="text-end">Asaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ips as $ip)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $ip->label }}</td>
                                        <td class="font-monospace text-primary fw-bold">{{ $ip->ip_address }}</td>
                                        <td>
                                            <span class="badge {{ $ip->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $ip->is_active ? 'Ativu' : 'Inativu' }}
                                            </span>
                                        </td>
                                        <td class="small text-muted">{{ $ip->notes ?? '-' }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('attendance.ip.destroy', $ip->id) }}" method="POST" onsubmit="return confirm('Tebes atu hasai IP ida ne\'e?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-2" title="Hasai">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="bi bi-router fs-2 d-block mb-1"></i>
                                            Seidauk iha IP Address ne'ebé rejistadu.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm bg-light">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Informasaun IP</h5>
                    <p class="small text-muted mb-3">
                        IP Address Verification uza atu asegura katak funsionáriu halo absénsia husi rede ofisiál governu (Wi-Fi ka LAN Ministério).
                    </p>
                    <div class="p-3 bg-white rounded-3 border mb-3 small">
                        <div class="text-muted">IP Atual Ita-Boot nian:</div>
                        <div class="fw-bold font-monospace fs-5 text-dark">{{ request()->ip() }}</div>
                    </div>
                    <div class="small text-muted">
                        <strong>Ezemplu formatu:</strong><br>
                        &bull; IP Úniku: <code>192.168.1.100</code><br>
                        &bull; Subnet Range: <code>192.168.1.0/24</code><br>
                        &bull; Localhost: <code>127.0.0.1</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Create IP -->
<div class="modal fade" id="createIpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('attendance.ip.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Rejista IP Address Autorizadu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Naran / Etiketa Rede:</label>
                        <input type="text" name="label" class="form-control rounded-3" placeholder="Ex: Wi-Fi DNRH Edifísiu B" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">IP Address ka CIDR:</label>
                        <input type="text" name="ip_address" class="form-control rounded-3 font-monospace" placeholder="Ex: 192.168.1.50 ka 192.168.1.0/24" value="{{ request()->ip() }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nota (Opcional):</label>
                        <textarea name="notes" class="form-control rounded-3" rows="2" placeholder="Informasaun kona-ba rede ne'e..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Salva IP</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
