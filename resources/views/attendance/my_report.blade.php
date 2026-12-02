@extends('layouts.app')

@section('page_title', 'Relatóriu Absénsia Ha\'u-nian')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-file-earmark-bar-graph-fill text-primary me-2"></i>Relatóriu Mensál Absénsia</h3>
            <p class="text-muted small mb-0">Resumo mensál presensa, atrasu, no pontualidade</p>
        </div>
        <div class="d-flex gap-2">
            <form method="GET" action="{{ route('attendance.my_report') }}" class="d-flex gap-2">
                <input type="month" name="month" class="form-control rounded-pill px-3 shadow-sm" value="{{ $month }}" onchange="this.form.submit()">
            </form>
            <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-3 shadow-sm">
                <i class="bi bi-printer me-1"></i>Imprime
            </button>
        </div>
    </div>

    <!-- Official Report Card Header -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 border-bottom pb-3 mb-3">
                <img src="{{ file_exists(public_path('images/logo_mi.jpg')) ? asset('images/logo_mi.jpg') : asset('images/logo_rdtl.png') }}" style="width: 65px; height: 65px; object-fit: contain;">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</h5>
                    <div class="text-primary fw-bold small">MINISTÉRIO DO INTERIOR &bull; DIRECÇÃO NACIONAL DE RECURSOS HUMANOS</div>
                    <div class="text-muted small">FICHA RESUMO DE PRESENÇA MENSAL INDIVIDUAL</div>
                </div>
            </div>

            <div class="row g-3 small mb-4">
                <div class="col-sm-4">
                    <span class="text-muted">Naran Funsionáriu:</span>
                    <div class="fw-bold fs-6">{{ $funcionario?->naran_kompletu ?? $user->name }}</div>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted">Númeru ID / NISS:</span>
                    <div class="fw-bold fs-6">{{ $funcionario?->numero_id ?? $user->employee_id }} / {{ $funcionario?->niss ?? '-' }}</div>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted">Departamentu & Kargu:</span>
                    <div class="fw-bold fs-6">{{ $funcionario?->departamento ?? 'Geral' }} ({{ $funcionario?->kargo_actual ?? 'Funsionáriu' }})</div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle small text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2">Data</th>
                            <th colspan="2">Períodu Dadeer</th>
                            <th colspan="2">Períodu Loraik</th>
                            <th rowspan="2">Status</th>
                            <th rowspan="2">Observasaun</th>
                        </tr>
                        <tr>
                            <th>Entrada (In)</th>
                            <th>Saída (Out)</th>
                            <th>Entrada (In)</th>
                            <th>Saída (Out)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $cursor = $startDate->copy();
                        @endphp
                        @while($cursor <= $endDate)
                            @php
                                $dKey = $cursor->format('Y-m-d');
                                $group = $records->get($dKey);
                                $morn = $group?->firstWhere('attendance_type', 'clock_in_morning');
                                $lunch = $group?->firstWhere('attendance_type', 'clock_out_lunch');
                                $aft = $group?->firstWhere('attendance_type', 'clock_in_afternoon');
                                $eve = $group?->firstWhere('attendance_type', 'clock_out_evening');
                                $isWeekend = in_array($cursor->dayOfWeekIso, [6, 7]);
                            @endphp
                            <tr class="{{ $isWeekend ? 'table-light text-muted' : '' }}">
                                <td class="text-start ps-2 font-monospace">
                                    {{ $cursor->format('d/m/Y') }} ({{ substr($cursor->translatedFormat('D'), 0, 3) }})
                                </td>
                                <td>{{ $morn?->clock_time ?? '-' }}</td>
                                <td>{{ $lunch?->clock_time ?? '-' }}</td>
                                <td>{{ $aft?->clock_time ?? '-' }}</td>
                                <td>{{ $eve?->clock_time ?? '-' }}</td>
                                <td>
                                    @if($morn)
                                        <span class="badge bg-success bg-opacity-75">{{ $morn->verification_status }}</span>
                                    @elseif($isWeekend)
                                        <span class="badge bg-secondary bg-opacity-25 text-secondary">Fim de Semana</span>
                                    @else
                                        <span class="badge bg-light text-muted">Ausente</span>
                                    @endif
                                </td>
                                <td class="text-start">{{ $morn?->remarks ?? '-' }}</td>
                            </tr>
                            @php $cursor->addDay(); @endphp
                        @endwhile
                    </tbody>
                </table>
            </div>

            <!-- Signature footer for official records -->
            <div class="row mt-5 pt-3 text-center small">
                <div class="col-6">
                    <div>Funsionáriu Interesadu,</div>
                    <div style="height: 60px;"></div>
                    <div class="fw-bold">({{ $funcionario?->naran_kompletu ?? $user->name }})</div>
                </div>
                <div class="col-6">
                    <div>Dili, {{ date('d/m/Y') }}<br>Diretór Nasionál / Xefe Departamentu,</div>
                    <div style="height: 60px;"></div>
                    <div class="fw-bold">(__________________________________)</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
