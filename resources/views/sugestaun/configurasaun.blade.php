@extends('layouts.app')

@section('title', 'Konfigurasaun Sugestões e Crítica')

@section('content')
<div class="container-fluid py-3">

    <!-- Header & Action -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('sugestaun.dashboard') }}">Sugestões e Crítica</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Konfigurasaun</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-gear-fill text-danger me-2"></i>Konfigurasaun Kategoria & Sistema
            </h3>
            <p class="text-muted small mb-0">
                Jestaun kategoria ofisiál ba sujestaun no krítika konstrutiva iha Ministério do Interior.
            </p>
        </div>
        <div>
            <button type="button" class="btn btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#newCategoryModal">
                <i class="bi bi-plus-circle-fill me-1"></i> Aumenta Kategoria Foun
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Categories List Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
            <h5 class="fw-bold text-dark mb-0">Lista Kategoria Ativu & Inativu</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted">
                            <th class="ps-4">No.</th>
                            <th>Naran Kategoria</th>
                            <th>Kódigu</th>
                            <th>Icon</th>
                            <th>Deskrisaun</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $idx => $cat)
                            <tr>
                                <td class="ps-4 text-muted">{{ $idx + 1 }}</td>
                                <td class="fw-semibold text-dark">
                                    <span class="badge bg-{{ $cat->badge_color ?? 'primary' }} me-2">
                                        <i class="bi {{ $cat->icon ?: 'bi-chat' }}"></i>
                                    </span>
                                    {{ $cat->name }}
                                </td>
                                <td class="font-monospace small text-muted">{{ $cat->code }}</td>
                                <td><code>{{ $cat->icon }}</code></td>
                                <td class="small text-muted" style="max-width: 300px;">
                                    {{ $cat->description ?: '-' }}
                                </td>
                                <td>
                                    @if($cat->is_active)
                                        <span class="badge bg-success rounded-pill">Ativu</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill">Inativu</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('sugestaun.config.category.toggle', $cat->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $cat->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3">
                                            {{ $cat->is_active ? 'Desativa' : 'Ativa' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Seidauk iha kategoria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Modal Aumenta Kategoria -->
<div class="modal fade" id="newCategoryModal" tabindex="-1" aria-labelledby="newCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('sugestaun.config.category.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="newCategoryModalLabel">
                        <i class="bi bi-tag-fill text-primary me-2"></i>Kria Kategoria Foun
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Naran Kategoria <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Ezemplu: Proposta Digitisasaun" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Icon Bootstrap</label>
                        <input type="text" name="icon" class="form-control" placeholder="Ezemplu: bi-cpu-fill" value="bi-chat-left-text">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Kór Badge</label>
                        <select name="badge_color" class="form-select">
                            <option value="primary" selected>Azul (Primary)</option>
                            <option value="success">Matak (Success)</option>
                            <option value="warning">Kinur (Warning)</option>
                            <option value="danger">Mean (Danger)</option>
                            <option value="info">Azul Naroman (Info)</option>
                            <option value="dark">Metan (Dark)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Deskrisaun</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Esplikasaun badak kona-ba kategoria ne'e..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Rai Kategoria</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
