@php
    $isAdminRole = ($selectedRole ?? '') === 'admin';
    $curDg = $selectedDg ?? '';
    $curDn = $selectedDn ?? '';
    $allDgVal = 'Todas Diresaun Jerál';
    $knownDgNames = $diresoensGerais->pluck('naran')->all();
@endphp
<div class="col-12 {{ $isAdminRole ? '' : 'd-none' }}" data-admin-diresaun-group>
    <div class="admin-diresaun-fields border rounded-3 p-2 p-md-3 bg-light">
        <div class="mb-2">
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle">
                <i class="bi bi-building me-1"></i>Kobertura Diresaun (Admin DNRH)
            </span>
        </div>
        <div class="row g-2">
            <div class="col-12 col-md-6">
                <label class="form-label small fw-bold mb-1">Diresaun Jerál</label>
                <select name="diresaun_geral" class="form-select form-select-sm" data-dg-select data-initial-dg="{{ $curDg }}" {{ $isAdminRole ? '' : 'disabled' }}>
                    <option value="{{ $allDgVal }}" {{ ($curDg === '' || $curDg === $allDgVal) ? 'selected' : '' }}>
                        -- Hotu-hotu (Todas Diresaun Jerál) --
                    </option>
                    @foreach($diresoensGerais as $dg)
                        <option value="{{ $dg->naran }}" {{ $curDg === $dg->naran ? 'selected' : '' }}>
                            {{ $dg->naran }}
                        </option>
                    @endforeach
                    @if($curDg !== '' && $curDg !== $allDgVal && !in_array($curDg, $knownDgNames, true))
                        <option value="{{ $curDg }}" selected>{{ $curDg }}</option>
                    @endif
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small fw-bold mb-1">Diresaun Nasionál</label>
                <select name="diresaun_nacional" class="form-select form-select-sm" data-dn-select data-initial-dn="{{ $curDn }}" {{ $isAdminRole ? '' : 'disabled' }}>
                    <option value="Todas Diresaun Nasionál">-- Hotu-hotu (Todas Diresaun Nasionál) --</option>
                </select>
            </div>
        </div>
    </div>
</div>
