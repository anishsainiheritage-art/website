<?php
$file = __DIR__ . '/resources/views/blog-details.blade.php';
$content = file_get_contents($file);

// Replace hero section
$heroStatic = <<<EOT
    <section class="blog-hero">
        <div class="blog-hero-bg" style="background-image: url('assets/images/living_collection_1780638659085.png');"></div>
        <div class="blog-hero-overlay"></div>
        <div class="container blog-hero-content text-center gs-reveal">
            
            <nav class="blog-breadcrumb" aria-label="breadcrumb">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="index.html#journal">Blog</a></li>
                    <li aria-current="page">Blog Details</li>
                </ol>
            </nav>
            
            <span class="blog-hero-badge">Design Trends</span>
            <h1 class="blog-hero-title">Defining Modern Luxury in 2026</h1>
            
            <div class="blog-hero-meta">
                <div class="meta-item">
                    <img src="https://i.pravatar.cc/100?img=5" alt="Alessia Romano" class="author-avatar-small">
                    <span>Alessia Romano</span>
                </div>
                <div class="meta-divider">•</div>
                <div class="meta-item"><i class="ph ph-calendar-blank"></i> October 12, 2026</div>
                <div class="meta-divider">•</div>
                <div class="meta-item"><i class="ph ph-clock"></i> 6 min read</div>
            </div>
        </div>
    </section>
EOT;

$heroDynamic = <<<EOT
    <section class="blog-hero">
        <div class="blog-hero-bg" style="background-image: url('{{ \$post->featured_image ? Storage::url(\$post->featured_image) : asset('assets/images/living_collection_1780638659085.png') }}');"></div>
        <div class="blog-hero-overlay"></div>
        <div class="container blog-hero-content text-center gs-reveal">
            
            <nav class="blog-breadcrumb" aria-label="breadcrumb">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/') }}#journal">Blog</a></li>
                    <li aria-current="page">Blog Details</li>
                </ol>
            </nav>
            
            <span class="blog-hero-badge">Heritage Journal</span>
            <h1 class="blog-hero-title">{{ \$post->title }}</h1>
            
            <div class="blog-hero-meta">
                <div class="meta-item">
                    <img src="https://i.pravatar.cc/100?img=5" alt="Admin" class="author-avatar-small">
                    <span>Admin</span>
                </div>
                <div class="meta-divider">•</div>
                <div class="meta-item"><i class="ph ph-calendar-blank"></i> {{ \$post->published_at ? \$post->published_at->format('F d, Y') : \$post->created_at->format('F d, Y') }}</div>
            </div>
        </div>
    </section>
EOT;

$content = str_replace($heroStatic, $heroDynamic, $content);

// Replace body section (Lines 200-249 etc.)
// We will just replace the article-body div content

$bodyStart = '<div class="article-body">';
$bodyEnd = '</div> <!-- End Article Body -->'; // We have to be careful not to match the wrong div
// Actually, it's safer to just str_replace the whole main tag

$mainStart = '<main class="blog-main-content gs-reveal">';
$mainEnd = '</main>';

$posStart = strpos($content, $mainStart);
$posEnd = strpos($content, $mainEnd, $posStart) + strlen($mainEnd);

if($posStart !== false && $posEnd !== false) {
    $mainDynamic = <<<EOT
            <main class="blog-main-content gs-reveal">
                <div class="article-body">
                    {!! \$post->content !!}
                </div>
            </main>
EOT;
    $content = substr_replace($content, $mainDynamic, $posStart, $posEnd - $posStart);
}

file_put_contents($file, $content);
echo "Body Fixed!";
