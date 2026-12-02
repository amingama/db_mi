<?php
$chromePaths = [
    'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Users\\DIRECTOR_GATD\\AppData\\Local\\Google\\Chrome\\Application\\chrome.exe',
];
foreach ($chromePaths as $cp) {
    if (file_exists($cp)) {
        echo "Found Chrome at: $cp\n";
        exit;
    }
}
echo "Chrome not found\n";
