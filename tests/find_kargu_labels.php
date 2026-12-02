<?php
$dir = new RecursiveDirectoryIterator(__DIR__ . '/../resources/views');
$ite = new RecursiveIteratorIterator($dir);
foreach ($ite as $f) {
    if ($f->isFile() && str_ends_with($f->getFilename(), '.blade.php')) {
        $content = file_get_contents($f->getPathname());
        if (stripos($content, 'Kargu / Pozisaun') !== false || stripos($content, 'Tabela ba Transporte') !== false) {
            echo "Found in: " . $f->getPathname() . "\n";
            // Print lines containing it
            $lines = explode("\n", $content);
            foreach ($lines as $num => $l) {
                if (stripos($l, 'Kargu / Pozisaun') !== false || stripos($l, 'Tabela ba Transporte') !== false) {
                    echo "  Line " . ($num + 1) . ": " . trim($l) . "\n";
                }
            }
        }
    }
}
