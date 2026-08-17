<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog & Journal | Heritage Furniture</title>
    <meta name="description" content="Explore articles, stories, and insights on luxury furniture design, traditional joinery, sustainable wood sourcing, and interior trends.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        .hero-blog-header {
            position: relative;
            padding: 140px 0 80px;
            background: linear-gradient(135deg, #1f1815 0%, #2f241f 100%);
            color: var(--white);
            text-align: center;
            overflow: hidden;
        }
        .hero-blog-header::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: radial-gradient(circle at 50% 30%, rgba(197, 160, 110, 0.15), transparent 70%);
            pointer-events: none;
        }
        .blog-badge {
            display: inline-block;
            padding: 6px 18px;
            background: rgba(197, 160, 110, 0.15);
            border: 1px solid var(--accent-color);
            color: var(--accent-color);
            border-radius: 30px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .blog-header-title {
            font-family: var(--font-heading);
            font-size: 52px;
            color: var(--white);
            margin-bottom: 18px;
            line-height: 1.2;
        }
        .blog-header-subtitle {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.75);
            max-width: 650px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .blog-section {
            padding: 90px 0 120px;
            background-color: var(--bg-color);
        }
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 40px;
        }
        .blog-card {
            background: var(--white);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .blog-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }
        .blog-img-wrapper {
            position: relative;
            width: 100%;
            height: 240px;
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
            top: 20px;
            left: 20px;
            background: var(--primary-color);
            color: var(--accent-color);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: 600;
            z-index: 2;
        }
        .blog-content {
            padding: 30px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .blog-meta {
            font-size: 13px;
            color: var(--light-text);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .blog-title {
            font-family: var(--font-heading);
            font-size: 22px;
            color: var(--primary-color);
            margin-bottom: 14px;
            line-height: 1.35;
            transition: color 0.2s ease;
        }
        .blog-card:hover .blog-title {
            color: var(--accent-color);
        }
        .blog-excerpt {
            font-size: 15px;
            color: var(--text-color);
            line-height: 1.6;
            margin-bottom: 24px;
            flex-grow: 1;
        }
        .blog-link {
            font-size: 14px;
            font-weight: 600;
            color: var(--accent-color);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: gap 0.2s ease;
        }
        .blog-card:hover .blog-link {
            gap: 12px;
        }

        @media (max-width: 768px) {
            .hero-blog-header {
                padding: 100px 0 60px;
            }
            .blog-header-title {
                font-size: 36px;
            }
            .blog-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="container header-inner">
            <div class="logo">
                <a href="{{ url('/') }}"><img src="{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}" alt="Heritage Logo" style="height: 45px; width: auto; vertical-align: middle;"></a>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    @foreach(\App\Models\NavigationMenu::where('is_active', true)->orderBy('order')->get() as $menu)
                        <li><a href="{{ url($menu->url) }}" @if(request()->is(ltrim($menu->url, '/')) || request()->is('blog*') && $menu->url == 'blog') style="color: var(--primary-color); border-bottom: 1px solid var(--accent-color);" @endif>{{ $menu->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="header-actions">
                <a href="{{ url('contact') }}" class="btn btn-outline">Enquiry</a>
                <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Header -->
    <section class="hero-blog-header">
        <div class="container gs-reveal">
            <span class="blog-badge">HERITAGE JOURNAL</span>
            <h1 class="blog-header-title">Articles & Industry Insights</h1>
            <p class="blog-header-subtitle">Discover stories of timeless craftsmanship, material innovations, sustainability initiatives, and luxury living inspiration from Heritage Editorial.</p>
        </div>
    </section>

    <!-- Blog Grid Listing Section -->
    <section class="blog-section">
        <div class="container">
            @if(isset($posts) && $posts->count() > 0)
            <div class="blog-grid">
                @foreach($posts as $post)
                <div class="blog-card gs-reveal">
                    <div class="blog-img-wrapper">
                        <span class="blog-category">Journal</span>
                        <a href="{{ route('blog.show', $post->slug) }}">
                            <img src="{{ $post->featured_image ? Storage::url($post->featured_image) : asset('assets/images/living_collection_1780638659085.png') }}" alt="{{ $post->title }}" loading="lazy">
                        </a>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="ph ph-user"></i> Heritage Editorial</span>
                            <span>•</span>
                            <span><i class="ph ph-calendar-blank"></i> {{ $post->published_at ? $post->published_at->format('F d, Y') : $post->created_at->format('F d, Y') }}</span>
                        </div>
                        <h3 class="blog-title">
                            <a href="{{ route('blog.show', $post->slug) }}" style="color: inherit; text-decoration: none;">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="blog-excerpt">{{ $post->excerpt }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="blog-link">
                            Read Article <i class="ph ph-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center" style="padding: 60px 0;">
                <h3>No articles found</h3>
                <p>Please check back soon for fresh editorial content.</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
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
                    <li><a href="{{ url('blog') }}">Blog</a></li>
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
            <div class="social-icons">
                <a href="#" aria-label="Instagram"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
                <a href="#" aria-label="Twitter"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg></a>
                <a href="#" aria-label="LinkedIn"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg></a>
            </div>
        </div>
    </footer>

    <!-- GSAP Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <!-- Main JS -->
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
