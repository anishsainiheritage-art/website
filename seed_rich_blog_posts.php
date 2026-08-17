<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Post;

$postsData = [
    'defining-modern-luxury-in-2026' => [
        'title' => 'Defining Modern Luxury in 2026',
        'excerpt' => 'An in-depth exploration of how contemporary interior design is shifting toward organic minimalism, sustainable solid hardwoods, and bespoke artisanal furniture.',
        'content' => '
<p class="lead">As we step into 2026, the definition of modern luxury in interior design has undergone a profound evolution. Today’s discerning homeowners no longer seek ostentatious ornamentation; instead, they prioritize authentic craftsmanship, tactile natural materials, and timeless aesthetic harmony.</p>

<h2 id="section-1">1. The Evolution of Modern Architectural Furniture</h2>
<p>Modern luxury is anchored by architectural simplicity combined with rich, organic textures. From hand-planed solid teak dining tables to ergonomic lounge seating lined with full-grain leather, every element is designed to elevate the human experience of space.</p>

<div class="article-image-box" style="margin: 40px 0; text-align: center;">
    <img src="/assets/images/hero_luxury_furniture_1780638636973.png" alt="Modern Luxury Living Room" style="width: 100%; border-radius: 12px; box-shadow: 0 12px 35px rgba(0,0,0,0.1); display: block;">
    <span style="display: block; font-size: 14px; color: #777; margin-top: 12px; font-style: italic;">Figure 1: Minimalist living room featuring hand-carved solid teak accents and natural linen upholstery.</span>
</div>

<h2 id="section-2">2. Warm Minimalism & Natural Textures</h2>
<p>Warm minimalism bridges the gap between clean contemporary lines and cozy, inviting spaces. Instead of stark cold surfaces, designers are opting for brushed brass hardware, warm walnut grains, and matte oil finishes that showcase the natural beauty of wood.</p>

<blockquote class="pull-quote">
    "True luxury is not about excess, but about harmony between form, function, and natural materials."
</blockquote>

<div class="highlight-box">
    <i class="ph ph-sparkle"></i>
    <p><strong>Design Insight:</strong> Integrating natural daylight with warm timber grain creates an atmosphere of serene sophistication, making spaces feel both grounded and expansive.</p>
</div>

<h2 id="section-3">3. Sustainable Statement Pieces & Sourcing</h2>
<p>Sustainability is no longer optional—it is the cornerstone of 2026 luxury living. Our artisans harvest timber from responsibly managed FSC-certified plantations, ensuring every piece reflects respect for nature.</p>

<div class="article-image-box" style="margin: 40px 0; text-align: center;">
    <img src="/assets/images/materials_showcase_1780638772853.png" alt="Materials & Wood Sourcing" style="width: 100%; border-radius: 12px; box-shadow: 0 12px 35px rgba(0,0,0,0.1); display: block;">
    <span style="display: block; font-size: 14px; color: #777; margin-top: 12px; font-style: italic;">Figure 2: Hand-selected timber veneers and natural marble samples used in custom Heritage creations.</span>
</div>

<h2 id="section-4">4. The Return of Rich Woods in Dining & Living</h2>
<p>Rich woods like seasoned teak and black walnut are making a triumphant return. With multi-pass sanding and non-toxic protective sealants, these pieces age gracefully over decades, developing a rich patina over time.</p>
',
    ],
    'the-lost-art-of-traditional-joinery' => [
        'title' => 'The Lost Art of Traditional Joinery',
        'excerpt' => 'Discover how master craftsmen combine age-old mortise-and-tenon techniques with modern CNC precision to create heirloom-quality furniture.',
        'content' => '
<p class="lead">In an era dominated by fast furniture and mass production, traditional wood joinery remains the gold standard of longevity, structural integrity, and master woodworking.</p>

<h2 id="section-1">1. Mortise and Tenon Excellence</h2>
<p>For centuries, master carpenters relied on interlocking mortise-and-tenon joints to assemble structures built to endure for generations. Without relying solely on metal fasteners, wood pieces lock together seamlessly under natural wood movement.</p>

<div class="article-image-box" style="margin: 40px 0; text-align: center;">
    <img src="/assets/images/story_craftsmanship_1780638759081.png" alt="Traditional Joinery Craftsmanship" style="width: 100%; border-radius: 12px; box-shadow: 0 12px 35px rgba(0,0,0,0.1); display: block;">
    <span style="display: block; font-size: 14px; color: #777; margin-top: 12px; font-style: italic;">Figure 1: Master artisan shaping precision interlocking joinery in the Heritage workshop.</span>
</div>

<h2 id="section-2">2. Blending Heritage with Modern CNC Milling</h2>
<p>While traditional hand chisels shape the final touches, modern multi-axis CNC machines provide computer-calibrated precision tolerances down to fractions of a millimeter, guaranteeing a seamless fit every time.</p>

<blockquote class="pull-quote">
    "Precision engineering enhances heritage craftsmanship; it does not replace it."
</blockquote>

<div class="article-image-box" style="margin: 40px 0; text-align: center;">
    <img src="/assets/images/gallery_factory_artisan.png" alt="Factory Artisans at Work" style="width: 100%; border-radius: 12px; box-shadow: 0 12px 35px rgba(0,0,0,0.1); display: block;">
    <span style="display: block; font-size: 14px; color: #777; margin-top: 12px; font-style: italic;">Figure 2: Hand-finishing and inspection of joinery points before final oil treatment.</span>
</div>

<h2 id="section-3">3. Built to Last Generations</h2>
<p>Every piece crafted with traditional joinery is resistant to stress, temperature shifts, and humidity changes. It represents a commitment to heirloom furniture that can be passed down from generation to generation.</p>
',
    ],
    'sourcing-the-worlds-finest-teak' => [
        'title' => "Sourcing the World's Finest Teak",
        'excerpt' => 'From sustainable plantation forestry to kiln-seasoning processes, learn how raw teak log timber transforms into exquisite indoor and outdoor furniture.',
        'content' => '
<p class="lead">Teak (Tectona grandis) has long been prized as the premier timber for luxury furniture making, thanks to its high natural oil content, exceptional density, and weather resistance.</p>

<h2 id="section-1">1. Sustainable Plantation Forestry</h2>
<p>Our raw timber is exclusively sourced from certified sustainable plantations. Selective harvesting ensures natural forest regeneration and supports local forestry communities across India and Southeast Asia.</p>

<div class="article-image-box" style="margin: 40px 0; text-align: center;">
    <img src="/assets/images/thickness_planer.png" alt="Processing Raw Teak Timber" style="width: 100%; border-radius: 12px; box-shadow: 0 12px 35px rgba(0,0,0,0.1); display: block;">
    <span style="display: block; font-size: 14px; color: #777; margin-top: 12px; font-style: italic;">Figure 1: Freshly sawn teak planks undergoing thickness planing and defect inspection.</span>
</div>

<h2 id="section-2">2. Kiln Seasoning & Moisture Balance</h2>
<p>Raw timber contains up to 60% moisture when harvested. Before crafting, planks are vacuum pressure impregnated and kiln-seasoned down to an optimal 8–10% moisture content to prevent warping or cracking.</p>

<div class="article-image-box" style="margin: 40px 0; text-align: center;">
    <img src="/assets/images/outdoor_collection_1780638741265.png" alt="Finished Teak Furniture Collection" style="width: 100%; border-radius: 12px; box-shadow: 0 12px 35px rgba(0,0,0,0.1); display: block;">
    <span style="display: block; font-size: 14px; color: #777; margin-top: 12px; font-style: italic;">Figure 2: Premium outdoor teak dining collection with weatherproof finish.</span>
</div>

<h2 id="section-3">3. Lifetime Elegance and Care</h2>
<p>With minimal maintenance, genuine teak furniture retains its rich warm golden hue or develops a distinguished silvery patina over decades of outdoor exposure.</p>
',
    ]
];

foreach ($postsData as $slug => $data) {
    $post = Post::where('slug', $slug)->first();
    if ($post) {
        $post->update([
            'title' => $data['title'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'is_published' => true,
        ]);
        echo "Updated post: {$slug}\n";
    } else {
        Post::create([
            'slug' => $slug,
            'title' => $data['title'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'is_published' => true,
            'published_at' => now(),
        ]);
        echo "Created post: {$slug}\n";
    }
}

echo "All blog posts updated with rich dummy content & images successfully!\n";
