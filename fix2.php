<?php
$lines = file('resources/views/infrastructure/index.blade.php');

$factoryGridStart = 0;
// We want the LAST occurrence of '.factory-grid {' since it was duplicated
for ($i = count($lines) - 1; $i >= 0; $i--) {
    if (strpos($lines[$i], '.factory-grid {') !== false) {
        $factoryGridStart = $i;
        break;
    }
}

// Find where the style ends
$styleEnd = 0;
for ($i = $factoryGridStart; $i < count($lines); $i++) {
    if (strpos($lines[$i], '</style>') !== false) {
        $styleEnd = $i;
        break;
    }
}

$cssLines = array_slice($lines, $factoryGridStart, $styleEnd - $factoryGridStart);

$head = <<<EOT
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infrastructure | Heritage Furniture</title>
    <meta name="description" content="Explore Heritage Furniture's state-of-the-art factories and seamless ERP digital operations.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/infrastructure.css') }}">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        /* Responsive Hero Section */
        @media (max-width: 768px) {
            .hero {
                height: 50vh !important;
                min-height: 50vh !important;
                padding-top: 60px !important;
                padding-bottom: 20px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            .hero-content {
                padding-top: 0 !important;
            }
            .hero-title {
                font-size: 2.2rem !important;
                line-height: 1.2;
                margin-bottom: 10px;
            }
            .hero-subtitle {
                font-size: 1rem !important;
                padding: 0 15px;
            }
            .hero-bg {
                height: 100% !important;
                background-size: cover !important;
                background-position: center bottom !important;
            }
        }

EOT;

$bodyLines = array_slice($lines, $styleEnd);

file_put_contents('resources/views/infrastructure/index.blade.php', $head . implode('', $cssLines) . implode('', $bodyLines));
echo "Fixed!";
