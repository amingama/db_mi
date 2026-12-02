@extends('layouts.app')

@section('page_title', 'Jestaun Feriadu Públiku')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-calendar-event text-danger me-2"></i>Jestaun Feriadu Públiku & Toleránsia</h3>
            <p class="text-muted small mb-0">Rejista feriadu nasionál, institusionál no toleránsia de pontu (absénsia automatikamente dezativadu)</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-danger rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#createHolidayModal">
                <i class="bi bi-plus-circle me-1"></i>Rejista Feriadu Foun
            </button>
        </div>
    </div>

    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>Data</th>
                            <th>Naran Loron Feriadu</th>
                            <th>Tipu Feriadu</th>
                            <th>Deskrisaun</th>
                            <th>Status Absénsia</th>
                            <th class="text-end">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($holidays as $h)
                            <tr>
                                <td class="fw-bold font-monospace text-dark fs-6">
                                    {{ $h->holiday_date->format('d/m/Y') }}
                                    <div class="small fw-normal text-muted">{{ $h->holiday_date->translatedFormat('l') }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $h->holiday_name }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-1">
                                        {{ $h->holiday_type }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $h->description ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-secondary">Dezativadu (Bloqueado)</span>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('attendance.holidays.destroy', $h->id) }}" method="POST" onsubmit="return confirm('Tebes atu hasai feriadu ida ne\'e?');" class="d-inline">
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
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar-x fs-2 d-block mb-1"></i>
                                    Seidauk iha feriadu ne'ebé rejistadu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Create Holiday -->
<div class="modal fade" id="createHolidayModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('attendance.holidays.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Rejista Feriadu Públiku Foun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Naran Feriadu / Komemorasaun:</label>
                        <input type="text" name="holiday_name" class="form-control rounded-3" placeholder="Ex: Loron Restaurasaun Independénsia" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Data Feriadu:</label>
                        <input type="date" name="holiday_date" class="form-control rounded-3" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tipu Feriadu:</label>
                        <select name="holiday_type" class="form-select rounded-3">
                            <option value="Nasionál">Feriadu Nasionál</option>
                            <option value="Institusionál">Feriadu Institusionál (MI)</option>
                            <option value="Toleránsia de Pontu">Toleránsia de Pontu Governu</option>
                            <option value="Espesiál">Komemorasaun Espesiál</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskrisaun / Baze Legál:</label>
                        <textarea name="description" class="form-control rounded-3" rows="2" placeholder="Nota adisionál..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Salva Feriadu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
