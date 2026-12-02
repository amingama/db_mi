<?php
$content = file_get_contents(__DIR__ . '/../resources/views/funcionarios/edit.blade.php');
preg_match_all('/id="idade"/i', $content, $m);
echo "Count of id=\"idade\": " . count($m[0]) . "\n";
preg_match_all('/id="[^"]*idade[^"]*"/i', $content, $m2);
foreach ($m2[0] as $match) {
    echo "  Found: $match\n";
}
