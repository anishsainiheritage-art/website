<?php
$lines = file('compiled_view.php');
foreach ($lines as $i => $line) {
    if (strpos($line, 'if') !== false || strpos($line, 'endif') !== false) {
        echo "Line " . ($i + 1) . ": " . trim($line) . "\n";
    }
}
