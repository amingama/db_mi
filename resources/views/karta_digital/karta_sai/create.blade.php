@extends('layouts.app')

@section('title', 'Kria Karta Sai Foun')
@section('page_title', 'Kria Karta Sai Foun (Outgoing)')

@section('content')
<div class="container-fluid px-0">

    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <a href="{{ route('karta_digital.karta_sai.index') }}" class="text-decoration-none text-muted small">
                            <i class="bi bi-arrow-left me-1"></i>Fila ba Lista Karta Sai
                        </a>
                        <span class="text-muted">/</span>
                        <span class="badge bg-warning text-dark">Formuláriu Sai</span>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Kria Karta Sai Foun</h4>
                    <p class="text-muted small mb-0">Prenxe formuláriu karta sai no submete ba workflow aprovasaun superior jerárkiku.</p>
                </div>
                <div>
                    <span class="badge bg-light text-primary border px-3 py-2 font-monospace fs-6">
                        <i class="bi bi-hash me-1"></i>No. Ref: {{ $newRef }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('karta_digital.karta_sai.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Section 1: Informasaun Bázika -->
                <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                    <i class="bi bi-info-circle-fill me-2"></i>1. Informasaun Bázika Dokumentu
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Destinu Prinsipál <span class="text-danger">*</span></label>
                        <select name="type" id="outgoing_type" class="form-select @error('type') is-invalid @enderror" required onchange="toggleRecipientType()">
                            <option value="externa_ministeriu" {{ old('type') === 'externa_ministeriu' ? 'selected' : '' }}>Ministériu (Governu Constitucional)</option>
                            <option value="externa_embaixada" {{ old('type') === 'externa_embaixada' ? 'selected' : '' }}>Embaixada & Misaun Diplomátika</option>
                            <option value="interna" {{ old('type') === 'interna' ? 'selected' : '' }}>Interna (Entre Unidade MI)</option>
                            <option value="externa_seluk" {{ old('type') === 'externa_seluk' ? 'selected' : '' }}>Entidade Seluk / Privadu</option>
                        </select>
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold">Data Dokumentu <span class="text-danger">*</span></label>
                        <input type="date" name="document_date" class="form-control @error('document_date') is-invalid @enderror" value="{{ old('document_date', date('Y-m-d')) }}" required>
                        @error('document_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-md-2">
                        <label class="form-label small fw-bold">Kategoria <span class="text-danger">*</span></label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                            <option value="Ofisiál" {{ old('category') === 'Ofisiál' ? 'selected' : '' }}>Ofisiál</option>
                            <option value="Sirkulár" {{ old('category') === 'Sirkulár' ? 'selected' : '' }}>Sirkulár</option>
                            <option value="Konvite" {{ old('category') === 'Konvite' ? 'selected' : '' }}>Konvite</option>
                            <option value="Notifikasaun" {{ old('category') === 'Notifikasaun' ? 'selected' : '' }}>Notifikasaun</option>
                            <option value="Despaxu" {{ old('category') === 'Despaxu' ? 'selected' : '' }}>Despaxu</option>
                            <option value="Relatóriu" {{ old('category') === 'Relatóriu' ? 'selected' : '' }}>Relatóriu</option>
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

                    <div class="col-12 col-md-2">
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

                <!-- Section 2: Destinatáriu (Destino / Ba Sé) -->
                <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                    <i class="bi bi-geo-alt-fill me-2"></i>2. Destinatáriu (Ba Sé)
                </h6>

                <!-- 2A. Recipient External: Ministries -->
                <div id="box_recipient_ministry" class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Ministériu Governu Constitucional</label>
                        <select name="recipient_institution_id" id="sel_recipient_ministry" class="form-select" onchange="syncRecipientName(this)">
                            <option value="">-- Hili Ministériu Destinu --</option>
                            @foreach($externalMinistries as $m)
                                <option value="{{ $m->id }}" data-name="{{ $m->name }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Naran Instituisaun Destinatáriu</label>
                        <input type="text" name="recipient_institution_name" id="recipient_institution_name" class="form-control" placeholder="Ezemplu: Gabinete Primeiro-Ministro" value="{{ old('recipient_institution_name') }}">
                    </div>
                </div>

                <!-- 2B. Recipient External: Embassies -->
                <div id="box_recipient_embassy" class="row g-3 mb-4 d-none">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Embaixada iha Timor-Leste</label>
                        <select name="recipient_embassy_id" id="sel_recipient_embassy" class="form-select" onchange="syncRecipientName(this)">
                            <option value="">-- Hili Embaixada Destinu --</option>
                            @foreach($externalEmbassies as $emb)
                                <option value="{{ $emb->id }}" data-name="{{ $emb->name }}">{{ $emb->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Naran Destinatáriu (Opcional)</label>
                        <input type="text" name="recipient_name" class="form-control" placeholder="Ezemplu: S.E. Ministru Finansas" value="{{ old('recipient_name') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold">Kargu / Pozisaun Destinatáriu</label>
                        <input type="text" name="recipient_position" class="form-control" placeholder="Ezemplu: Ministru / Embaixadór / Diretór" value="{{ old('recipient_position') }}">
                    </div>
                </div>

                <!-- Section 3: Remetente Unidade MI -->
                <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                    <i class="bi bi-building me-2"></i>3. Unidade Orgánika Remetente (Ministério do Interior)
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Diresaun Jerál / Gabinete</label>
                        <select name="sender_dg_id" class="form-select">
                            <option value="">-- Hili Diresaun Jerál --</option>
                            @foreach($diresoensGerais as $dg)
                                <option value="{{ $dg->id }}">{{ $dg->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Diresaun Nasionál</label>
                        <select name="sender_dn_id" class="form-select">
                            <option value="">-- Hili Diresaun Nasionál --</option>
                            @foreach($diresoensNacionais as $dn)
                                <option value="{{ $dn->id }}">{{ $dn->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold">Departamentu</label>
                        <select name="sender_dep_id" class="form-select">
                            <option value="">-- Hili Departamentu --</option>
                            @foreach($departamentos as $dep)
                                <option value="{{ $dep->id }}">{{ $dep->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Section 4: Asuntu, Konteúdu & Anexu -->
                <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                    <i class="bi bi-file-text-fill me-2"></i>4. Asuntu, Konteúdu & Failu Anexu
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label small fw-bold">Asuntu Karta (Subject) <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="Hakerek asuntu prinsipál karta sai nian..." value="{{ old('subject') }}" required>
                        @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Konteúdu / Minuta Karta Sai</label>
                        <textarea name="description" rows="5" class="form-control" placeholder="Hakerek testu ka nota relasiona ho karta sai...">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Failu Anexu (Minuta Karta, PDF, DOCX, XLSX)</label>
                        <input type="file" name="attachments[]" class="form-control" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                        <small class="text-muted" style="font-size: 0.73rem;">Bele tau failu liu ida. Dokumentu sira sei disponível ba aprovasaun.</small>
                    </div>
                </div>

                <!-- Action Buttons: Draft vs Submit Approval -->
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('karta_digital.karta_sai.index') }}" class="btn btn-secondary px-3">Kansela</a>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action_type" value="draft" class="btn btn-outline-primary px-3 fw-semibold">
                            <i class="bi bi-file-earmark me-1"></i>Rai hanesan Draft
                        </button>
                        <button type="submit" name="action_type" value="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                            <i class="bi bi-send-check-fill me-1"></i>Submete ba Workflow Aprovasaun
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
function toggleRecipientType() {
    const type = document.getElementById('outgoing_type').value;
    const boxMin = document.getElementById('box_recipient_ministry');
    const boxEmb = document.getElementById('box_recipient_embassy');

    if (type === 'externa_embaixada') {
        boxMin.classList.add('d-none');
        boxEmb.classList.remove('d-none');
    } else {
        boxMin.classList.remove('d-none');
        boxEmb.classList.add('d-none');
    }
}

function syncRecipientName(select) {
    const opt = select.options[select.selectedIndex];
    const name = opt.getAttribute('data-name');
    if (name) {
        document.getElementById('recipient_institution_name').value = name;
    }
}
</script>
@endsection
