<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

Storage::disk('public')->makeDirectory('materials');

$materialsItems = [
    [
        'title' => 'Solid Teak',
        'description' => 'Responsibly sourced, naturally weather-resistant.',
        'image' => 'materials/materials_showcase_1780638772853.png'
    ],
    [
        'title' => 'Sheesham Wood',
        'description' => 'Rich, dark grains for intricate carving.',
        'image' => null
    ],
    [
        'title' => 'Italian Marble',
        'description' => 'Cool, elegant surfaces with unique veining.',
        'image' => null
    ],
    [
        'title' => 'Polished Brass',
        'description' => 'Warm metallic accents that age gracefully.',
        'image' => null
    ]
];

// Copy image
$sourceRelative = 'assets/images/materials_showcase_1780638772853.png';
$sourcePath = public_path($sourceRelative);
$destFile = 'materials/materials_showcase_1780638772853.png';
$destPath = Storage::disk('public')->path($destFile);

if (file_exists($sourcePath)) {
    if (!file_exists($destPath)) {
        copy($sourcePath, $destPath);
    }
}

Setting::updateOrCreate(['key' => 'materials_title'], ['value' => 'Noble Materials']);
Setting::updateOrCreate(['key' => 'materials_subtitle'], ['value' => 'We source only the most exceptional materials globally, ensuring durability and breathtaking aesthetics.']);
Setting::updateOrCreate(['key' => 'home_materials'], ['value' => json_encode($materialsItems)]);

echo "Materials Seeded Successfully!";
