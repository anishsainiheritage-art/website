<?php
$content = file_get_contents('compiled_view.php');
$ifCount = preg_match_all('/if\s*\(/', $content, $matches1);
$endifCount = preg_match_all('/endif;/', $content, $matches2);
echo "if counts: $ifCount, endif counts: $endifCount\n";
