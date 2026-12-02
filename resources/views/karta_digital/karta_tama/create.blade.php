@extends('layouts.app')

@section('title', 'Input Karta Tama - Rejistu Karta Foun')
@section('page_title', 'Rejistu Karta Tama Foun')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <a href="{{ route('karta_digital.karta_tama.index') }}" class="text-decoration-none text-muted small">
                            <i class="bi bi-arrow-left me-1"></i>Fila ba Lista
                        </a>
                        <span class="text-muted">/</span>
                        <span class="badge bg-primary text-white">Formuláriu Entrada</span>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Rejistu Karta Tama Foun</h4>
                    <p class="text-muted small mb-0">Prenxe dadus karta tama tuir dokumentu ofisiál ne'ebé simu.</p>
                </div>
                <div>
                    <span class="badge bg-light text-primary border px-3 py-2 font-monospace fs-6">
                        <i class="bi bi-hash me-1"></i>No. Ref: {{ $newRef }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('karta_digital.karta_tama.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Section 1: Informasaun Bázika Dokumentu -->
                <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                    <i class="bi bi-info-circle-fill me-2"></i>1. Informasaun Bázika Dokumentu
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Tipu Karta <span class="text-danger">*</span></label>
                        <select name="type" id="letter_type" class="form-select @error('type') is-invalid @enderror" required onchange="toggleSenderSections()">
                            <option value="externa" {{ old('type', 'externa') === 'externa' ? 'selected' : '' }}>Externa (Husi Liur MI)</option>
                            <option value="interna" {{ old('type') === 'interna' ? 'selected' : '' }}>Interna (Entre Unidade MI)</option>
                        </select>
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Data Dokumentu <span class="text-danger">*</span></label>
                        <input type="date" name="document_date" class="form-control @error('document_date') is-invalid @enderror" value="{{ old('document_date', date('Y-m-d')) }}" required>
                        @error('document_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Data Simu <span class="text-danger">*</span></label>
                        <input type="date" name="received_date" class="form-control @error('received_date') is-invalid @enderror" value="{{ old('received_date', date('Y-m-d')) }}" required>
                        @error('received_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Oras Simu</label>
                        <input type="time" name="received_time" class="form-control @error('received_time') is-invalid @enderror" value="{{ old('received_time', date('H:i')) }}">
                        @error('received_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">No. Referénsia Orijinál (Karta husi Liur)</label>
                        <input type="text" name="original_reference_number" class="form-control font-monospace @error('original_reference_number') is-invalid @enderror" placeholder="Ezemplu: 045/G-MS/XI/2026" value="{{ old('original_reference_number') }}">
                        <small class="text-muted" style="font-size: 0.72rem;">Númeru ofisiál ne'ebé hakerek iha karta orijinal.</small>
                        @error('original_reference_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Kategoria <span class="text-danger">*</span></label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                            <option value="Ofisiál" {{ old('category') === 'Ofisiál' ? 'selected' : '' }}>Ofisiál</option>
                            <option value="Konvite" {{ old('category') === 'Konvite' ? 'selected' : '' }}>Konvite</option>
                            <option value="Sirkulár" {{ old('category') === 'Sirkulár' ? 'selected' : '' }}>Sirkulár</option>
                            <option value="Notifikasaun" {{ old('category') === 'Notifikasaun' ? 'selected' : '' }}>Notifikasaun</option>
                            <option value="Relatóriu" {{ old('category') === 'Relatóriu' ? 'selected' : '' }}>Relatóriu</option>
                            <option value="Pedidu" {{ old('category') === 'Pedidu' ? 'selected' : '' }}>Pedidu / Solisitasaun</option>
                            <option value="Seluk" {{ old('category') === 'Seluk' ? 'selected' : '' }}>Seluk</option>
                        </select>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-2">
                        <label class="form-label small fw-bold">Prioridade <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                            <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="urjente" {{ old('priority') === 'urjente' ? 'selected' : '' }}>Urjente</option>
                            <option value="alta" {{ old('priority') === 'alta' ? 'selected' : '' }}>Alta</option>
                            <option value="baixa" {{ old('priority') === 'baixa' ? 'selected' : '' }}>Baixa</option>
                        </select>
                        @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Konfidensialidade <span class="text-danger">*</span></label>
                        <select name="confidentiality" class="form-select @error('confidentiality') is-invalid @enderror" required>
                            <option value="internu" {{ old('confidentiality', 'internu') === 'internu' ? 'selected' : '' }}>Internu</option>
                            <option value="publiku" {{ old('confidentiality') === 'publiku' ? 'selected' : '' }}>Públiku</option>
                            <option value="konfidensial" {{ old('confidentiality') === 'konfidensial' ? 'selected' : '' }}>Konfidensiál</option>
                            <option value="sekretu" {{ old('confidentiality') === 'sekretu' ? 'selected' : '' }}>Sekretu</option>
                        </select>
                        @error('confidentiality') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Section 2: Remetente (Origem / Husi) -->
                <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                    <i class="bi bi-box-arrow-in-right me-2"></i>2. Remetente (Origem / Husi Sira Ne'ebé Haruka)
                </h6>

                <!-- 2A. Sender Externa -->
                <div id="sender_external_box" class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Instituisaun Externa (Ministériu / Embaixada)</label>
                        <select name="sender_institution_id" id="sender_institution_id" class="form-select" onchange="fillExternalName(this)">
                            <option value="">-- Hili husi Lista Governu / Embaixada --</option>
                            <optgroup label="Ministériu & Órgaun Soberania (IX Governu)">
                                @foreach($externalMinistries as $min)
                                    <option value="{{ $min->id }}" data-name="{{ $min->name }}">{{ $min->name }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Embaixada & Misaun Diplomátika">
                                @foreach($externalEmbassies as $emb)
                                    <option value="{{ $emb->id }}" data-name="{{ $emb->name }}">{{ $emb->name }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Naran Instituisaun / Entidade Remetente</label>
                        <input type="text" name="sender_institution_name" id="sender_institution_name" class="form-control" placeholder="Ezemplu: Ministériu Finansas ka Embaixada Portugál" value="{{ old('sender_institution_name') }}">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Naran Ema Ne'ebé Asina / Haruka (Opcional)</label>
                        <input type="text" name="sender_name" class="form-control" placeholder="Ezemplu: S.E. Ministru Finansas" value="{{ old('sender_name') }}">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Kargu / Pozisaun Remetente</label>
                        <input type="text" name="sender_position" class="form-control" placeholder="Ezemplu: Ministru / Embaixadór / Diretór" value="{{ old('sender_position') }}">
                    </div>
                </div>

                <!-- 2B. Sender Interna (MI) -->
                <div id="sender_internal_box" class="row g-3 mb-4 d-none">
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Diresaun Jerál (Remetente)</label>
                        <select name="sender_unit_dg_id" class="form-select">
                            <option value="">-- Hili Diresaun Jerál --</option>
                            @foreach($diresoensGerais as $dg)
                                <option value="{{ $dg->id }}">{{ $dg->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Diresaun Nasionál</label>
                        <select name="sender_unit_dn_id" class="form-select">
                            <option value="">-- Hili Diresaun Nasionál --</option>
                            @foreach($diresoensNacionais as $dn)
                                <option value="{{ $dn->id }}">{{ $dn->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Departamentu</label>
                        <select name="sender_unit_dep_id" class="form-select">
                            <option value="">-- Hili Departamentu --</option>
                            @foreach($departamentos as $dep)
                                <option value="{{ $dep->id }}">{{ $dep->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Secção</label>
                        <select name="sender_unit_sec_id" class="form-select">
                            <option value="">-- Hili Secção --</option>
                            @foreach($seccaos as $sec)
                                <option value="{{ $sec->id }}">{{ $sec->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Section 3: Destinatáriu (Destino / Ba Sé) -->
                <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                    <i class="bi bi-geo-alt-fill me-2"></i>3. Destinatáriu iha Ministério do Interior (Destino / Ba Sé)
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Diresaun Jerál / Gabinete Destinu</label>
                        <select name="target_dg_id" class="form-select">
                            <option value="">-- Hili Diresaun Jerál --</option>
                            @foreach($diresoensGerais as $dg)
                                <option value="{{ $dg->id }}" {{ old('target_dg_id') == $dg->id ? 'selected' : '' }}>{{ $dg->naran }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Diresaun Nasionál Destinu</label>
                        <select name="target_dn_id" class="form-select">
                            <option value="">-- Hili Diresaun Nasionál --</option>
                            @foreach($diresoensNacionais as $dn)
                                <option value="{{ $dn->id }}" {{ old('target_dn_id') == $dn->id ? 'selected' : '' }}>{{ $dn->naran }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Departamentu Destinu</label>
                        <select name="target_dep_id" class="form-select">
                            <option value="">-- Hili Departamentu --</option>
                            @foreach($departamentos as $dep)
                                <option value="{{ $dep->id }}" {{ old('target_dep_id') == $dep->id ? 'selected' : '' }}>{{ $dep->naran }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Naran Destinatáriu (Pessoa Spesífiku)</label>
                        <input type="text" name="target_name" class="form-control" placeholder="Ezemplu: S.E. Ministru do Interior ka Diretor Geral DGAF" value="{{ old('target_name') }}">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Kargu Destinatáriu</label>
                        <input type="text" name="target_position" class="form-control" placeholder="Ezemplu: Diretór Jerál / Diretór Nasionál" value="{{ old('target_position') }}">
                    </div>
                </div>

                <!-- Section 4: Asuntu, Resumu & Failu Anexu -->
                <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                    <i class="bi bi-file-text-fill me-2"></i>4. Asuntu, Resumu & Failu Anexu
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label small fw-bold">Asuntu Karta (Subject) <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="Hakerek asuntu prinsipál karta nian..." value="{{ old('subject') }}" required>
                        @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Deskrisaun / Konteúdu Resumu</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Ponto prinsipal husi karta tama ne'e...">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Observasaun / Nota Adisionál</label>
                        <textarea name="observations" rows="4" class="form-control" placeholder="Nota relevante seluk...">{{ old('observations') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Failu Anexu (PDF, DOCX, XLSX, Imaxen) - Máx. 20MB</label>
                        <input type="file" name="attachments[]" class="form-control @error('attachments.*') is-invalid @enderror" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                        <small class="text-muted" style="font-size: 0.75rem;">Ita-boot bele hili failu liu ida (multi-file). Failu sira sei rai ho seguru iha arkivu digital.</small>
                        @error('attachments.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('karta_digital.karta_tama.index') }}" class="btn btn-secondary px-3">Kansela</a>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
                        <i class="bi bi-check-circle-fill me-2"></i>Rejistu Karta Tama
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
function toggleSenderSections() {
    const type = document.getElementById('letter_type').value;
    const extBox = document.getElementById('sender_external_box');
    const intBox = document.getElementById('sender_internal_box');

    if (type === 'interna') {
        extBox.classList.add('d-none');
        intBox.classList.remove('d-none');
    } else {
        extBox.classList.remove('d-none');
        intBox.classList.add('d-none');
    }
}

function fillExternalName(select) {
    const selectedOption = select.options[select.selectedIndex];
    const name = selectedOption.getAttribute('data-name');
    if (name) {
        document.getElementById('sender_institution_name').value = name;
    }
}
</script>
@endsection
