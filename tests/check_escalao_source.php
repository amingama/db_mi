<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$salarios = App\Models\MasterReferencia::where('tipo', 'tabela_salario')->get(['grau', 'escalao', 'valor', 'codigo']);
$escaloes = [];
foreach ($salarios as $s) {
    if (!empty($s->escalao)) {
        $escaloes[$s->escalao] = true;
    }
}
echo "Escaloes from tabela_salario:\n";
print_r(array_keys($escaloes));

$otherEscalao = App\Models\MasterReferencia::where('tipo', 'like', '%escala%')->get();
echo "Other master references with escala:\n";
print_r($otherEscalao->toArray());

$allTables = Illuminate\Support\Facades\DB::select('SHOW TABLES');
foreach ($allTables as $t) {
    $tbl = array_values((array)$t)[0];
    if (stripos($tbl, 'escala') !== false || stripos($tbl, 'avalia') !== false) {
        echo "Table: $tbl\n";
    }
}
