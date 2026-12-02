@extends('layouts.app')

@section('title', 'Kalendáriu Digital Agenda Ministru')

@section('styles')
<!-- FullCalendar CSS / JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<style>
    .fc {
        font-family: inherit;
    }
    .fc .fc-toolbar-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0b3c68;
    }
    .fc .fc-button-primary {
        background-color: #0b3c68;
        border-color: #0b3c68;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .fc .fc-button-primary:hover, .fc .fc-button-primary:focus {
        background-color: #072542;
        border-color: #072542;
    }
    .fc .fc-button-primary:disabled {
        background-color: #94a3b8;
        border-color: #94a3b8;
    }
    .fc-theme-standard td, .fc-theme-standard th {
        border-color: #e2e8f0;
    }
    .fc-col-header-cell {
        background-color: #f8fafc;
        padding: 10px 0;
        font-size: 0.85rem;
        text-transform: uppercase;
        color: #475569;
    }
    .fc-event {
        cursor: pointer;
        border-radius: 6px;
        padding: 2px 4px;
        font-size: 0.8rem;
        transition: transform 0.15s ease;
    }
    .fc-event:hover {
        transform: scale(1.02);
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-3">

    <!-- Header Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('agenda.dashboard') }}">Agenda Ministru</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kalendáriu</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-calendar3 text-primary me-2"></i>Kalendáriu Interativu Agenda Ministru
            </h3>
            <p class="text-muted small mb-0">Visualizasaun loroloron (Daily), semanal (Weekly), mensal (Monthly) no lista oráriu.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-list-task me-1"></i> Lista Atividade
            </a>
            @if($canManage)
                <a href="{{ route('agenda.create') }}" class="btn btn-warning fw-bold text-dark rounded-pill px-3 shadow-sm">
                    <i class="bi bi-plus-circle-fill me-1"></i> Kria Foun
                </a>
            @endif
        </div>
    </div>

    <!-- Calendar Card & Filters -->
    <div class="row g-4">
        <!-- Main Calendar Column -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <div id="calendar"></div>
            </div>
        </div>

        <!-- Sidebar Filter Column -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                    <i class="bi bi-funnel-fill text-warning me-2"></i>Filtru Kalendáriu
                </h5>

                <!-- Category Filter -->
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark small">Kategoria Atividade</label>
                    <select id="filterCategory" class="form-select form-select-sm" onchange="reloadCalendarEvents()">
                        <option value="">-- Kategoria Hotu --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark small">Status Atividade</label>
                    <select id="filterStatus" class="form-select form-select-sm" onchange="reloadCalendarEvents()">
                        <option value="">-- Status Hotu --</option>
                        <option value="published">Publika</option>
                        <option value="confirmed">Konfirmadu</option>
                        <option value="rescheduled">Mudansa Oráriu</option>
                        <option value="postponed">Adia</option>
                        <option value="cancelled">Kanseladu</option>
                        <option value="completed">Remata Ona</option>
                    </select>
                </div>

                <!-- Color Legend -->
                <h6 class="fw-bold text-dark text-uppercase small mb-2">Legenda Kór:</h6>
                <div class="d-flex flex-column gap-2 small">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle p-1" style="background: #0b3c68; width: 14px; height: 14px;"></span>
                        <span>Reuniaun Oficial</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle p-1" style="background: #0891b2; width: 14px; height: 14px;"></span>
                        <span>Vizita Servisu</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle p-1" style="background: #16a34a; width: 14px; height: 14px;"></span>
                        <span>Enkontru Autoridade</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle p-1" style="background: #d97706; width: 14px; height: 14px;"></span>
                        <span>Viajen Servisu</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle p-1" style="background: #dc2626; width: 14px; height: 14px;"></span>
                        <span>Serimónia / Kanseladu</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle p-1" style="background: #475569; width: 14px; height: 14px;"></span>
                        <span>Remata Ona</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Quick Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <div>
                    <span id="modalEventBadge" class="badge bg-primary mb-1">Atividade</span>
                    <h5 class="modal-title fw-bold text-dark" id="modalEventTitle">Títulu Atividade</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted"><i class="bi bi-hash me-1"></i>No. Agenda:</span>
                        <span id="modalEventNumber" class="fw-bold font-monospace text-primary"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted"><i class="bi bi-clock me-1"></i>Oras:</span>
                        <span id="modalEventTime" class="fw-bold text-dark"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted"><i class="bi bi-geo-alt me-1"></i>Lokalizasaun:</span>
                        <span id="modalEventLocation" class="text-dark"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted"><i class="bi bi-tag me-1"></i>Kategoria:</span>
                        <span id="modalEventCategory" class="badge bg-light text-dark border"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted"><i class="bi bi-flag me-1"></i>Status:</span>
                        <span id="modalEventStatus" class="badge bg-secondary"></span>
                    </li>
                </ul>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Taka</button>
                <a id="modalEventLink" href="#" class="btn btn-primary rounded-pill px-4 fw-bold">
                    <i class="bi bi-eye me-1"></i> Haree Detallu Kompletu
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let calendar;

    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');

        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
            },
            buttonText: {
                today: 'Ohin',
                month: 'Fulan',
                week: 'Semana',
                day: 'Loron',
                list: 'Lista'
            },
            locale: 'tet',
            timeZone: 'Asia/Dili',
            events: function (info, successCallback, failureCallback) {
                const categoryId = document.getElementById('filterCategory').value;
                const status = document.getElementById('filterStatus').value;

                let url = "{{ route('agenda.api.events') }}?start=" + info.startStr + "&end=" + info.endStr;
                if (categoryId) url += "&category_id=" + categoryId;
                if (status) url += "&status=" + status;

                fetch(url)
                    .then(response => response.json())
                    .then(data => successCallback(data))
                    .catch(error => {
                        console.error('Error fetching calendar events:', error);
                        failureCallback(error);
                    });
            },
            eventClick: function (info) {
                info.jsEvent.preventDefault();

                const props = info.event.extendedProps;
                document.getElementById('modalEventTitle').textContent = info.event.title;
                document.getElementById('modalEventNumber').textContent = props.agenda_number || '';
                document.getElementById('modalEventTime').textContent = props.time_display || '';
                document.getElementById('modalEventLocation').textContent = props.location || '';
                document.getElementById('modalEventCategory').textContent = props.category || '';
                document.getElementById('modalEventStatus').textContent = props.status_label || props.status;
                document.getElementById('modalEventLink').href = info.event.url;

                const myModal = new bootstrap.Modal(document.getElementById('eventModal'));
                myModal.show();
            }
        });

        calendar.render();
    });

    function reloadCalendarEvents() {
        if (calendar) {
            calendar.refetchEvents();
        }
    }
</script>
@endpush
@endsection
