<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Heritage Furniture</title>
    <meta name="description" content="Learn about Heritage Furniture's mission, vision, and legacy of crafting timeless luxury furniture with precision and passion.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        .hero-about {
            position: relative;
            width: 100%;
            margin-top: -70px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .hero-about-img {
            width: 100%;
            height: auto;
            display: block;
        }
        .hero-about-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }
        .hero-about-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
            text-align: center;
            color: var(--white);
            width: 100%;
            max-width: 800px;
            padding: 0 20px;
            margin-top: 20px;
        }
        .hero-about-title {
            font-family: var(--font-heading);
            font-size: 56px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent-color);
        }
        .hero-about-subtitle {
            font-size: 24px;
            font-weight: 300;
            font-style: italic;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        
        @media (max-width: 768px) {
            .hero-about {
                margin-top: -20px;
            }
            .hero-about-img {
                min-height: 350px;
                object-fit: cover;
            }
            .hero-about-title {
                font-size: 32px;
            }
            .hero-about-subtitle {
                font-size: 16px;
            }
            .hero-about-content {
                margin-top: 30px;
            }
        }
        @media (max-width: 480px) {
            .hero-about-title {
                font-size: 24px;
            }
            .hero-about-subtitle {
                font-size: 14px;
            }
            .hero-about-content {
                margin-top: 25px;
            }
        }

        /* Services Grid for Who We Are */
        .services-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        .service-item {
            background: #fff;
            padding: 30px;
            border-radius: 4px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            text-align: center;
            font-family: var(--font-heading);
            font-size: 20px;
            color: var(--primary-color);
            border: 1px solid rgba(0,0,0,0.03);
            transition: var(--transition-smooth);
        }
        .service-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-color: var(--accent-color);
        }

        /* Mission Vision Layout */
        .mv-section {
            background-color: #f4f0ea;
        }
        .mv-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
            align-items: stretch;
        }
        @media (min-width: 992px) {
            .mv-layout {
                grid-template-columns: 1fr 1fr;
                gap: 60px;
                align-items: center;
            }
        }
        .mv-cards-wrapper {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        .mv-card {
            background: #fff;
            padding: 50px 40px;
            border-radius: 4px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .mv-card h3 {
            font-family: var(--font-heading);
            font-size: 32px;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        .mv-card p {
            font-size: 18px;
            color: var(--secondary-color);
            line-height: 1.8;
        }

        /* Why Choose Us Icons */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        .feature-box {
            text-align: center;
            padding: 40px 20px;
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 4px;
            background: #fff;
            transition: var(--transition-smooth);
        }
        .feature-box:hover {
            border-color: var(--accent-color);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .feature-icon {
            font-size: 48px;
            margin-bottom: 20px;
            display: inline-block;
        }
        .feature-box h4 {
            font-family: var(--font-heading);
            font-size: 22px;
            color: var(--primary-color);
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
                        <li><a href="{{ url($menu->url) }}" @if(request()->is(ltrim($menu->url, '/'))) style="color: var(--primary-color); border-bottom: 1px solid var(--accent-color);" @endif>{{ $menu->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="header-actions">
                <button class="search-btn" aria-label="Search"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
                <a href="{{ url('contact') }}" class="btn btn-outline">Enquiry</a>
                <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle Menu">
                    <span></span>
                    <span></span>
                    <span></span>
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

    <!-- 1. Hero Section -->
    @php
        $heroTitle = \App\Models\Setting::where('key', 'about_hero_title')->first()?->value ?? 'About Heritage';
        $heroSubtitle = \App\Models\Setting::where('key', 'about_hero_subtitle')->first()?->value ?? '"Crafting Timeless Furniture with Precision, Passion, and Excellence."';
        $heroImage = \App\Models\Setting::where('key', 'about_hero_image')->first()?->value;
        $heroImageUrl = $heroImage ? Storage::url($heroImage) : asset('assets/images/story_craftsmanship_1780638759081.png');
    @endphp
    <section class="hero-about">
        <img src="{{ $heroImageUrl }}" alt="About Heritage" class="hero-about-img">
        <div class="hero-about-overlay"></div>
        <div class="hero-about-content gs-reveal">
            <h1 class="hero-about-title">{{ $heroTitle }}</h1>
            <p class="hero-about-subtitle">{{ $heroSubtitle }}</p>
        </div>
    </section>

    <!-- 2. Our Story -->
    @php
        $storySubtitle = \App\Models\Setting::where('key', 'about_story_subtitle')->first()?->value ?? 'Our Heritage';
        $storyTitle = \App\Models\Setting::where('key', 'about_story_title')->first()?->value ?? 'Our Story';
        $storyDescription = \App\Models\Setting::where('key', 'about_story_description')->first()?->value ?? 'At Heritage, we combine traditional craftsmanship with modern manufacturing to create furniture that stands the test of time. Our journey is built on a commitment to quality, innovation, and attention to detail, serving residential, hospitality, and commercial clients worldwide.';
        $storyImage = \App\Models\Setting::where('key', 'about_story_image')->first()?->value;
        $storyImageUrl = $storyImage ? Storage::url($storyImage) : asset('assets/images/gallery_factory_artisan.png');
    @endphp
    <section class="section story" id="story">
        <div class="container story-inner">
            <div class="story-content gs-reveal">
                <span class="subtitle">{{ $storySubtitle }}</span>
                <h2 class="section-title" style="margin-bottom: 30px;">{{ $storyTitle }}</h2>
                <p style="font-size: 18px; line-height: 1.8;">{{ $storyDescription }}</p>
            </div>
            <div class="story-img-wrapper gs-reveal">
                <img src="{{ $storyImageUrl }}" alt="{{ $storyTitle }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
            </div>
        </div>
    </section>

    <!-- 3. Who We Are -->
    @php
        $whoSubtitle = \App\Models\Setting::where('key', 'about_who_subtitle')->first()?->value ?? 'Who We Are';
        $whoTitle = \App\Models\Setting::where('key', 'about_who_title')->first()?->value ?? 'Furniture Manufacturing & Export Experts';
        $whoText = \App\Models\Setting::where('key', 'about_who_text')->first()?->value ?? 'We specialize in:';
        $whoSpecializations = json_decode(\App\Models\Setting::where('key', 'about_who_specializations')->first()?->value ?? '[]', true) ?: ["Solid Wood Furniture", "Custom Furniture Manufacturing", "Hospitality Furniture", "Hotel Furniture", "Restaurant Furniture", "Villa & Residential Furniture", "OEM & Private Label Manufacturing"];
    @endphp
    <section class="section pt-0">
        <div class="container">
            <div class="section-header text-center">
                <span class="subtitle">{{ $whoSubtitle }}</span>
                <h2 class="section-title gs-reveal">{{ $whoTitle }}</h2>
                <p class="section-text gs-reveal">{{ $whoText }}</p>
            </div>
            <div class="services-list gs-reveal">
                @foreach($whoSpecializations as $spec)
                <div class="service-item">{{ $spec }}</div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. Mission & Vision -->
    @php
        $mvImage = \App\Models\Setting::where('key', 'about_mv_image')->first()?->value;
        $mvImageUrl = $mvImage ? Storage::url($mvImage) : asset('assets/images/factory_exterior_1781095419430.png');
        $missionTitle = \App\Models\Setting::where('key', 'about_mission_title')->first()?->value ?? 'Our Mission';
        $missionText = \App\Models\Setting::where('key', 'about_mission_text')->first()?->value ?? 'To deliver world-class furniture solutions through superior craftsmanship, sustainable practices, and customer-focused manufacturing.';
        $visionTitle = \App\Models\Setting::where('key', 'about_vision_title')->first()?->value ?? 'Our Vision';
        $visionText = \App\Models\Setting::where('key', 'about_vision_text')->first()?->value ?? 'To become a globally recognized furniture manufacturing partner known for quality, reliability, and innovation.';
    @endphp
    <section class="section mv-section">
        <div class="container">
            <div class="mv-layout">
                <div class="mv-image-wrapper gs-reveal" style="height: 100%;">
                    <img src="{{ $mvImageUrl }}" alt="Mission & Vision" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px; min-height: 400px;">
                </div>
                <div class="mv-cards-wrapper">
                    <div class="mv-card gs-reveal">
                        <h3>{{ $missionTitle }}</h3>
                        <p>{{ $missionText }}</p>
                    </div>
                    <div class="mv-card gs-reveal">
                        <h3>{{ $visionTitle }}</h3>
                        <p>{{ $visionText }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Why Choose Heritage -->
    @php
        $whyChooseTitle = \App\Models\Setting::where('key', 'about_why_choose_title')->first()?->value ?? 'Why Choose Heritage';
        $whyChooseFeatures = json_decode(\App\Models\Setting::where('key', 'about_why_choose_features')->first()?->value ?? '[]', true);
        if (empty($whyChooseFeatures)) {
            $whyChooseFeatures = [
                ['icon' => '🏭', 'title' => 'Modern Manufacturing Facility'],
                ['icon' => '🪵', 'title' => 'Premium Quality Materials'],
                ['icon' => '🎨', 'title' => 'Custom Design Solutions'],
                ['icon' => '🚢', 'title' => 'Global Export Capability'],
                ['icon' => '🛡️', 'title' => 'Strong Quality Control'],
                ['icon' => '🤝', 'title' => 'Reliable Business Partnership'],
            ];
        }
    @endphp
    <section class="section">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title gs-reveal">{{ $whyChooseTitle }}</h2>
            </div>
            <div class="features-grid gs-reveal">
                @foreach($whyChooseFeatures as $feature)
                <div class="feature-box">
                    <span class="feature-icon">{{ $feature['icon'] ?? '' }}</span>
                    <h4>{{ $feature['title'] ?? '' }}</h4>
                </div>
                @endforeach
            </div>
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
