@extends('layouts.app')

@section('page_title', 'Detalle Informasaun')

@section('content')
<style>
    .notice-detail-content {
        font-size: 1.02rem;
        line-height: 1.8;
        color: #212529;
    }
    .notice-detail-content p {
        margin-bottom: 1.25rem;
    }
    .attachment-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        transition: all 0.2s ease-in-out;
    }
    .attachment-box:hover {
        background: #edf2f7;
        border-color: #cbd5e1;
    }
    @media print {
        #sidebar, .top-navbar, .no-print, .btn, .flag-stripe {
            display: none !important;
        }
        #content {
            margin: 0 !important;
            padding: 0 !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>

<div class="container-fluid px-0">
    <!-- Breadcrumb & Back button -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 no-print">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('papan_informasaun.index') }}" class="text-decoration-none">Papan Informasaun</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detalle Anúnsiu</li>
            </ol>
        </nav>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm shadow-sm" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i> Imprime (Print)
            </button>
            <a href="{{ route('papan_informasaun.index') }}" class="btn btn-light btn-sm border shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Fila ba Lista
            </a>
            @if(auth()->user()->isAdmin() || $notice->user_id === auth()->user()->id)
                <a href="{{ route('papan_informasaun.edit', $notice->id) }}" class="btn btn-primary btn-sm shadow-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edita
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 no-print" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Main Article Container -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden p-4 p-md-5 mb-4">
                
                <!-- Institutional Header for Print / Official Notice -->
                <div class="d-none d-print-block text-center mb-4 border-bottom pb-3">
                    <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL Logo" style="width: 70px; height: 70px;">
                    <h5 class="fw-bold mb-0 mt-2">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</h5>
                    <h6 class="fw-bold mb-0">MINISTÉRIO DO INTERIOR</h6>
                    <small class="text-muted">PAPAN INFORMASAUN DIGITAL OFISIÁL</small>
                </div>

                <!-- Badges Row -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    @php $cat = $notice->category; @endphp
                    @if($cat)
                        <span class="badge rounded-pill px-3 py-2" style="background-color: {{ $cat->color }}; color: #ffffff;">
                            <i class="{{ $cat->icon }} me-1"></i>{{ $cat->name }}
                        </span>
                    @endif

                    <span class="badge rounded-pill px-3 py-2 {{ $notice->importance_badge_class }}">
                        <i class="{{ $notice->importance_icon }} me-1"></i>{{ $notice->importance_level }}
                    </span>

                    @if($notice->is_pinned)
                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2 shadow-sm">
                            <i class="bi bi-pin-angle-fill me-1"></i>Anúnsiu Fixado
                        </span>
                    @endif

                    @if($notice->isExpired())
                        <span class="badge rounded-pill bg-secondary text-white px-3 py-2">
                            <i class="bi bi-clock-history me-1"></i>Validade Remata Ona
                        </span>
                    @else
                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success px-3 py-2">
                            <i class="bi bi-broadcast me-1"></i>Ativu & Válidu
                        </span>
                    @endif
                </div>

                <!-- Full Title -->
                <h3 class="fw-bold text-dark mb-3">{{ $notice->titulo }}</h3>

                <!-- Meta Information Banner -->
                <div class="bg-light rounded-3 p-3 mb-4 border">
                    <div class="row g-2 small text-muted">
                        <div class="col-12 col-sm-6">
                            <div><i class="bi bi-person-circle text-primary me-2"></i><strong>Autor:</strong> {{ $notice->autor_naran }}</div>
                            @if($notice->departamentu)
                                <div class="mt-1"><i class="bi bi-building text-primary me-2"></i><strong>Departamentu:</strong> {{ $notice->departamentu }}</div>
                            @endif
                            @if($notice->pozisaun)
                                <div class="mt-1"><i class="bi bi-award text-primary me-2"></i><strong>Kargu:</strong> {{ $notice->pozisaun }}</div>
                            @endif
                        </div>
                        <div class="col-12 col-sm-6">
                            <div>
                                <i class="bi bi-calendar3 text-primary me-2"></i><strong>Data Publikasaun:</strong> 
                                {{ $notice->data_publikasaun ? $notice->data_publikasaun->format('d/m/Y') : $notice->created_at->format('d/m/Y') }}
                                @if($notice->oras_publikasaun)
                                    <span class="ms-1">({{ substr($notice->oras_publikasaun, 0, 5) }} TL)</span>
                                @endif
                            </div>
                            @if($notice->data_hahu_validade || $notice->data_remata_validade)
                                <div class="mt-1 text-danger">
                                    <i class="bi bi-hourglass-split text-danger me-2"></i><strong>Validade:</strong>
                                    {{ $notice->data_hahu_validade ? $notice->data_hahu_validade->format('d/m/Y') : 'Agora' }} 
                                    to'o 
                                    {{ $notice->data_remata_validade ? $notice->data_remata_validade->format('d/m/Y') : 'Sem limite' }}
                                </div>
                            @endif
                            <div class="mt-1">
                                <i class="bi bi-eye text-primary me-2"></i><strong>Visualizasaun:</strong> {{ number_format($notice->views_count) }} vezes
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Featured Image / Banner (if any) -->
                @if($notice->featured_image && file_exists(public_path($notice->featured_image)))
                    <div class="mb-4 text-center">
                        <img src="{{ asset($notice->featured_image) }}" alt="{{ $notice->titulo }}" class="img-fluid rounded-4 shadow-sm" style="max-height: 450px; width: 100%; object-fit: cover;">
                    </div>
                @endif

                <!-- Full Content Body -->
                <div class="notice-detail-content mb-4" style="white-space: pre-wrap;">{{ $notice->konteudu }}</div>

                <!-- Attachments Section -->
                @if($notice->attachments->isNotEmpty())
                    <div class="border-top pt-4 mt-4">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="bi bi-paperclip text-primary me-1"></i>
                            Dokumentu & Arkivu Aneksu ({{ $notice->attachments->count() }})
                        </h6>

                        <div class="row g-3">
                            @foreach($notice->attachments as $att)
                                <div class="col-12 col-md-6">
                                    <div class="attachment-box d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2 overflow-hidden me-2">
                                            <i class="{{ $att->icon_class }} fs-2 flex-shrink-0"></i>
                                            <div class="overflow-hidden">
                                                <div class="fw-semibold text-truncate small" title="{{ $att->file_name }}">
                                                    {{ $att->file_name }}
                                                </div>
                                                <div class="text-muted" style="font-size: 0.72rem;">
                                                    {{ $att->human_file_size }} &bull; {{ strtoupper($att->file_type) }}
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{ route('papan_informasaun.download', $att->id) }}" class="btn btn-outline-primary btn-sm flex-shrink-0" title="Download">
                                            <i class="bi bi-download me-1"></i>Download
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </div>

        <!-- Sidebar Information (Metadata, Reads, Related Notices) -->
        <div class="col-12 col-lg-4 no-print">
            
            <!-- Quick Action Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Asaun</h6>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Imprime Informasaun
                    </button>
                    @if(auth()->user()->isAdmin() || $notice->user_id === auth()->user()->id)
                        <a href="{{ route('papan_informasaun.edit', $notice->id) }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil-square me-2"></i>Edita Informasaun
                        </a>
                        <form action="{{ route('papan_informasaun.destroy', $notice->id) }}" method="POST" onsubmit="return confirm('Tebes atu hamoos anúnsiu ida-ne\'e?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash3 me-2"></i>Hamoos Informasaun
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Read Receipts / Readers Card (for Admin/Author) -->
            @if(auth()->user()->isAdmin() || $notice->user_id === auth()->user()->id)
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Funsionáriu ne'ebé Lee ona</h6>
                    <span class="badge bg-primary rounded-pill">{{ $notice->reads->count() }}</span>
                </div>
                
                <div class="list-group list-group-flush small" style="max-height: 220px; overflow-y: auto;">
                    @forelse($notice->reads->sortByDesc('read_at')->take(15) as $read)
                        <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2-circle text-success"></i>
                                <span class="fw-semibold">{{ $read->user->name ?? 'Utilizador' }}</span>
                            </div>
                            <span class="text-muted" style="font-size: 0.72rem;">{{ $read->read_at ? $read->read_at->format('d/m H:i') : '' }}</span>
                        </div>
                    @empty
                        <div class="text-muted py-2">Seidauk iha rejistu lee.</div>
                    @endforelse
                </div>
            </div>
            @endif

            <!-- Related Announcements in same category -->
            @if($relatedNotices->isNotEmpty())
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-collection-fill text-primary me-2"></i>Anúnsiu Seluk iha Kategoria Hanesan</h6>
                <div class="list-group list-group-flush">
                    @foreach($relatedNotices as $rel)
                        <a href="{{ route('papan_informasaun.show', $rel->id) }}" class="list-group-item list-group-item-action px-0 py-2 border-0 mb-2">
                            <div class="fw-semibold text-dark small">{{ $rel->titulo }}</div>
                            <div class="d-flex align-items-center justify-content-between mt-1 text-muted" style="font-size: 0.72rem;">
                                <span><i class="bi bi-person me-1"></i>{{ $rel->autor_naran }}</span>
                                <span>{{ $rel->data_publikasaun ? $rel->data_publikasaun->format('d/m/Y') : '' }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
