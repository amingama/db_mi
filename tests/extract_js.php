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
$response = $controller->edit($f->id);
$content = $response->render();

preg_match_all('/<script\b[^>]*>(.*?)<\/script>/is', $content, $scripts);
file_put_contents(__DIR__ . '/extracted_script5.js', $scripts[1][5]);
echo "Wrote extracted_script5.js (" . strlen($scripts[1][5]) . " bytes)\n";
