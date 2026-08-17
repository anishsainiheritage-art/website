<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->meta_title ?? $post->title }} | Heritage Furniture Journal</title>
    <meta name="description" content="{{ $post->meta_description ?? $post->excerpt }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $post->meta_title ?? $post->title }}">
    <meta property="og:description" content="{{ $post->meta_description ?? $post->excerpt }}">
    <meta property="og:image" content="{{ $post->featured_image ? Storage::url($post->featured_image) : asset('assets/images/living_collection_1780638659085.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="{{ $post->meta_title ?? $post->title }}">
    <meta property="twitter:description" content="{{ $post->meta_description ?? $post->excerpt }}">
    <meta property="twitter:image" content="{{ $post->featured_image ? Storage::url($post->featured_image) : asset('assets/images/living_collection_1780638659085.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <!-- Inline Styles for Blog Details Page -->
    <style>
        #reading-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-color, #c5a06e), #dfb885);
            width: 0%;
            z-index: 9999;
            transition: width 0.1s ease-out;
        }

        .blog-hero {
            position: relative;
            padding: 160px 0 90px;
            min-height: 460px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
            background-position: center;
            color: #ffffff;
            text-align: center;
            overflow: hidden;
        }

        .blog-hero-bg {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-size: cover;
            background-position: center;
            filter: brightness(0.7);
            transform: scale(1.05);
            transition: transform 0.8s ease;
        }

        .blog-hero-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(180deg, rgba(20, 16, 14, 0.75) 0%, rgba(20, 16, 14, 0.90) 100%);
        }

        .blog-hero-content {
            position: relative;
            z-index: 2;
            max-width: 850px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .blog-breadcrumb {
            margin-bottom: 20px;
        }

        .blog-breadcrumb ol {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 14px;
        }

        .blog-breadcrumb a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            transition: color 0.2s;
        }

        .blog-breadcrumb a:hover {
            color: var(--accent-color, #c5a06e);
        }

        .blog-breadcrumb li+li::before {
            content: "/";
            margin-right: 10px;
            color: rgba(255, 255, 255, 0.4);
        }

        .blog-hero-badge {
            display: inline-block;
            padding: 6px 18px;
            background: rgba(197, 160, 110, 0.2);
            border: 1px solid var(--accent-color, #c5a06e);
            color: var(--accent-color, #c5a06e);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .blog-hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.25;
            color: #ffffff;
            margin-bottom: 25px;
        }

        .blog-hero-meta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.85);
        }

        .blog-hero-meta .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .author-avatar-small {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent-color, #c5a06e);
        }

        .blog-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 50px;
            padding: 70px 0;
            align-items: start;
        }

        @media (max-width: 991px) {
            .blog-layout {
                grid-template-columns: 1fr;
            }
        }

        .blog-sidebar {
            position: relative;
        }

        .sidebar-sticky {
            position: sticky;
            top: 100px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .sidebar-widget {
            background: #ffffff;
            border: 1px solid #e9e4dc;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .sidebar-widget h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: var(--primary-color, #1a1615);
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f4efe8;
        }

        .meta-list {
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 14px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            color: #555555;
        }

        .meta-list li strong {
            color: var(--primary-color, #1a1615);
        }

        #toc-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        #toc-nav a {
            color: #555555;
            text-decoration: none;
            font-size: 14px;
            line-height: 1.4;
            display: block;
            padding-left: 12px;
            border-left: 2px solid transparent;
            transition: all 0.2s ease;
        }

        #toc-nav a:hover, #toc-nav a.active {
            color: var(--accent-color, #c5a06e);
            border-left-color: var(--accent-color, #c5a06e);
            font-weight: 500;
        }

        .share-icons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .share-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 18px;
            text-decoration: none;
            transition: transform 0.2s, opacity 0.2s;
            border: none;
            cursor: pointer;
        }

        .share-btn:hover {
            transform: translateY(-3px);
            opacity: 0.9;
        }

        .share-btn.facebook { background-color: #1877f2; }
        .share-btn.linkedin { background-color: #0a66c2; }
        .share-btn.twitter { background-color: #000000; }
        .share-btn.whatsapp { background-color: #25d366; }
        .share-btn.copy-link { background-color: var(--accent-color, #c5a06e); }

        /* Article Content Styling */
        .article-body {
            font-size: 1.1rem;
            line-height: 1.85;
            color: #333333;
        }

        .article-body p {
            margin-bottom: 1.8rem;
        }

        .article-body h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
            color: var(--primary-color, #1a1615);
            margin: 2.8rem 0 1.4rem;
            line-height: 1.25;
        }

        .article-body h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.0rem;
            color: var(--primary-color, #1a1615);
            margin: 2.5rem 0 1.2rem;
            line-height: 1.3;
        }

        .article-body h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--primary-color, #1a1615);
            margin: 2rem 0 1rem;
            line-height: 1.35;
        }

        .article-body h4 {
            font-family: 'Playfair Display', serif;
            font-size: 1.35rem;
            color: var(--primary-color, #1a1615);
            margin: 1.8rem 0 0.8rem;
            line-height: 1.4;
        }

        .article-body h5 {
            font-family: 'Inter', sans-serif;
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--primary-color, #1a1615);
            margin: 1.5rem 0 0.6rem;
            line-height: 1.4;
        }

        .article-body h6 {
            font-family: 'Inter', sans-serif;
            font-size: 1.0rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--accent-color, #c5a06e);
            margin: 1.3rem 0 0.5rem;
            line-height: 1.4;
        }

        .article-body blockquote {
            margin: 2rem 0;
            padding: 24px 30px;
            background: #faf7f2;
            border-left: 4px solid var(--accent-color, #c5a06e);
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 1.25rem;
            color: #2c2522;
            border-radius: 0 8px 8px 0;
        }

        .article-body img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            margin: 2rem 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }

        .article-body ul, .article-body ol {
            margin-bottom: 1.8rem;
            padding-left: 1.5rem;
        }

        .article-body li {
            margin-bottom: 0.6rem;
        }

        .back-to-blog-bar {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #e9e4dc;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        /* Related Articles Grid */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .blog-card {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            border: 1px solid #f0ebe1;
        }

        .blog-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .blog-img-wrapper {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
        }

        .blog-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .blog-card:hover .blog-img-wrapper img {
            transform: scale(1.06);
        }

        .blog-category {
            position: absolute;
            top: 16px;
            left: 16px;
            background: var(--primary-color, #1a1615);
            color: var(--accent-color, #c5a06e);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: 600;
            z-index: 2;
        }

        .blog-card-content {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .blog-card-meta {
            font-size: 13px;
            color: #888888;
            margin-bottom: 10px;
        }

        .blog-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--primary-color, #1a1615);
            margin-bottom: 12px;
            line-height: 1.35;
        }

        .blog-card-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.2s;
        }

        .blog-card-title a:hover {
            color: var(--accent-color, #c5a06e);
        }

        .blog-card-excerpt {
            font-size: 14px;
            color: #666666;
            line-height: 1.6;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .blog-card-link {
            font-size: 14px;
            font-weight: 600;
            color: var(--accent-color, #c5a06e);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--primary-color, #1a1615);
            color: var(--accent-color, #c5a06e);
            border: 1px solid var(--accent-color, #c5a06e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background: var(--accent-color, #c5a06e);
            color: #ffffff;
            transform: translateY(-3px);
        }
    </style>

    @php
        $plainText = strip_tags($post->content);
        $wordCount = str_word_count($plainText);
        $readTimeMinutes = max(1, (int) ceil($wordCount / 200));
        $publishDate = $post->published_at ? $post->published_at : $post->created_at;
    @endphp

    <!-- JSON-LD Breadcrumb Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "BreadcrumbList",
      "itemListElement": [{
        "@@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "{{ url('/') }}"
      },{
        "@@type": "ListItem",
        "position": 2,
        "name": "Blog",
        "item": "{{ route('blog.index') }}"
      },{
        "@@type": "ListItem",
        "position": 3,
        "name": "{{ $post->title }}"
      }]
    }
    </script>

    <!-- JSON-LD Article Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "BlogPosting",
      "mainEntityOfPage": {
        "@@type": "WebPage",
        "@@id": "{{ url()->current() }}"
      },
      "headline": "{{ $post->title }}",
      "description": "{{ $post->meta_description ?? $post->excerpt }}",
      "image": "{{ $post->featured_image ? Storage::url($post->featured_image) : asset('assets/images/living_collection_1780638659085.png') }}",  
      "author": {
        "@@type": "Organization",
        "name": "Heritage Editorial",
        "url": "{{ url('/') }}"
      },  
      "publisher": {
        "@@type": "Organization",
        "name": "Heritage Furniture",
        "logo": {
          "@@type": "ImageObject",
          "url": "{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}"
        }
      },
      "datePublished": "{{ $publishDate->toIso8601String() }}",
      "dateModified": "{{ $post->updated_at->toIso8601String() }}"
    }
    </script>
</head>
<body>
    <!-- Reading Progress Bar -->
    <div id="reading-progress"></div>

    <!-- Header -->
    <header class="header" id="header">
        <div class="container header-inner">
            <div class="logo">
                <a href="{{ url('/') }}"><img src="{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}" alt="Heritage Logo" style="height: 45px; width: auto; vertical-align: middle;"></a>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    @foreach(\App\Models\NavigationMenu::where('is_active', true)->orderBy('order')->get() as $menu)
                        <li><a href="{{ url($menu->url) }}" @if(request()->is(ltrim($menu->url, '/'))) style="color: var(--primary-color); border-bottom: 1px solid var(--accent-color);" @endif>{{ $menu->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="header-actions">
                <a href="{{ url('contact') }}" class="btn btn-outline">Enquiry</a>
                <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle Menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobile-menu">
        <ul class="mobile-nav-list">
            @foreach(\App\Models\NavigationMenu::where('is_active', true)->orderBy('order')->get() as $menu)
                <li><a href="{{ url($menu->url) }}">{{ $menu->name }}</a></li>
            @endforeach
        </ul>
    </div>

    <!-- HERO SECTION -->
    <section class="blog-hero">
        <div class="blog-hero-bg" style="background-image: url('{{ $post->featured_image ? Storage::url($post->featured_image) : asset('assets/images/living_collection_1780638659085.png') }}');"></div>
        <div class="blog-hero-overlay"></div>
        <div class="container blog-hero-content text-center gs-reveal">
            
            <nav class="blog-breadcrumb" aria-label="breadcrumb">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li aria-current="page">{{ Str::limit($post->title, 35) }}</li>
                </ol>
            </nav>
            
            <span class="blog-hero-badge">Heritage Journal</span>
            <h1 class="blog-hero-title">{{ $post->title }}</h1>
            
            <div class="blog-hero-meta">
                <div class="meta-item">
                    <img src="https://ui-avatars.com/api/?name=Heritage+Editorial&background=c5a06e&color=fff" alt="Heritage Editorial" class="author-avatar-small">
                    <span>Heritage Editorial</span>
                </div>
                <div class="meta-divider">•</div>
                <div class="meta-item"><i class="ph ph-calendar-blank"></i> {{ $publishDate->format('F d, Y') }}</div>
                <div class="meta-divider">•</div>
                <div class="meta-item"><i class="ph ph-clock"></i> {{ $readTimeMinutes }} min read</div>
            </div>
        </div>
    </section>

    <!-- MAIN BLOG CONTAINER -->
    <div class="container">
        <div class="blog-layout">
            
            <!-- Sticky Sidebar -->
            <aside class="blog-sidebar gs-reveal">
                <div class="sidebar-sticky">
                    
                    <!-- ARTICLE META WIDGET -->
                    <div class="sidebar-widget meta-widget">
                        <h3>Article Info</h3>
                        <ul class="meta-list">
                            <li><strong>Published:</strong> {{ $publishDate->format('M d, Y') }}</li>
                            <li><strong>Reading Time:</strong> {{ $readTimeMinutes }} min read</li>
                            <li><strong>Length:</strong> {{ number_format($wordCount) }} words</li>
                            <li><strong>Last Updated:</strong> {{ $post->updated_at->format('M d, Y') }}</li>
                        </ul>
                    </div>

                    <!-- DYNAMIC TABLE OF CONTENTS -->
                    <div class="sidebar-widget toc-widget" id="toc-widget-box">
                        <h3>Table of Contents</h3>
                        <nav id="toc-nav">
                            <ul id="toc-list">
                                <!-- Populated dynamically by JS -->
                            </ul>
                        </nav>
                    </div>
                    
                    <!-- SOCIAL SHARE WIDGET -->
                    <div class="sidebar-widget share-widget">
                        <h3>Share Article</h3>
                        <div class="share-icons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="share-btn facebook" aria-label="Share on Facebook"><i class="ph-fill ph-facebook-logo"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="share-btn linkedin" aria-label="Share on LinkedIn"><i class="ph-fill ph-linkedin-logo"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener noreferrer" class="share-btn twitter" aria-label="Share on X"><i class="ph-fill ph-x-logo"></i></a>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' ' . url()->current()) }}" target="_blank" rel="noopener noreferrer" class="share-btn whatsapp" aria-label="Share on WhatsApp"><i class="ph-fill ph-whatsapp-logo"></i></a>
                            <button class="share-btn copy-link" id="copy-link-btn" aria-label="Copy Link" title="Copy Link"><i class="ph ph-link"></i></button>
                        </div>
                    </div>

                </div>
            </aside>

            <!-- BLOG CONTENT SECTION -->
            <main class="blog-main-content gs-reveal">
                <article class="article-body" id="article-content">
                    {!! $post->content !!}
                </article>

                <div class="back-to-blog-bar">
                    <a href="{{ route('blog.index') }}" class="btn btn-outline" style="display: inline-flex; align-items: center; gap: 8px;">
                        <i class="ph ph-arrow-left"></i> Back to All Articles
                    </a>
                    
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="font-size: 14px; color: #777;">Share this article:</span>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" style="color: var(--primary-color); font-size: 20px;"><i class="ph-fill ph-x-logo"></i></a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" style="color: var(--primary-color); font-size: 20px;"><i class="ph-fill ph-linkedin-logo"></i></a>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- RELATED BLOGS SECTION -->
    @php
        $relatedPosts = \App\Models\Post::where('id', '!=', $post->id)
                            ->where('is_published', true)
                            ->orderBy('published_at', 'desc')
                            ->take(3)
                            ->get();
        if ($relatedPosts->count() < 3) {
            $morePosts = \App\Models\Post::where('id', '!=', $post->id)
                            ->whereNotIn('id', $relatedPosts->pluck('id'))
                            ->orderBy('created_at', 'desc')
                            ->take(3 - $relatedPosts->count())
                            ->get();
            $relatedPosts = $relatedPosts->concat($morePosts);
        }
    @endphp

    @if($relatedPosts->count() > 0)
    <section class="section" style="background-color: var(--bg-color, #f9f6f0); padding: 90px 0;">
        <div class="container">
            <h2 class="section-title text-center gs-reveal" style="font-family: 'Playfair Display', serif; font-size: 2.2rem; color: var(--primary-color, #1a1615); margin-bottom: 10px;">Read More Like This</h2>
            <p class="text-center" style="color: #666666; max-width: 600px; margin: 0 auto 40px;">Explore additional stories, craft guides, and sustainability insights from Heritage Editorial.</p>
            
            <div class="blog-grid gs-reveal">
                @foreach($relatedPosts as $relPost)
                <div class="blog-card">
                    <div class="blog-img-wrapper">
                        <span class="blog-category">Journal</span>
                        <a href="{{ route('blog.show', $relPost->slug) }}">
                            <img src="{{ $relPost->featured_image ? Storage::url($relPost->featured_image) : asset('assets/images/living_collection_1780638659085.png') }}" alt="{{ $relPost->title }}" loading="lazy">
                        </a>
                    </div>
                    <div class="blog-card-content">
                        <div class="blog-card-meta">
                            <span><i class="ph ph-calendar-blank"></i> {{ $relPost->published_at ? $relPost->published_at->format('M d, Y') : $relPost->created_at->format('M d, Y') }}</span>
                        </div>
                        <h3 class="blog-card-title">
                            <a href="{{ route('blog.show', $relPost->slug) }}">
                                {{ $relPost->title }}
                            </a>
                        </h3>
                        <p class="blog-card-excerpt">{{ Str::limit($relPost->excerpt, 110) }}</p>
                        <a href="{{ route('blog.show', $relPost->slug) }}" class="blog-card-link">
                            Read Article <i class="ph ph-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- FAQ SECTION -->
    <section class="section faq-section" style="background-color: #ffffff; padding: 90px 0;">
        <div class="container">
            <h2 class="section-title text-center gs-reveal" style="font-family: 'Playfair Display', serif; font-size: 2.2rem; margin-bottom: 40px;">Frequently Asked Questions</h2>
            <div class="faq-accordion gs-reveal" id="faq-accordion" style="max-width: 800px; margin: 0 auto;">
                <div class="faq-item" style="border-bottom: 1px solid #e9e4dc; padding: 20px 0;">
                    <button class="faq-question" style="background: none; border: none; width: 100%; text-align: left; font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--primary-color); display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        What furniture does Heritage export? <i class="ph ph-caret-down"></i>
                    </button>
                    <div class="faq-answer" style="display: none; padding-top: 15px; color: #555; line-height: 1.7;">
                        <p>Heritage exports a wide range of luxury handcrafted furniture, including living room sets, dining tables, bedroom suites, and premium outdoor collections. Every piece is built to order in our specialized facilities.</p>
                    </div>
                </div>
                <div class="faq-item" style="border-bottom: 1px solid #e9e4dc; padding: 20px 0;">
                    <button class="faq-question" style="background: none; border: none; width: 100%; text-align: left; font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--primary-color); display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        Which countries do you export to? <i class="ph ph-caret-down"></i>
                    </button>
                    <div class="faq-answer" style="display: none; padding-top: 15px; color: #555; line-height: 1.7;">
                        <p>We ship globally to over 20 countries, with major markets in North America, Europe, and the Middle East, ensuring safe white-glove delivery via our Global Logistics Hub.</p>
                    </div>
                </div>
                <div class="faq-item" style="border-bottom: 1px solid #e9e4dc; padding: 20px 0;">
                    <button class="faq-question" style="background: none; border: none; width: 100%; text-align: left; font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--primary-color); display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        What timber materials are used in production? <i class="ph ph-caret-down"></i>
                    </button>
                    <div class="faq-answer" style="display: none; padding-top: 15px; color: #555; line-height: 1.7;">
                        <p>We specialize in sustainably sourced Teak, rich dark Walnut, Mahogany, and Rosewood. All our timber is legally sourced, seasoned, and kiln-dried in-house.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-inner">
            <div class="footer-col brand-col">
                <a href="{{ url('/') }}" class="footer-logo"><img src="{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}" alt="Heritage Logo" style="height: 45px; width: auto; vertical-align: middle;"></a>
                <p>Crafting timeless luxury furniture for the world's most elegant homes since 1890.</p>
            </div>
            
            <div class="footer-col">
                <h3>Company</h3>
                <ul>
                    <li><a href="{{ url('about') }}">About Us</a></li>
                    <li><a href="{{ url('infrastructure') }}">Infrastructure</a></li>
                    <li><a href="{{ url('factory-excellence') }}">Factory Excellence</a></li>
                    <li><a href="{{ url('csr') }}">CSR</a></li>
                    <li><a href="{{ url('careers') }}">Careers</a></li>
                    <li><a href="{{ url('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ url('terms') }}">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Resources</h3>
                <ul>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li><a href="{{ url('care-guide') }}">Care Guide</a></li>
                    <li><a href="{{ url('warranty') }}">Warranty</a></li>
                    <li><a href="{{ url('shipping') }}">Shipping & Returns</a></li>
                    <li><a href="{{ url('faq') }}">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-col newsletter-col">
                <h3>Newsletter</h3>
                <p>Subscribe to receive updates, access to exclusive pieces, and design inspiration.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Email address" required>
                    <button type="submit">→</button>
                </form>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; 2026 Heritage Furniture. All rights reserved.</p>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="back-to-top" aria-label="Back to Top"><i class="ph ph-arrow-up"></i></button>

    <!-- SCRIPTS -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // 1. Mobile Menu Toggle
            const mobileToggle = document.getElementById('mobile-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileToggle && mobileMenu) {
                mobileToggle.addEventListener('click', () => {
                    mobileMenu.classList.toggle('active');
                    mobileToggle.classList.toggle('active');
                });
            }

            // 2. Dynamic Table of Contents (TOC) & Active Highlight
            const articleContent = document.getElementById('article-content');
            const tocList = document.getElementById('toc-list');
            const tocWidgetBox = document.getElementById('toc-widget-box');

            if (articleContent && tocList) {
                const headings = articleContent.querySelectorAll('h1, h2, h3, h4, h5, h6');
                if (headings.length > 0) {
                    headings.forEach((heading, idx) => {
                        const headingId = heading.id || `section-heading-${idx + 1}`;
                        heading.id = headingId;

                        const li = document.createElement('li');
                        const a = document.createElement('a');
                        a.href = `#${headingId}`;
                        a.textContent = heading.textContent;
                        a.classList.add('toc-link');

                        const tag = heading.tagName.toLowerCase();
                        if (tag === 'h3') {
                            a.style.paddingLeft = '18px';
                            a.style.fontSize = '13px';
                        } else if (tag === 'h4') {
                            a.style.paddingLeft = '26px';
                            a.style.fontSize = '13px';
                        } else if (tag === 'h5') {
                            a.style.paddingLeft = '34px';
                            a.style.fontSize = '12px';
                        } else if (tag === 'h6') {
                            a.style.paddingLeft = '42px';
                            a.style.fontSize = '12px';
                        }

                        li.appendChild(a);
                        tocList.appendChild(li);
                    });

                    // ScrollSpy for TOC links
                    const tocLinks = tocList.querySelectorAll('.toc-link');
                    window.addEventListener('scroll', () => {
                        let currentHeadingId = '';
                        headings.forEach(heading => {
                            const rect = heading.getBoundingClientRect();
                            if (rect.top <= 140) {
                                currentHeadingId = heading.id;
                            }
                        });

                        tocLinks.forEach(link => {
                            link.classList.remove('active');
                            if (link.getAttribute('href') === `#${currentHeadingId}`) {
                                link.classList.add('active');
                            }
                        });
                    });

                    // Smooth Scrolling for TOC Links
                    tocLinks.forEach(link => {
                        link.addEventListener('click', (e) => {
                            e.preventDefault();
                            const targetId = link.getAttribute('href');
                            const targetElement = document.querySelector(targetId);
                            if (targetElement) {
                                const offset = 120;
                                const bodyRect = document.body.getBoundingClientRect().top;
                                const elementRect = targetElement.getBoundingClientRect().top;
                                const elementPosition = elementRect - bodyRect;
                                const offsetPosition = elementPosition - offset;

                                window.scrollTo({
                                    top: offsetPosition,
                                    behavior: 'smooth'
                                });
                            }
                        });
                    });
                } else if (tocWidgetBox) {
                    tocWidgetBox.style.display = 'none';
                }
            }

            // 3. Reading Progress Bar
            const progressBar = document.getElementById('reading-progress');
            window.addEventListener('scroll', () => {
                if (articleContent && progressBar) {
                    const articleBox = articleContent.getBoundingClientRect();
                    const articleTop = window.scrollY + articleBox.top;
                    const articleHeight = articleContent.offsetHeight;
                    const windowHeight = window.innerHeight;
                    
                    let progress = ((window.scrollY - articleTop + windowHeight / 2) / articleHeight) * 100;
                    progress = Math.max(0, Math.min(100, progress));
                    progressBar.style.width = `${progress}%`;
                }
            });

            // 4. Back to Top Button
            const backToTopBtn = document.getElementById('back-to-top');
            if (backToTopBtn) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 400) {
                        backToTopBtn.classList.add('show');
                    } else {
                        backToTopBtn.classList.remove('show');
                    }
                });
                backToTopBtn.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            // 5. Copy Link Button
            const copyBtn = document.getElementById('copy-link-btn');
            if (copyBtn) {
                copyBtn.addEventListener('click', () => {
                    navigator.clipboard.writeText(window.location.href).then(() => {
                        const icon = copyBtn.querySelector('i');
                        icon.className = 'ph ph-check';
                        setTimeout(() => {
                            icon.className = 'ph ph-link';
                        }, 2000);
                    });
                });
            }

            // 6. FAQ Accordion Toggle
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const questionBtn = item.querySelector('.faq-question');
                const answerDiv = item.querySelector('.faq-answer');
                if (questionBtn && answerDiv) {
                    questionBtn.addEventListener('click', () => {
                        const isOpen = answerDiv.style.display === 'block';
                        document.querySelectorAll('.faq-answer').forEach(a => a.style.display = 'none');
                        document.querySelectorAll('.faq-question i').forEach(i => i.className = 'ph ph-caret-down');
                        
                        if (!isOpen) {
                            answerDiv.style.display = 'block';
                            questionBtn.querySelector('i').className = 'ph ph-caret-up';
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
