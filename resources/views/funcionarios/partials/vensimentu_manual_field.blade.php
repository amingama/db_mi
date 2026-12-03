<!-- Vensimentu ($) Manual ba Apontamento Polítiku / Termu Sértu / Assesor Internasional / Assesor Nasional -->
<div class="col-12 col-md-3 {{ !empty($isSpecialKs) ? '' : 'd-none' }}" id="vensimentu_manual_wrapper">
    <label class="form-label small fw-bold">
        <i class="bi bi-cash-coin text-success me-1"></i>Vensimentu ($)
        <span class="badge bg-success font-monospace">Manual</span>
    </label>
    <div class="input-group">
        <span class="input-group-text bg-success text-white fw-bold">$</span>
        <input type="number"
               step="0.01"
               min="0"
               name="vencimento_manual"
               id="vencimento_manual"
               class="form-control fw-bold text-success subsidio-manual @error('vencimento_manual') is-invalid @enderror"
               value="{{ old('vencimento_manual', $initVensimentuManual ?? 0) }}"
               placeholder="0.00"
               {{ !empty($isSpecialKs) ? '' : 'disabled' }}>
    </div>
    @error('vencimento_manual')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
    <small class="text-muted" style="font-size: 0.73rem;">Prenxé manuál ($) — aumenta automatikamente ba Total Vencimentu ($).</small>
</div>
