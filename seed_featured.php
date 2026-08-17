<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

Storage::disk('public')->makeDirectory('featured');

$featuredItems = [
    [
        'source' => 'assets/images/living_collection_1780638659085.png',
        'subtitle' => 'Signature',
        'title' => 'Heritage Living',
        'description' => 'Where comfort meets supreme elegance. The Heritage Living collection blends sweeping curves with structured silhouettes, upholstered in premium organic fabrics.',
        'btn_text' => 'View Collection',
        'btn_link' => '#'
    ],
    [
        'source' => 'assets/images/dining_collection_1780638674574.png',
        'subtitle' => 'Exquisite',
        'title' => 'Royal Dining',
        'description' => 'Host in unparalleled style. Our Royal Dining tables feature solid walnut tops with striking brass inlays, paired with ergonomically sculpted chairs for long evenings of conversation.',
        'btn_text' => 'View Collection',
        'btn_link' => '#'
    ]
];

$featuredData = [];

foreach ($featuredItems as $item) {
    $sourcePath = public_path($item['source']);
    $basename = basename($item['source']);
    $destFile = 'featured/' . $basename;
    $destPath = Storage::disk('public')->path($destFile);
    
    if (file_exists($sourcePath)) {
        if (!file_exists($destPath)) {
            copy($sourcePath, $destPath);
        }
        $featuredData[] = [
            'subtitle' => $item['subtitle'],
            'title' => $item['title'],
            'description' => $item['description'],
            'btn_text' => $item['btn_text'],
            'btn_link' => $item['btn_link'],
            'image' => $destFile,
        ];
    }
}

Setting::updateOrCreate(['key' => 'featured_collections'], ['value' => json_encode($featuredData)]);
echo "Featured Collections Seeded Successfully!";
