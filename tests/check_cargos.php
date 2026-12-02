<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cargos = App\Models\MasterReferencia::where('tipo', 'kargo_pozisaun')->get(['id', 'codigo', 'valor', 'valor_dolar', 'status']);
echo "--- KARGO POZISAUN ---\n";
foreach ($cargos as $c) {
    echo "ID: {$c->id} | Cod: {$c->codigo} | Valor: '{$c->valor}' | Dolar: {$c->valor_dolar} | Status: {$c->status}\n";
}

$trans = App\Models\MasterReferencia::where('tipo', 'tabela_transporte')->get(['id', 'codigo', 'valor', 'valor_dolar', 'status']);
echo "--- TABELA TRANSPORTE ---\n";
foreach ($trans as $t) {
    echo "ID: {$t->id} | Cod: {$t->codigo} | Valor: '{$t->valor}' | Dolar: {$t->valor_dolar} | Status: {$t->status}\n";
}
