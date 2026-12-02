@extends('layouts.app')

@section('title', 'Folder & Arquivu Digital - Karta Digital')
@section('page_title', 'Folder / Arquivu Digital')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-warning bg-opacity-25 text-dark px-2 py-1 fs-6 border border-warning">
                    <i class="bi bi-folder-fill me-1 text-warning"></i>ARQUIVU DIGITAL
                </span>
                <span class="badge bg-light text-secondary border">Ministério do Interior</span>
            </div>
            <h4 class="fw-bold text-dark mb-1">Estrutura Folder & Arquivu Digital</h4>
            <p class="text-muted small mb-0">Arkivu automatizadu tuir Unidade Orgánika MI, Entidade Externa no Tinan Fiskál.</p>
        </div>
    </div>

    <!-- Explorer Grid -->
    <div class="row g-3 mb-4">
        <!-- Left Pane: Folder Tree -->
        <div class="col-12 col-lg-4 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white p-3 border-bottom">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-folder2-open text-warning me-2"></i>Diretóriu Arkivu</h6>
                </div>
                <div class="card-body p-2" style="max-height: 700px; overflow-y: auto;">
                    <ul class="list-unstyled mb-0 small">
                        @foreach($rootFolders as $root)
                            <li class="mb-2">
                                <a href="{{ route('karta_digital.folders.index', ['folder_id' => $root->id]) }}" 
                                   class="d-flex align-items-center gap-2 p-2 rounded text-decoration-none {{ ($currentFolder && $currentFolder->id === $root->id) ? 'bg-primary text-white fw-bold' : 'text-dark hover-bg-light' }}">
                                    <i class="bi bi-folder-fill {{ ($currentFolder && $currentFolder->id === $root->id) ? 'text-white' : 'text-warning' }} fs-5"></i>
                                    <span class="text-truncate">{{ $root->name }}</span>
                                </a>

                                @if($root->children->isNotEmpty())
                                    <ul class="list-unstyled ps-3 mt-1 border-start ms-2">
                                        @foreach($root->children as $sub)
                                            <li class="mb-1">
                                                <a href="{{ route('karta_digital.folders.index', ['folder_id' => $sub->id]) }}" 
                                                   class="d-flex align-items-center gap-2 p-1 px-2 rounded text-decoration-none {{ ($currentFolder && $currentFolder->id === $sub->id) ? 'bg-primary text-white fw-bold' : 'text-muted hover-bg-light' }}">
                                                    <i class="bi bi-folder {{ ($currentFolder && $currentFolder->id === $sub->id) ? 'text-white' : 'text-warning' }}"></i>
                                                    <span class="text-truncate" style="font-size: 0.82rem;">{{ $sub->name }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Pane: Current Folder View -->
        <div class="col-12 col-lg-8 col-xl-9">
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <!-- Breadcrumbs bar -->
                <div class="card-header bg-white p-3 border-bottom d-flex align-items-center justify-content-between">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item"><a href="{{ route('karta_digital.folders.index') }}"><i class="bi bi-house-door"></i> Arkivu</a></li>
                            @foreach($breadcrumbs as $b)
                                @if($loop->last)
                                    <li class="breadcrumb-item active fw-bold text-primary">{{ $b->name }}</li>
                                @else
                                    <li class="breadcrumb-item"><a href="{{ route('karta_digital.folders.index', ['folder_id' => $b->id]) }}">{{ $b->name }}</a></li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                    @if($currentFolder)
                        <span class="badge bg-light text-dark border font-monospace">Tinan: {{ $currentFolder->year }}</span>
                    @endif
                </div>

                <div class="card-body p-3 p-md-4">
                    <!-- Subfolders Grid -->
                    @if($childFolders->isNotEmpty())
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-folder text-warning me-2"></i>Sub-Folder Sira ({{ $childFolders->count() }})</h6>
                        <div class="row g-2 mb-4">
                            @foreach($childFolders as $cf)
                                <div class="col-6 col-md-4 col-xl-3">
                                    <a href="{{ route('karta_digital.folders.index', ['folder_id' => $cf->id]) }}" class="p-3 rounded-3 border bg-light d-flex align-items-center gap-2 text-decoration-none text-dark hover-shadow transition">
                                        <i class="bi bi-folder-fill text-warning fs-3"></i>
                                        <div class="overflow-hidden">
                                            <div class="fw-bold text-truncate small" title="{{ $cf->name }}">{{ $cf->name }}</div>
                                            <small class="text-muted" style="font-size: 0.72rem;">{{ $cf->year }}</small>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Documents Inside This Folder -->
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-file-earmark-text text-primary me-2"></i>Dokumentu iha Folder Ne'e</h6>

                    <!-- Tabs: Karta Tama vs Karta Sai -->
                    <ul class="nav nav-tabs mb-3" id="folderDocTabs">
                        <li class="nav-item">
                            <a class="nav-link active fw-semibold small" data-bs-toggle="tab" href="#tabFolderIncoming">
                                <i class="bi bi-inbox me-1"></i>Karta Tama ({{ $incomingLetters->count() }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold small" data-bs-toggle="tab" href="#tabFolderOutgoing">
                                <i class="bi bi-send me-1"></i>Karta Sai ({{ $outgoingLetters->count() }})
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- Incoming -->
                        <div class="tab-pane fade show active" id="tabFolderIncoming">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No. Referénsia</th>
                                            <th>Data Simu</th>
                                            <th>Remetente</th>
                                            <th>Asuntu</th>
                                            <th class="text-center">Failu</th>
                                            <th class="text-end">Asaun</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($incomingLetters as $inc)
                                            <tr>
                                                <td class="fw-bold font-monospace text-primary">{{ $inc->reference_number }}</td>
                                                <td>{{ $inc->received_date ? \Carbon\Carbon::parse($inc->received_date)->format('d/m/Y') : '-' }}</td>
                                                <td>{{ $inc->sender_institution_name ?: ($inc->senderInstitution->name ?? '-') }}</td>
                                                <td class="text-truncate" style="max-width: 250px;">{{ $inc->subject }}</td>
                                                <td class="text-center">
                                                    @if($inc->attachments->count() > 0)
                                                        <span class="badge bg-light text-primary border">{{ $inc->attachments->count() }} failu</span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('karta_digital.karta_tama.show', $inc->id) }}" class="btn btn-xs btn-outline-primary"><i class="bi bi-eye"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted fst-italic">La iha karta tama iha folder ne'e.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Outgoing -->
                        <div class="tab-pane fade" id="tabFolderOutgoing">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No. Referénsia</th>
                                            <th>Data Karta</th>
                                            <th>Destinatáriu</th>
                                            <th>Asuntu</th>
                                            <th class="text-center">Failu</th>
                                            <th class="text-end">Asaun</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($outgoingLetters as $out)
                                            <tr>
                                                <td class="fw-bold font-monospace text-primary">{{ $out->reference_number }}</td>
                                                <td>{{ $out->document_date ? \Carbon\Carbon::parse($out->document_date)->format('d/m/Y') : '-' }}</td>
                                                <td>{{ $out->recipient_institution_name ?: ($out->externalInstitution->name ?? '-') }}</td>
                                                <td class="text-truncate" style="max-width: 250px;">{{ $out->subject }}</td>
                                                <td class="text-center">
                                                    @if($out->attachments->count() > 0)
                                                        <span class="badge bg-light text-primary border">{{ $out->attachments->count() }} failu</span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('karta_digital.karta_sai.show', $out->id) }}" class="btn btn-xs btn-outline-primary"><i class="bi bi-eye"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted fst-italic">La iha karta sai iha folder ne'e.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<style>
.hover-bg-light:hover { background-color: #f1f5f9; }
.hover-shadow:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); transform: translateY(-2px); }
.transition { transition: all 0.2s ease; }
</style>
@endsection
