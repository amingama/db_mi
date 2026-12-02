@extends('layouts.app')

@section('page_title', 'Sentru Relatóriu Absénsia')

@section('content')
<style>
@media print {
    .no-print, #sidebar, .top-navbar, footer, .btn, .card-header button, form {
        display: none !important;
    }
    #content {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .print-only {
        display: block !important;
    }
}
.btn-xs {
    padding: 0.2rem 0.5rem;
    font-size: 0.75rem;
    line-height: 1.2;
}
</style>

<div class="container-fluid px-0">
    <!-- Page Header & Export Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3 no-print">
        <div>
            <div class="d-inline-flex align-items-center gap-2 bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill small fw-bold mb-2">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i> JESTAUN DADUS & RELATÓRIU
            </div>
            <h3 class="fw-bold mb-1">Sentru Relatóriu Absénsia</h3>
            <p class="text-muted small mb-0">Relatóriu loron, fulan, atrasu, falta, licença no servisu ofisiál ho esportasaun CSV / Excel</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('attendance.export', ['format' => 'excel', 'date' => $date, 'departamento' => $dept]) }}" class="btn btn-success rounded-pill px-3 shadow-sm">
                <i class="bi bi-file-earmark-excel me-1"></i>Esporta ba CSV / Excel
            </a>
            <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-3 shadow-sm">
                <i class="bi bi-printer me-1"></i>Imprime Relatóriu
            </button>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 rounded-4 shadow-sm mb-4 no-print">
        <div class="card-body p-3 p-lg-4">
            <form method="GET" action="{{ route('attendance.reports') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="small text-muted fw-semibold mb-1">Tipu Relatóriu:</label>
                    <select name="type" class="form-select rounded-3" onchange="this.form.submit()">
                        <option value="daily" {{ $reportType === 'daily' ? 'selected' : '' }}>Loron (Daily)</option>
                        <option value="monthly" {{ $reportType === 'monthly' ? 'selected' : '' }}>Mensál (Monthly)</option>
                    </select>
                </div>
                @if($reportType === 'monthly')
                    <div class="col-md-2">
                        <label class="small text-muted fw-semibold mb-1">Hili Fulan:</label>
                        <input type="month" name="month" class="form-control rounded-3" value="{{ $month }}" onchange="this.form.submit()">
                    </div>
                @else
                    <div class="col-md-2">
                        <label class="small text-muted fw-semibold mb-1">Hili Data:</label>
                        <input type="date" name="date" class="form-control rounded-3" value="{{ $date }}" onchange="this.form.submit()">
                    </div>
                @endif
                <div class="col-md-3">
                    <label class="small text-muted fw-semibold mb-1">Departamentu:</label>
                    <select name="departamento" class="form-select rounded-3" onchange="this.form.submit()">
                        <option value="">-- Departamentu Hotu --</option>
                        @foreach($departamentos as $d)
                            <option value="{{ $d }}" {{ $dept === $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small text-muted fw-semibold mb-1">Filtru Status:</label>
                    <select name="status_filter" class="form-select rounded-3" onchange="this.form.submit()">
                        <option value="all" {{ ($statusFilter ?? 'all') === 'all' ? 'selected' : '' }}>Hotu-hotu (Funsionáriu Hotu)</option>
                        <option value="present" {{ ($statusFilter ?? '') === 'present' ? 'selected' : '' }}>Presente De'it (Iha Absénsia)</option>
                        <option value="absent" {{ ($statusFilter ?? '') === 'absent' ? 'selected' : '' }}>Falta / La Iha Rejistu De'it</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 rounded-3 fw-bold">
                        <i class="bi bi-funnel me-1"></i>Aprezenta
                    </button>
                </div>
            </form>
        </div>
    </div>

    @php
        $dKey = $reportType === 'monthly' ? $startDate->format('Y-m-d') : $date;
        $totalEmp = $funcionarios->count();
        $presentCount = 0;
        $lateCount = 0;
        $absentCount = 0;

        foreach($funcionarios as $fn) {
            $fGroup = $records->get($fn->numero_id);
            $dayGroup = $fGroup ? $fGroup->get($dKey) : null;
            if ($dayGroup && $dayGroup->count() > 0) {
                $presentCount++;
                if ($dayGroup->contains('verification_status', 'Late')) {
                    $lateCount++;
                }
            } else {
                $absentCount++;
            }
        }
    @endphp

    <!-- KPI Summary Counter Cards -->
    <div class="row g-3 mb-4 no-print">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Funsionáriu</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalEmp }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Presente Ohin</div>
                        <h4 class="fw-bold mb-0 text-success">{{ $presentCount }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-alarm-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Atrasu (Late)</div>
                        <h4 class="fw-bold mb-0 text-warning-emphasis">{{ $lateCount }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-x-circle-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">La Iha Rejistu / Falta</div>
                        <h4 class="fw-bold mb-0 text-danger">{{ $absentCount }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Official Report Card -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-body p-4">
            <!-- Official Government Header -->
            <div class="d-flex align-items-center gap-3 border-bottom pb-3 mb-4">
                <img src="{{ file_exists(public_path('images/logo_mi.jpg')) ? asset('images/logo_mi.jpg') : asset('images/logo_rdtl.png') }}" style="width: 70px; height: 70px; object-fit: contain;">
                <div class="flex-grow-1">
                    <h5 class="fw-bold mb-0 text-dark">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</h5>
                    <div class="text-primary fw-bold" style="font-size: 0.95rem;">MINISTÉRIO DO INTERIOR &bull; DIRECÇÃO NACIONAL DE RECURSOS HUMANOS</div>
                    <div class="text-muted small">
                        RELATÓRIU GERAL DE ABSÉNSIA &bull; 
                        Períodu: {{ $reportType === 'monthly' ? \Carbon\Carbon::parse($month.'-01')->translatedFormat('F Y') : \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                        @if($dept) &bull; Departamentu: {{ $dept }} @endif
                    </div>
                </div>
                @if(auth()->user()->isSuperAdmin())
                <div class="no-print text-end">
                    <span class="badge bg-warning bg-opacity-25 text-warning-emphasis border border-warning px-3 py-2 rounded-pill small">
                        <i class="bi bi-shield-check me-1"></i>Modu Superadmin: Edit & Delete Ativu
                    </span>
                </div>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle small text-center mb-0">
                    <thead class="table-light text-uppercase" style="font-size: 0.78rem;">
                        <tr>
                            <th style="width: 45px;">No.</th>
                            <th style="width: 95px;">Númeru ID</th>
                            <th class="text-start" style="min-width: 250px;">Naran Kompletu</th>
                            <th>Departamentu</th>
                            <th>Clock In Dadeer</th>
                            <th>Clock Out Almósu</th>
                            <th>Clock In Loraik</th>
                            <th>Clock Out Kalan</th>
                            <th>Status Verifikasaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($funcionarios as $idx => $f)
                            @php
                                $dayRecs = $rawRecords->filter(function ($r) use ($f, $dKey) {
                                    $match = ($r->employee_id === $f->numero_id) || ($r->funcionario_id && $r->funcionario_id == $f->id);
                                    return $match && $r->attendance_date->format('Y-m-d') === $dKey;
                                });
                                $morn = $dayRecs->firstWhere('attendance_type', 'clock_in_morning');
                                $lunch = $dayRecs->firstWhere('attendance_type', 'clock_out_lunch');
                                $aft = $dayRecs->firstWhere('attendance_type', 'clock_in_afternoon');
                                $eve = $dayRecs->firstWhere('attendance_type', 'clock_out_evening');
                                $hasRecords = ($morn || $lunch || $aft || $eve);

                                $effectiveStatus = $morn?->verification_status ?? ($lunch?->verification_status ?? ($aft?->verification_status ?? ($eve?->verification_status ?? '')));
                                $effectiveRemarks = $morn?->remarks ?? ($lunch?->remarks ?? ($aft?->remarks ?? ($eve?->remarks ?? '')));
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td class="font-monospace fw-bold text-dark">{{ $f->numero_id }}</td>
                                <td class="text-start">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <span class="fw-bold text-dark">{{ $f->naran_kompletu }}</span>
                                        </div>

                                        @if(auth()->user()->isSuperAdmin())
                                        <!-- Superadmin Action Buttons inside Employee Name Column -->
                                        <div class="d-inline-flex gap-1 no-print">
                                            <button type="button" 
                                                class="btn btn-warning btn-xs text-dark px-2 py-1 rounded-pill shadow-sm btn-edit-report"
                                                data-emp-id="{{ $f->numero_id }}"
                                                data-emp-name="{{ $f->naran_kompletu }}"
                                                data-dept="{{ $f->departamento ?? '-' }}"
                                                data-date="{{ $dKey }}"
                                                data-morn="{{ $morn?->clock_time ?? '' }}"
                                                data-lunch="{{ $lunch?->clock_time ?? '' }}"
                                                data-aft="{{ $aft?->clock_time ?? '' }}"
                                                data-eve="{{ $eve?->clock_time ?? '' }}"
                                                data-status="{{ $effectiveStatus ?: 'On Time' }}"
                                                data-remarks="{{ $effectiveRemarks }}"
                                                title="Edita absénsia funsionáriu ne'e">
                                                <i class="bi bi-pencil-square me-1"></i>Edit
                                            </button>
                                            <button type="button" 
                                                class="btn btn-outline-danger btn-xs px-2 py-1 rounded-pill shadow-sm btn-delete-report"
                                                data-emp-id="{{ $f->numero_id }}"
                                                data-emp-name="{{ $f->naran_kompletu }}"
                                                data-date="{{ $dKey }}"
                                                title="Hamoos dadus absénsia iha koluna dadeer, almósu, loraik no kalan">
                                                <i class="bi bi-trash me-1"></i>Delete
                                            </button>
                                        </div>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $f->departamento ?? '-' }}</td>
                                <td class="font-monospace">
                                    @if($morn)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">{{ $morn->clock_time }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="font-monospace">
                                    @if($lunch)
                                        <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25">{{ $lunch->clock_time }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="font-monospace">
                                    @if($aft)
                                        <span class="badge bg-info bg-opacity-10 text-dark border border-info border-opacity-25">{{ $aft->clock_time }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="font-monospace">
                                    @if($eve)
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">{{ $eve->clock_time }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($morn)
                                        {!! $morn->status_badge !!}
                                    @elseif($lunch || $aft || $eve)
                                        <span class="badge bg-info text-dark">Presente</span>
                                    @else
                                        <span class="badge bg-light text-muted border">La Iha Rejistu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                                    La iha dadus relatóriu ba filtru ne'e.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Signatures for Official Document -->
            <div class="row mt-5 pt-4 text-center small">
                <div class="col-6">
                    <div>Elaboradu husi / Responsável Absénsia:</div>
                    <div style="height: 60px;"></div>
                    <div class="fw-bold">({{ auth()->user()->name }})</div>
                    <div class="text-muted">{{ auth()->user()->role_label }}</div>
                </div>
                <div class="col-6">
                    <div>Díli, {{ date('d/m/Y') }}<br>Aprovadu husi Diretór Nasionál Recursos Humanos:</div>
                    <div style="height: 60px;"></div>
                    <div class="fw-bold">(_______________________________________)</div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isSuperAdmin())
<!-- =========================================================================
     MODAL EDIT ATTENDANCE RECORD (SUPERADMIN EXCLUSIVE)
     ========================================================================= -->
<div class="modal fade" id="modalEditAttendance" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('attendance.reports.update') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="employee_id" id="editEmpId">
                <input type="hidden" name="attendance_date" id="editDate">

                <div class="modal-header border-0 pb-0">
                    <div>
                        <div class="badge bg-warning bg-opacity-25 text-warning-emphasis rounded-pill px-3 py-1 mb-1 fw-bold">
                            <i class="bi bi-shield-lock-fill me-1"></i>SUPERADMIN DE'IT
                        </div>
                        <h5 class="modal-title fw-bold text-dark">Edita Dadus Absénsia</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="bg-light p-3 rounded-3 mb-3 border">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Funsionáriu:</span>
                            <strong class="text-dark" id="editEmpName">-</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Númeru ID:</span>
                            <span class="font-monospace fw-bold text-primary" id="editEmpIdLabel">-</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Data Absénsia:</span>
                            <span class="fw-bold text-danger font-monospace" id="editDateLabel">-</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-semibold text-muted">Oras Absénsia:</span>
                        <button type="button" class="btn btn-outline-danger btn-xs py-0 px-2 rounded-pill" onclick="clearEditTimes()">
                            <i class="bi bi-eraser me-1"></i>Mamuk Koluna Oras Hotu
                        </button>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <i class="bi bi-box-arrow-in-right text-success me-1"></i>Clock In Dadeer:
                            </label>
                            <input type="time" step="1" name="clock_in_morning" id="editMorn" class="form-control rounded-3 font-monospace">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <i class="bi bi-cup-hot-fill text-warning me-1"></i>Clock Out Almósu:
                            </label>
                            <input type="time" step="1" name="clock_out_lunch" id="editLunch" class="form-control rounded-3 font-monospace">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <i class="bi bi-arrow-clockwise text-info me-1"></i>Clock In Loraik:
                            </label>
                            <input type="time" step="1" name="clock_in_afternoon" id="editAft" class="form-control rounded-3 font-monospace">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <i class="bi bi-box-arrow-left text-danger me-1"></i>Clock Out Kalan:
                            </label>
                            <input type="time" step="1" name="clock_out_evening" id="editEve" class="form-control rounded-3 font-monospace">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Status Verifikasaun:</label>
                        <select name="verification_status" id="editStatus" class="form-select rounded-3">
                            <option value="On Time">On Time (Iha Oras)</option>
                            <option value="Late">Late (Atrasu)</option>
                            <option value="Early Departure">Early Departure (Sai Sedo)</option>
                            <option value="Present">Present (Presente)</option>
                            <option value="Official Duty">Official Duty (Servisu Ofisiál)</option>
                            <option value="Emergency Meeting">Emergency Meeting (Reuniaun Emerjénsia)</option>
                            <option value="Special Work">Special Work (Servisu Espesiál)</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Observasaun / Razaun Mudansa:</label>
                        <textarea name="remarks" id="editRemarks" class="form-control rounded-3" rows="2" placeholder="Hakerek razaun Superadmin halo alterasaun..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i>Salva Alterasaun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL DELETE ATTENDANCE RECORD (SUPERADMIN EXCLUSIVE)
     ========================================================================= -->
<div class="modal fade" id="modalDeleteAttendance" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('attendance.reports.delete') }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="employee_id" id="deleteEmpId">
                <input type="hidden" name="attendance_date" id="deleteDate">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirma Hamoos Absénsia
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="mb-3 text-secondary">
                        Ita-Boot iha certeza atu hamoos dadus absénsia hotu ba funsionáriu tuir mai ne'e?
                    </p>
                    <div class="bg-light p-3 rounded-3 border mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Funsionáriu:</span>
                            <strong class="text-dark" id="deleteEmpName">-</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Númeru ID:</span>
                            <span class="font-monospace fw-bold text-dark" id="deleteEmpIdLabel">-</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Data:</span>
                            <span class="fw-bold text-danger font-monospace" id="deleteDateLabel">-</span>
                        </div>
                    </div>
                    <div class="alert alert-warning small mb-0">
                        <i class="bi bi-info-circle me-1"></i>Rejistu eventu hotu (dadeer, almósu, loraik, kalan) iha data ne'e sei hamoos. Asaun ne'e sei grava iha Audit Logs.
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-trash3 me-1"></i>Sim, Hamoos Dadus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function clearEditTimes() {
    document.getElementById('editMorn').value = '';
    document.getElementById('editLunch').value = '';
    document.getElementById('editAft').value = '';
    document.getElementById('editEve').value = '';
}

document.addEventListener('DOMContentLoaded', function () {
    // Edit attendance report trigger
    document.querySelectorAll('.btn-edit-report').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editEmpId').value = this.dataset.empId;
            document.getElementById('editEmpIdLabel').innerText = this.dataset.empId;
            document.getElementById('editEmpName').innerText = this.dataset.empName;
            document.getElementById('editDate').value = this.dataset.date;
            document.getElementById('editDateLabel').innerText = this.dataset.date;
            document.getElementById('editMorn').value = this.dataset.morn || '';
            document.getElementById('editLunch').value = this.dataset.lunch || '';
            document.getElementById('editAft').value = this.dataset.aft || '';
            document.getElementById('editEve').value = this.dataset.eve || '';
            document.getElementById('editStatus').value = this.dataset.status || 'On Time';
            document.getElementById('editRemarks').value = this.dataset.remarks || '';

            const modal = new bootstrap.Modal(document.getElementById('modalEditAttendance'));
            modal.show();
        });
    });

    // Delete attendance report trigger
    document.querySelectorAll('.btn-delete-report').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('deleteEmpId').value = this.dataset.empId;
            document.getElementById('deleteEmpIdLabel').innerText = this.dataset.empId;
            document.getElementById('deleteEmpName').innerText = this.dataset.empName;
            document.getElementById('deleteDate').value = this.dataset.date;
            document.getElementById('deleteDateLabel').innerText = this.dataset.date;

            const modal = new bootstrap.Modal(document.getElementById('modalDeleteAttendance'));
            modal.show();
        });
    });
});
</script>
@endif

@endsection
