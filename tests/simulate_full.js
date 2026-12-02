import fs from 'fs';

const cargoSelect = {
    id: 'cargo_select',
    value: 'DIRETOR MUNICIPAL (Vensimentu Final)',
    selectedIndex: 1,
    options: [
        { value: '', text: '-- Hili Kargu --', getAttribute: (k) => k === 'data-valor' ? '0' : null },
        { value: 'DIRETOR MUNICIPAL (Vensimentu Final)', text: 'DIRETOR MUNICIPAL (Vensimentu Final) ($755.00)', getAttribute: (k) => k === 'data-valor' ? '755' : null }
    ],
    addEventListener: (ev, fn) => { cargoSelect['on_' + ev] = fn; }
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
    ],
    addEventListener: (ev, fn) => { catTransEl['on_' + ev] = fn; }
};

const transDisplayEl = { id: 'subsidio_transporte_display', value: '$75.00' };
const transInputEl = { id: 'subsidio_transporte', value: '75.00' };

function makeEl(id, extra = {}) {
    return {
        id,
        value: '',
        options: [],
        style: {},
        classList: { add: () => {}, remove: () => {}, contains: () => false },
        setAttribute: () => {},
        getAttribute: () => null,
        appendChild: () => {},
        addEventListener: () => {},
        ...extra
    };
}

const elements = {
    'cargo_select': cargoSelect,
    'vencimento_cargo_display': cargoDisplay,
    'vencimento_cargo': cargoInput,
    'categoria_transporte': catTransEl,
    'subsidio_transporte_display': transDisplayEl,
    'subsidio_transporte': transInputEl,
    'vencimento_salario': makeEl('vencimento_salario', { value: '0' }),
    'vencimento_salario_display': makeEl('vencimento_salario_display', { value: '0' }),
    'subsidio_alimentacao': makeEl('subsidio_alimentacao', { value: '0' }),
    'subsidio_fenlae': makeEl('subsidio_fenlae', { value: '0' }),
    'subsidio_oan': makeEl('subsidio_oan', { value: '0' }),
    'adicional': makeEl('adicional', { value: '0' }),
    'total_vencimento_display': makeEl('total_vencimento_display', { value: '0' }),
    'total_vencimento': makeEl('total_vencimento', { value: '0' }),
    'taca_display': makeEl('taca_display', { value: '0' }),
    'taca': makeEl('taca', { value: '0' }),
    'seguranca_display': makeEl('seguranca_display', { value: '0' }),
    'seguranca_social': makeEl('seguranca_social', { value: '0' }),
    'net_pay_display': makeEl('net_pay_display', { value: '0' }),
    'net_pay': makeEl('net_pay', { value: '0' }),
    'salario_grau': makeEl('salario_grau', { value: '' }),
    'salario_escalao': makeEl('salario_escalao', { value: '' }),
    'klasifikasaun_servisu': makeEl('klasifikasaun_servisu', { value: '' }),
    'diresaun_geral': makeEl('diresaun_geral', { value: '' }),
    'diresaun_nacional': makeEl('diresaun_nacional', { value: '' }),
    'departamento': makeEl('departamento', { value: '' }),
    'seccao': makeEl('seccao', { value: '' }),
    'status_servisu': makeEl('status_servisu', { value: 'Ativu' }),
    'data_moris': makeEl('data_moris', { value: '1985-05-15' }),
    'fatin_servisu_select': makeEl('fatin_servisu_select', { value: 'Nasionál' }),
    'distrito_servisu_select': makeEl('distrito_servisu_select', { value: 'Díli', options: [{ text: 'Díli' }] })
};

global.document = {
    readyState: 'complete',
    getElementById: (id) => elements[id] || makeEl(id),
    querySelector: () => makeEl('form'),
    querySelectorAll: () => [],
    createElement: (tag) => makeEl(tag),
    addEventListener: () => {}
};

global.window = global;

const scriptContent = fs.readFileSync('tests/extracted_script5.js', 'utf8');
try {
    eval(scriptContent);
    console.log("Script 5 executed without runtime errors.");
} catch(e) {
    console.error("Runtime error in Script 5:", e);
}

console.log("After script 5 init:");
console.log("  cargoDisplay:", cargoDisplay.value);
console.log("  transDisplayEl:", transDisplayEl.value);
