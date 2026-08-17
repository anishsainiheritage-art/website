<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

Storage::disk('public')->makeDirectory('journal');

$journalItems = [
    [
        'category' => 'Design Trends',
        'source' => 'assets/images/living_collection_1780638659085.png',
        'author' => 'By Heritage Editorial',
        'date' => 'October 12, 2026',
        'title' => 'Defining Modern Luxury in 2026',
        'excerpt' => 'Explore how contemporary spaces are embracing warm minimalism, organic textures, and timeless heirloom pieces to redefine what luxury truly means today.',
        'link' => 'blog-details'
    ],
    [
        'category' => 'Craftsmanship',
        'source' => 'assets/images/gallery_factory_artisan.png',
        'author' => 'By Master Artisan',
        'date' => 'September 28, 2026',
        'title' => 'The Lost Art of Traditional Joinery',
        'excerpt' => 'A deep dive into why we still utilize 18th-century woodworking techniques in our Florence atelier to ensure our furniture lasts for generations.',
        'link' => 'blog-details'
    ],
    [
        'category' => 'Sustainability',
        'source' => 'assets/images/materials_showcase_1780638772853.png',
        'author' => 'By Heritage Sustainability',
        'date' => 'September 15, 2026',
        'title' => 'Sourcing the World\'s Finest Teak',
        'excerpt' => 'Our commitment to sustainable forestry goes beyond compliance. Discover how we partner with local communities to source premium wood responsibly.',
        'link' => 'blog-details'
    ]
];

$journalData = [];

foreach ($journalItems as $item) {
    $sourcePath = public_path($item['source']);
    $basename = basename($item['source']);
    $destFile = 'journal/' . $basename;
    $destPath = Storage::disk('public')->path($destFile);
    
    if (file_exists($sourcePath)) {
        if (!file_exists($destPath)) {
            copy($sourcePath, $destPath);
        }
        $journalData[] = [
            'category' => $item['category'],
            'image' => $destFile,
            'author' => $item['author'],
            'date' => $item['date'],
            'title' => $item['title'],
            'excerpt' => $item['excerpt'],
            'link' => $item['link']
        ];
    }
}

Setting::updateOrCreate(['key' => 'journal_subtitle'], ['value' => 'Heritage Journal']);
Setting::updateOrCreate(['key' => 'journal_title'], ['value' => 'Insights & Inspiration']);
Setting::updateOrCreate(['key' => 'journal_text'], ['value' => 'Explore our latest thoughts on design trends, sustainable craftsmanship, and luxurious living.']);
Setting::updateOrCreate(['key' => 'journal_btn_text'], ['value' => 'View All Articles']);
Setting::updateOrCreate(['key' => 'journal_btn_link'], ['value' => '#']);
Setting::updateOrCreate(['key' => 'home_journal_posts'], ['value' => json_encode($journalData)]);

echo "Journal Seeded Successfully!";
