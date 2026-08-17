<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;

$timelineItems = [
    [
        'title' => 'Wood Selection',
        'description' => 'Hand-picking the finest timber.'
    ],
    [
        'title' => 'Hand Carving',
        'description' => 'Shaping with traditional tools.'
    ],
    [
        'title' => 'Finishing',
        'description' => 'Multi-layered protective coating.'
    ],
    [
        'title' => 'Quality Inspection',
        'description' => 'Rigorous 50-point check.'
    ],
    [
        'title' => 'Delivery',
        'description' => 'White-glove installation.'
    ]
];

Setting::updateOrCreate(['key' => 'timeline_title'], ['value' => 'The Art of Creation']);
Setting::updateOrCreate(['key' => 'timeline_subtitle'], ['value' => 'A meticulous journey from raw material to finished masterpiece.']);
Setting::updateOrCreate(['key' => 'home_timeline'], ['value' => json_encode($timelineItems)]);

echo "Timeline Seeded Successfully!";
