<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$user = App\Models\User::first();
\Illuminate\Support\Facades\Auth::login($user);
\Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\ViewErrorBag());
$f = App\Models\Funcionario::first();
$controller = $app->make(App\Http\Controllers\FuncionarioController::class);
$html = $controller->edit($f->id)->render();

echo "=== MATCHING OPTIONS FOR DIRETOR MUNICIPAL ===\n";
if (preg_match_all('/<option[^>]*>DIRETOR MUNICIPAL.*?<\/option>/is', $html, $matches)) {
    foreach ($matches[0] as $m) echo $m . "\n";
}

echo "=== MATCHING OPTIONS FOR DIRETOR GERAL IN TRANSPORTE ===\n";
if (preg_match_all('/<option[^>]*>Diretor Geral.*?<\/option>/is', $html, $matches2)) {
    foreach ($matches2[0] as $m) echo $m . "\n";
}
