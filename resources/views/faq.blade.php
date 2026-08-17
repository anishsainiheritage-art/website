<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frequently Asked Questions | Heritage Furniture</title>
    <meta name="description" content="Find answers to common questions about Heritage Furniture orders, bespoke manufacturing, shipping, and more.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        .hero-faq {
            height: 40vh;
            min-height: 300px;
            background-color: var(--bg-color);
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 80px;
        }
        .hero-faq-content {
            text-align: center;
            color: var(--white);
            padding: 0 20px;
        }
        .hero-faq-title {
            font-family: var(--font-heading);
            font-size: 48px;
            margin-bottom: 10px;
            color: var(--white);
        }
        .faq-content {
            padding: 80px 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .faq-item {
            border-bottom: 1px solid rgba(0,0,0,0.1);
            margin-bottom: 10px;
        }
        .faq-question {
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            padding: 24px 0;
            font-family: var(--font-heading);
            font-size: 22px;
            color: var(--primary-color);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: color 0.3s ease;
        }
        .faq-question:hover {
            color: var(--accent-color);
        }
        .faq-icon {
            font-size: 28px;
            font-weight: 300;
            transition: transform 0.3s ease;
            color: var(--accent-color);
        }
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.4s ease, opacity 0.4s ease;
            color: var(--secondary-color);
            line-height: 1.8;
            font-size: 16px;
            opacity: 0;
        }
        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }
        .faq-item.active .faq-answer {
            max-height: 800px;
            padding-bottom: 24px;
            opacity: 1;
        }
        .faq-category-title {
            font-family: var(--font-heading);
            font-size: 28px;
            color: var(--accent-color);
            margin: 40px 0 20px;
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 8px;
            display: inline-block;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="header scrolled" id="header" style="background-color: var(--bg-color); box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); padding: 16px 0;">
        <div class="container header-inner">
            <div class="logo">
                <a href="{{ url('/') }}" style="color: var(--primary-color);"><img src="{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}" alt="Heritage Logo" style="height: 45px; width: auto; vertical-align: middle;"></a>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    @foreach(\App\Models\NavigationMenu::where('is_active', true)->orderBy('order')->get() as $menu)
                        <li><a href="{{ url($menu->url) }}" @if(request()->is(ltrim($menu->url, '/'))) style="color: var(--primary-color); border-bottom: 1px solid var(--accent-color);" @endif>{{ $menu->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="header-actions">
                <button class="search-btn" aria-label="Search" style="color: var(--primary-color);"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
                <a href="{{ url('contact') }}" class="btn btn-outline" style="border-color: var(--primary-color); color: var(--primary-color);">Enquiry</a>
                <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle Menu">
                    <span style="background-color: var(--primary-color);"></span>
                    <span style="background-color: var(--primary-color);"></span>
                    <span style="background-color: var(--primary-color);"></span>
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

    @php
        $faqTitle = \App\Models\Setting::where('key', 'faq_title')->first()?->value ?? 'Frequently Asked Questions';
        $faqSubtitle = \App\Models\Setting::where('key', 'faq_subtitle')->first()?->value ?? 'Find answers to common questions about Heritage Furniture orders, bespoke manufacturing, and shipping.';
        $faqHeroImgVal = \App\Models\Setting::where('key', 'faq_hero_image')->first()?->value;
        $faqHeroImg = $faqHeroImgVal ? Storage::url($faqHeroImgVal) : asset('assets/images/gallery_factory_wood.png');
        $faqItems = json_decode(\App\Models\Setting::where('key', 'faq_items')->first()?->value ?? '[]', true) ?: [];

        // Group FAQ items by category
        $groupedFaqs = [];
        foreach($faqItems as $item) {
            $cat = $item['category'] ?? 'General';
            $groupedFaqs[$cat][] = $item;
        }
    @endphp

    <!-- Hero Section -->
    <section class="hero-faq" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ $faqHeroImg }}');">
        <div class="hero-faq-content gs-reveal">
            <h1 class="hero-faq-title">{{ $faqTitle }}</h1>
            <p>{{ $faqSubtitle }}</p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="faq-content gs-reveal">
        @if(count($groupedFaqs) > 0)
            @foreach($groupedFaqs as $category => $items)
                <h2 class="faq-category-title">{{ $category }}</h2>
                @foreach($items as $faq)
                    <div class="faq-item">
                        <button class="faq-question">
                            <span>{{ $faq['question'] ?? '' }}</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>{{ $faq['answer'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            @endforeach
        @else
            <p>No FAQs available at this time.</p>
        @endif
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
    <script>
        document.querySelectorAll('.faq-question').forEach(button => {
            button.addEventListener('click', () => {
                const faqItem = button.parentElement;
                faqItem.classList.toggle('active');
            });
        });
    </script>
</body>
</html>
