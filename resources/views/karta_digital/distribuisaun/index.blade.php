@extends('layouts.app')

@section('title', 'Distribuisaun Karta - Distribution List')
@section('page_title', 'Distribuisaun Karta')

@section('content')
<div class="container-fluid px-0">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-info bg-opacity-25 text-dark px-2 py-1 fs-6 border border-info">
                    <i class="bi bi-share-fill me-1 text-primary"></i>DISTRIBUISAUN KARTA
                </span>
                <span class="badge bg-light text-secondary border">Ministério do Interior</span>
            </div>
            <h4 class="fw-bold text-dark mb-1">Monitorizasaun Distribuisaun Karta Tama</h4>
            <p class="text-muted small mb-0">Haree lista karta sira ne'ebé fahe ba kada Diresaun Jerál, Diresaun Nasionál no Departamentu.</p>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('karta_digital.distribuisaun.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Buka No. Ref ka Asuntu Karta..." value="{{ $search }}">
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Status Hotu --</option>
                        <option value="distribuido" {{ $status === 'distribuido' ? 'selected' : '' }}>Pendente Simu</option>
                        <option value="recebido" {{ $status === 'recebido' ? 'selected' : '' }}>Simu Ona (Recebido)</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel-fill me-1"></i>Filtra</button>
                </div>

                <div class="col-12 col-md-2 text-end">
                    @if($search || $status)
                        <a href="{{ route('karta_digital.distribuisaun.index') }}" class="btn btn-sm btn-outline-secondary">Hamoos</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                <thead class="table-light text-secondary text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-3">Karta Tama</th>
                        <th>Destinatáriu Unidade</th>
                        <th>Distribuidor (Husi)</th>
                        <th>Data Distribuisaun</th>
                        <th>Nota / Observasaun</th>
                        <th class="text-center">Status</th>
                        <th class="pe-3 text-end">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($distributions as $dist)
                        <tr>
                            <td class="ps-3">
                                @if($dist->incoming)
                                    <a href="{{ route('karta_digital.karta_tama.show', $dist->incoming->id) }}" class="fw-bold text-primary font-monospace text-decoration-none">
                                        {{ $dist->incoming->reference_number }}
                                    </a>
                                    <small class="text-muted d-block text-truncate" style="max-width: 250px;">{{ $dist->incoming->subject }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ $dist->toDg->naran ?? ($dist->toDn->naran ?? ($dist->toDep->naran ?? ($dist->toUser->name ?? 'Unidade MI'))) }}
                                </div>
                            </td>
                            <td>
                                <span class="small text-muted">{{ $dist->fromUser->name ?? 'Admin' }}</span>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $dist->distribution_date ? \Carbon\Carbon::parse($dist->distribution_date)->format('d/m/Y') : '-' }}</span>
                            </td>
                            <td>
                                <small class="text-muted text-truncate d-block" style="max-width: 200px;">{{ $dist->notes ?: '-' }}</small>
                            </td>
                            <td class="text-center">
                                @if($dist->status === 'recebido')
                                    <span class="badge bg-success"><i class="bi bi-check2-circle me-1"></i>Simu Ona</span>
                                    @if($dist->acknowledged_at)
                                        <small class="text-muted d-block" style="font-size: 0.68rem;">{{ \Carbon\Carbon::parse($dist->acknowledged_at)->format('d/m H:i') }}</small>
                                    @endif
                                @else
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pendente</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                @if($dist->status !== 'recebido')
                                    <form action="{{ route('karta_digital.distribuisaun.acknowledge', $dist->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-xs btn-outline-success" title="Konfirma Simu Karta">
                                            <i class="bi bi-check-lg me-1"></i>Konfirma Simu
                                        </button>
                                    </form>
                                @endif
                                @if($dist->incoming)
                                    <a href="{{ route('karta_digital.karta_tama.show', $dist->incoming->id) }}" class="btn btn-xs btn-outline-primary ms-1" title="Haree Karta">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-share fs-1 d-block mb-2 text-secondary"></i>
                                <h6 class="fw-semibold">La iha dadus distribuisaun</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($distributions->hasPages())
            <div class="card-footer bg-white p-3 border-top">
                {{ $distributions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
