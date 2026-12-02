@extends('layouts.app')

@section('page_title', 'Autorizasaun Servisu Feriadu / Fim de Semana')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-star-fill text-warning me-2"></i>Autorizasaun Servisu Espesiál Feriadu</h3>
            <p class="text-muted small mb-0">Permite funsionáriu espesífiku atu halo absénsia iha loron feriadu nasionál ka domingu</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-warning text-dark rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#createSpecialWorkModal">
                <i class="bi bi-plus-circle me-1"></i>Kria Autorizasaun Foun
            </button>
        </div>
    </div>

    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>Data Servisu</th>
                            <th>Naran Atividade</th>
                            <th>Oras</th>
                            <th>Razaun / Urjénsia</th>
                            <th>Funsionáriu Autorizadu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($authorizations as $a)
                            <tr>
                                <td>
                                    <div class="fw-bold font-monospace text-dark">{{ $a->work_date->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $a->work_date->translatedFormat('l') }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $a->title }}</div>
                                    <small class="text-muted">{{ $a->location_name ?? 'Ministério do Interior' }}</small>
                                </td>
                                <td class="font-monospace small">
                                    {{ substr($a->start_time, 0, 5) }} - {{ substr($a->end_time, 0, 5) }}
                                </td>
                                <td class="small">{{ $a->reason }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($a->employees as $emp)
                                            <span class="badge bg-light text-dark border small">
                                                {{ $emp->funcionario?->naran_kompletu ?? $emp->funcionario_id }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $a->status === 'Approved' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $a->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                                    Seidauk iha autorizasaun servisu feriadu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $authorizations->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Create Special Work Authorization -->
<div class="modal fade" id="createSpecialWorkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('attendance.special_work.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Autoriza Servisu iha Loron Feriadu / Fim de Semana</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Naran Atividade Servisu:</label>
                            <input type="text" name="title" class="form-control rounded-3" placeholder="Ex: Servisu Espesiál Seguransa Eleisaun" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Data Servisu:</label>
                            <input type="date" name="work_date" class="form-control rounded-3" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Oras Hahú:</label>
                            <input type="time" name="start_time" class="form-control rounded-3" value="08:00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Oras Remata:</label>
                            <input type="time" name="end_time" class="form-control rounded-3" value="17:30" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Fatin Servisu:</label>
                            <input type="text" name="location_name" class="form-control rounded-3" value="Ministério do Interior" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Hili Funsionáriu sira:</label>
                            <select name="employee_ids[]" class="form-select rounded-3" multiple size="5" required>
                                @foreach($funcionarios as $f)
                                    <option value="{{ $f->numero_id }}">{{ $f->numero_id }} - {{ $f->naran_kompletu }} ({{ $f->departamento ?? 'Geral' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Razaun / Justifikasaun Servisu:</label>
                            <textarea name="reason" class="form-control rounded-3" rows="2" placeholder="Razaun tanba sa presiza servisu..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-bold">Salva Autorizasaun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
