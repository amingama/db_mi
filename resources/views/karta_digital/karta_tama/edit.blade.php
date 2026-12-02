@extends('layouts.app')

@section('title', 'Edita Karta Tama - ' . $letter->reference_number)
@section('page_title', 'Edita Karta Tama: ' . $letter->reference_number)

@section('content')
<div class="container-fluid px-0">

    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <a href="{{ route('karta_digital.karta_tama.show', $letter->id) }}" class="text-decoration-none text-muted small">
                        <i class="bi bi-arrow-left me-1"></i>Fila ba Detallu
                    </a>
                    <h4 class="fw-bold text-dark mb-0 mt-1">Edita Karta Tama: {{ $letter->reference_number }}</h4>
                </div>
                <span class="badge bg-light text-dark border font-monospace">{{ $letter->reference_number }}</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('karta_digital.karta_tama.update', $letter->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">No. Referénsia Orijinál</label>
                        <input type="text" name="original_reference_number" class="form-control" value="{{ old('original_reference_number', $letter->original_reference_number) }}">
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Data Dokumentu <span class="text-danger">*</span></label>
                        <input type="date" name="document_date" class="form-control" value="{{ old('document_date', $letter->document_date ? \Carbon\Carbon::parse($letter->document_date)->format('Y-m-d') : '') }}" required>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Data Simu <span class="text-danger">*</span></label>
                        <input type="date" name="received_date" class="form-control" value="{{ old('received_date', $letter->received_date ? \Carbon\Carbon::parse($letter->received_date)->format('Y-m-d') : '') }}" required>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Kategoria <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            @foreach(['Ofisiál', 'Konvite', 'Sirkulár', 'Notifikasaun', 'Relatóriu', 'Pedidu', 'Seluk'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', $letter->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Prioridade <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select" required>
                            @foreach(['baixa' => 'Baixa', 'normal' => 'Normal', 'alta' => 'Alta', 'urjente' => 'Urjente'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('priority', $letter->priority) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Konfidensialidade <span class="text-danger">*</span></label>
                        <select name="confidentiality" class="form-select" required>
                            @foreach(['publiku' => 'Públiku', 'internu' => 'Internu', 'konfidensial' => 'Konfidensiál', 'sekretu' => 'Sekretu'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('confidentiality', $letter->confidentiality) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Asuntu Karta <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" value="{{ old('subject', $letter->subject) }}" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Deskrisaun / Konteúdu</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description', $letter->description) }}</textarea>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Observasaun</label>
                        <textarea name="observations" rows="4" class="form-control">{{ old('observations', $letter->observations) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Aumenta Failu Anexu Foun</label>
                        <input type="file" name="attachments[]" class="form-control" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                    </div>
                </div>

                <div class="d-flex justify-content-between pt-3 border-top">
                    <a href="{{ route('karta_digital.karta_tama.show', $letter->id) }}" class="btn btn-secondary">Kansela</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Rai Mudansa</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
