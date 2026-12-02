<?php
$gitPaths = [
    'C:\\Program Files\\Git\\bin\\git.exe',
    'C:\\Program Files\\Git\\cmd\\git.exe',
    'C:\\Users\\DIRECTOR_GATD\\AppData\\Local\\Programs\\Git\\bin\\git.exe',
];
$git = null;
foreach ($gitPaths as $gp) {
    if (file_exists($gp)) { $git = $gp; break; }
}
if (!$git) { echo "Git not found\n"; exit; }
echo "Found git at: $git\n";
exec("\"$git\" diff HEAD~3 resources/views/funcionarios/edit.blade.php", $out);
echo implode("\n", array_slice($out, 0, 80));
