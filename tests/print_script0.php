<?php
$blade = file_get_contents(__DIR__ . '/../resources/views/funcionarios/edit.blade.php');
preg_match_all('/<script\b[^>]*>(.*?)<\/script>/is', $blade, $m);
echo $m[1][0];
