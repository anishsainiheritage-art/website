<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Post;
use Illuminate\Support\Str;

$posts = [
    [
        'title' => 'Defining Modern Luxury in 2026',
        'slug' => Str::slug('Defining Modern Luxury in 2026'),
        'excerpt' => 'Explore how contemporary spaces are embracing warm minimalism, organic textures, and timeless heirloom pieces to redefine what luxury truly means today.',
        'content' => '<p>Luxury is no longer defined merely by opulence or excess. In 2026, the paradigm has shifted towards intentionality, craftsmanship, and spaces that foster tranquility. Welcome to the era of warm minimalism.</p>',
        'featured_image' => null, // Let the fallback handle it for now or upload later
        'is_published' => true,
        'published_at' => '2026-10-12 00:00:00',
    ],
    [
        'title' => 'The Lost Art of Traditional Joinery',
        'slug' => Str::slug('The Lost Art of Traditional Joinery'),
        'excerpt' => 'A deep dive into why we still utilize 18th-century woodworking techniques in our Florence atelier to ensure our furniture lasts for generations.',
        'content' => '<p>Traditional joinery is a lost art that we are reviving.</p>',
        'featured_image' => null,
        'is_published' => true,
        'published_at' => '2026-09-28 00:00:00',
    ],
    [
        'title' => 'Sourcing the World\'s Finest Teak',
        'slug' => Str::slug('Sourcing the World\'s Finest Teak'),
        'excerpt' => 'Our commitment to sustainable forestry goes beyond compliance. Discover how we partner with local communities to source premium wood responsibly.',
        'content' => '<p>Sustainability is at the core of everything we do.</p>',
        'featured_image' => null,
        'is_published' => true,
        'published_at' => '2026-09-15 00:00:00',
    ]
];

foreach ($posts as $postData) {
    Post::updateOrCreate(['slug' => $postData['slug']], $postData);
}

echo "Seeded!";
