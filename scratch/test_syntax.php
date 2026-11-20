<?php
$dirs = ['Core', 'Model', 'Controllers'];
$errors = 0;
$checked = 0;

foreach ($dirs as $dir) {
    $files = glob(__DIR__ . '/../' . $dir . '/*.php');
    foreach ($files as $file) {
        $checked++;
        $output = [];
        $returnVar = 0;
        exec('php -l "' . $file . '"', $output, $returnVar);
        if ($returnVar !== 0) {
            echo "ERROR in " . basename($file) . ": " . implode(PHP_EOL, $output) . PHP_EOL;
            $errors++;
        }
    }
}

echo "Checked {$checked} files. Total syntax errors: {$errors}" . PHP_EOL;
