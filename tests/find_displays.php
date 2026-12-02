<?php
$blade = file_get_contents(__DIR__ . '/../resources/views/funcionarios/edit.blade.php');
$lines = explode("\n", $blade);
echo "=== OCCURRENCES OF vencimento_cargo_display ===\n";
foreach ($lines as $i => $l) {
    if (strpos($l, 'vencimento_cargo_display') !== false) {
        echo ($i + 1) . ": " . trim($l) . "\n";
    }
}
echo "=== OCCURRENCES OF subsidio_transporte_display ===\n";
foreach ($lines as $i => $l) {
    if (strpos($l, 'subsidio_transporte_display') !== false) {
        echo ($i + 1) . ": " . trim($l) . "\n";
    }
}
