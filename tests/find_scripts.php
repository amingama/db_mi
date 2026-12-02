<?php
$blade = file_get_contents(__DIR__ . '/../resources/views/funcionarios/edit.blade.php');
preg_match_all('/<script\b[^>]*>(.*?)<\/script>/is', $blade, $m, PREG_OFFSET_CAPTURE);
echo "Total script tags in edit.blade.php: " . count($m[0]) . "\n";
foreach ($m[0] as $i => $item) {
    $line = substr_count(substr($blade, 0, $item[1]), "\n") + 1;
    $snippet = trim($m[1][$i][0]);
    echo "Script #$i at line $line (length " . strlen($snippet) . "): " . substr($snippet, 0, 100) . "...\n";
}
