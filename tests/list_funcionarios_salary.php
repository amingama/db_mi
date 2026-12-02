<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$funs = App\Models\Funcionario::all(['id', 'numero_id', 'naran_kompletu', 'cargo', 'vencimento_cargo', 'categoria_transporte', 'subsidio_transporte']);
foreach ($funs as $f) {
    echo "ID: {$f->id} | {$f->numero_id} | {$f->naran_kompletu} | Cargo: '{$f->cargo}' | VencCargo: {$f->vencimento_cargo} | Trans: '{$f->categoria_transporte}' | SubTrans: {$f->subsidio_transporte}\n";
}
