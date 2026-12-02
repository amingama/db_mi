const fs = require('fs');

// Create mock DOM elements
const cargoSelect = {
    id: 'cargo_select',
    value: 'DIRETOR MUNICIPAL (Vensimentu Final)',
    selectedIndex: 1,
    options: [
        { value: '', text: '-- Hili Kargu --', getAttribute: (k) => k === 'data-valor' ? '0' : null },
        { value: 'DIRETOR MUNICIPAL (Vensimentu Final)', text: 'DIRETOR MUNICIPAL (Vensimentu Final) ($755.00)', getAttribute: (k) => k === 'data-valor' ? '755' : null }
    ]
};

const cargoDisplay = { id: 'vencimento_cargo_display', value: '$519.00' };
const cargoInput = { id: 'vencimento_cargo', value: '519.00' };

const catTransEl = {
    id: 'categoria_transporte',
    value: 'Diretor Geral',
    selectedIndex: 1,
    options: [
        { value: '', text: '-- Hili Kategoria Transporte --', getAttribute: (k) => k === 'data-valor' ? '0' : null },
        { value: 'Diretor Geral', text: 'Diretor Geral ($150.00)', getAttribute: (k) => k === 'data-valor' ? '150' : null }
    ]
};

const transDisplayEl = { id: 'subsidio_transporte_display', value: '$75.00' };
const transInputEl = { id: 'subsidio_transporte', value: '75.00' };

const elements = {
    'cargo_select': cargoSelect,
    'vencimento_cargo_display': cargoDisplay,
    'vencimento_cargo': cargoInput,
    'categoria_transporte': catTransEl,
    'subsidio_transporte_display': transDisplayEl,
    'subsidio_transporte': transInputEl,
    'vencimento_salario': { value: '0' },
    'subsidio_alimentacao': { value: '0' },
    'subsidio_fenlae': { value: '0' },
    'subsidio_oan': { value: '0' },
    'adicional': { value: '0' },
    'total_vencimento_display': { value: '0' },
    'total_vencimento': { value: '0' },
    'taca_display': { value: '0' },
    'taca': { value: '0' },
    'seguranca_display': { value: '0' },
    'seguranca_social': { value: '0' },
    'net_pay_display': { value: '0' },
    'net_pay': { value: '0' }
};

global.document = {
    getElementById: (id) => elements[id] || null,
    querySelector: () => null,
    querySelectorAll: () => []
};

global.window = global;

// Read script 2 (the inline script before Section 4)
const editBlade = fs.readFileSync('resources/views/funcionarios/edit.blade.php', 'utf8');
const script2Match = editBlade.match(/<script>\s*window\.updateCargoDirect = function\(selectEl\) \{([\s\S]*?)<\/script>/);

if (script2Match) {
    eval('window.updateCargoDirect = function(selectEl) {' + script2Match[1]);
    console.log("Script 2 loaded.");
    window.updateCargoDirect(cargoSelect);
    console.log("After updateCargoDirect: cargoDisplay =", cargoDisplay.value, "cargoInput =", cargoInput.value);
}
