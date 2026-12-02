@extends('layouts.app')

@section('title', 'Notifikasaun Agenda Ministru')

@section('content')
<div class="container-fluid py-3">

    <!-- Header Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('agenda.dashboard') }}">Agenda Ministru</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Notifikasaun</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-bell-fill text-warning me-2"></i>Notifikasaun Agenda Institusionál
            </h3>
            <p class="text-muted small mb-0">Alerta automátiku bainhira iha agenda foun, oráriu muda, adia ka kansela.</p>
        </div>
        <div>
            <form action="{{ route('agenda.notifications.read_all') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-check2-all me-1"></i> Marka Lee Hotu
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @forelse($notifications as $notif)
                    <div class="list-group-item p-4 {{ !$notif->is_read ? 'bg-light bg-opacity-75' : '' }}">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div class="d-flex align-items-start gap-3">
                                @php
                                    $iconMap = [
                                        'published' => ['icon' => 'bi-calendar-plus-fill', 'class' => 'bg-primary text-white'],
                                        'rescheduled' => ['icon' => 'bi-clock-history', 'class' => 'bg-warning text-dark'],
                                        'postponed' => ['icon' => 'bi-hourglass-split', 'class' => 'bg-info text-dark'],
                                        'cancelled' => ['icon' => 'bi-x-circle-fill', 'class' => 'bg-danger text-white'],
                                        'completed' => ['icon' => 'bi-check-circle-fill', 'class' => 'bg-success text-white'],
                                        'updated' => ['icon' => 'bi-pencil-fill', 'class' => 'bg-secondary text-white'],
                                    ];
                                    $ico = $iconMap[$notif->type] ?? ['icon' => 'bi-bell-fill', 'class' => 'bg-primary text-white'];
                                @endphp
                                <span class="p-2 rounded-circle {{ $ico['class'] }} d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                                    <i class="bi {{ $ico['icon'] }} fs-5"></i>
                                </span>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">{{ $notif->title }}</h6>
                                    <p class="text-muted small mb-2">{{ $notif->message }}</p>
                                    <div class="d-flex align-items-center gap-2 small text-muted">
                                        <span><i class="bi bi-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}</span>
                                        @if($notif->agenda)
                                            &bull;
                                            <a href="{{ route('agenda.show', $notif->agenda_id) }}" class="text-primary fw-semibold text-decoration-none">
                                                Haree Agenda ({{ $notif->agenda->agenda_number }})
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if(!$notif->is_read)
                                <form action="{{ route('agenda.notifications.read', $notif->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill" title="Marka nu'udar lee ona">
                                        <i class="bi bi-check2"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bell-slash fs-2 d-block mb-2 opacity-50"></i>
                        La iha notifikasaun foun.
                    </div>
                @endforelse
            </div>

            @if($notifications->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
