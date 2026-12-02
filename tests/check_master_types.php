<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$types = App\Models\MasterReferencia::select('tipo', Illuminate\Support\Facades\DB::raw('count(*) as total'))
    ->groupBy('tipo')
    ->get();

foreach ($types as $t) {
    echo "{$t->tipo}: {$t->total}\n";
}
