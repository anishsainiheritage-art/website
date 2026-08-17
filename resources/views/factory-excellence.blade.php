<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factory Excellence | Heritage Furniture</title>
    <meta name="description"
        content="Learn about Heritage Furniture's mission, vision, and legacy of crafting timeless luxury furniture with precision and passion.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap"
        rel="stylesheet">

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        .factory-hero {
            position: relative;
            min-height: 65vh;
            max-height: 650px;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 0;
            padding: 140px 20px 70px;
        }

        .factory-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
        }

        .factory-hero-content {
            position: relative;
            text-align: center;
            color: var(--white);
            max-width: 850px;
            z-index: 2;
        }

        .factory-hero-title {
            font-family: var(--font-heading);
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent-color);
            line-height: 1.25;
        }

        .factory-hero-subtitle {
            font-size: clamp(1.1rem, 2.5vw, 1.5rem);
            font-family: var(--font-heading);
            font-style: italic;
            font-weight: 300;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
        }

        .factory-section {
            background-color: #fdfbf7;
            padding: clamp(50px, 8vw, 90px) 0;
        }

        .factory-block {
            text-align: center;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 20px;
        }

        .factory-block:not(:first-child) {
            margin-top: clamp(50px, 8vw, 110px);
        }

        .factory-text-header {
            max-width: 800px;
            margin: 0 auto 40px;
        }

        .factory-badge {
            display: inline-block;
            font-size: 13px;
            font-weight: 600;
            color: var(--accent-color);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .factory-title {
            font-family: var(--font-heading);
            font-size: clamp(1.8rem, 4vw, 2.6rem);
            color: var(--primary-color);
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .factory-desc {
            color: var(--secondary-color);
            font-size: clamp(1rem, 2vw, 1.125rem);
            line-height: 1.8;
        }

        .factory-divider {
            border: 0;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            max-width: 1200px;
            margin: 0 auto clamp(30px, 5vw, 50px);
        }

        .factory-img-wrap {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
            width: 100%;
            background: #1f1815;
        }

        .factory-img-wrap img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.6s ease;
        }

        .factory-img-wrap:hover img {
            transform: scale(1.03);
        }

        @media (max-width: 768px) {
            .factory-hero {
                margin-top: 0;
                min-height: 45vh;
                padding: 100px 16px 40px;
            }

            .factory-text-header {
                margin-bottom: 25px;
            }

            .factory-block {
                padding: 0 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="header" id="header">
        <div class="container header-inner">
            <div class="logo">
                <a href="{{ url('/') }}"><img src="{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}"
                        alt="Heritage Logo" style="height: 45px; width: auto; vertical-align: middle;"></a>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    @foreach(\App\Models\NavigationMenu::where('is_active', true)->orderBy('order')->get() as $menu)
                        <li><a href="{{ url($menu->url) }}" @if(request()->is(ltrim($menu->url, '/'))) class="active" @endif>{{ $menu->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="header-actions">
                <button class="search-btn" aria-label="Search"><svg width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg></button>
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

    @php
        $heroImgVal = \App\Models\Setting::where('key', 'factory_hero_image')->first()?->value;
        $heroImgUrl = $heroImgVal ? Storage::url($heroImgVal) : asset('assets/images/factory_exterior_1781095419430.png');
        $heroTitle = \App\Models\Setting::where('key', 'factory_hero_title')->first()?->value ?? 'Factory Excellence';
        $heroSubtitle = \App\Models\Setting::where('key', 'factory_hero_subtitle')->first()?->value ?? '"Where meticulous quality meets state-of-the-art production."';

        $qaSubtitle = \App\Models\Setting::where('key', 'factory_qa_subtitle')->first()?->value ?? 'INFRASTRUCTURE';
        $qaTitle = \App\Models\Setting::where('key', 'factory_qa_title')->first()?->value ?? 'Quality Assurance Process';
        $qaDesc = \App\Models\Setting::where('key', 'factory_qa_desc')->first()?->value ?? 'Our commitment to excellence is reflected in our rigorous quality assurance process. We employ multi-stage inspections, from raw material sourcing to final packing, ensuring every piece meets our strict international standards.';
        $qaImgVal = \App\Models\Setting::where('key', 'factory_qa_img')->first()?->value;
        $qaImgUrl = $qaImgVal ? Storage::url($qaImgVal) : asset('assets/images/quality_assurance.jpg');

        $ppcSubtitle = \App\Models\Setting::where('key', 'factory_ppc_subtitle')->first()?->value ?? 'INFRASTRUCTURE';
        $ppcTitle = \App\Models\Setting::where('key', 'factory_ppc_title')->first()?->value ?? 'Production Planning & Control (PPC)';
        $ppcDesc = \App\Models\Setting::where('key', 'factory_ppc_desc')->first()?->value ?? 'Our dedicated Production Planning & Control team ensures seamless operations from procurement to final delivery. By leveraging advanced data analytics and master production schedules, we optimize resources and guarantee on-time delivery without compromising our commitment to sustainability and quality.';
        $ppcImgVal = \App\Models\Setting::where('key', 'factory_ppc_img')->first()?->value;
        $ppcImgUrl = $ppcImgVal ? Storage::url($ppcImgVal) : asset('assets/images/ppc.jpg');

        $erpSubtitle = \App\Models\Setting::where('key', 'factory_erp_subtitle')->first()?->value ?? 'INFRASTRUCTURE';
        $erpTitle = \App\Models\Setting::where('key', 'factory_erp_title')->first()?->value ?? 'ERP-Driven Factory Excellence';
        $erpDesc = \App\Models\Setting::where('key', 'factory_erp_desc')->first()?->value ?? 'By integrating state-of-the-art Enterprise Resource Planning (ERP) systems into our workflow, we ensure complete transparency and efficiency. Our digital dashboards allow real-time monitoring of production metrics, ensuring every piece of furniture meets our rigorous standards while minimizing waste.';
        $erpImgVal = \App\Models\Setting::where('key', 'factory_erp_img')->first()?->value;
        $erpImgUrl = $erpImgVal ? Storage::url($erpImgVal) : asset('assets/images/erp.jpg');

        $extraSections = json_decode(\App\Models\Setting::where('key', 'factory_extra_sections')->first()?->value ?? '[]', true) ?: [];
    @endphp

    <!-- 1. Hero Section -->
    <section class="factory-hero" style="background-image: url('{{ $heroImgUrl }}');">
        <div class="factory-hero-content gs-reveal">
            <h1 class="factory-hero-title">{!! $heroTitle !!}</h1>
            <p class="factory-hero-subtitle">{!! $heroSubtitle !!}</p>
        </div>
    </section>

    <!-- 2. Main Content Sections -->
    <section class="factory-section">
        <div class="container">
            <!-- Quality Assurance -->
            <div class="factory-block gs-reveal">
                <div class="factory-text-header">
                    <span class="factory-badge">{{ $qaSubtitle }}</span>
                    <h3 class="factory-title">{!! $qaTitle !!}</h3>
                    <p class="factory-desc">{!! nl2br(e($qaDesc)) !!}</p>
                </div>

                <hr class="factory-divider">

                <div class="factory-img-wrap">
                    <img src="{{ $qaImgUrl }}" alt="{{ $qaTitle }}">
                </div>
            </div>

            <!-- Production Planning & Control (PPC) -->
            <div class="factory-block gs-reveal">
                <div class="factory-text-header">
                    <span class="factory-badge">{{ $ppcSubtitle }}</span>
                    <h3 class="factory-title">{!! $ppcTitle !!}</h3>
                    <p class="factory-desc">{!! nl2br(e($ppcDesc)) !!}</p>
                </div>

                <hr class="factory-divider">

                <div class="factory-img-wrap">
                    <img src="{{ $ppcImgUrl }}" alt="{{ $ppcTitle }}">
                </div>
            </div>

            <!-- ERP-Driven Factory Excellence -->
            <div id="manufacturing-excellence" class="factory-block gs-reveal">
                <div class="factory-text-header">
                    <span class="factory-badge">{{ $erpSubtitle }}</span>
                    <h3 class="factory-title">{!! $erpTitle !!}</h3>
                    <p class="factory-desc">{!! nl2br(e($erpDesc)) !!}</p>
                </div>

                <hr class="factory-divider">

                <div class="factory-img-wrap">
                    <img src="{{ $erpImgUrl }}" alt="{{ $erpTitle }}">
                </div>
            </div>

            <!-- Additional Dynamic Sections -->
            @foreach($extraSections as $index => $extra)
                @php
                    $eTag = $extra['subtitle'] ?? 'INFRASTRUCTURE';
                    $eTitle = $extra['title'] ?? '';
                    $eDesc = $extra['description'] ?? '';
                    $eImgVal = $extra['image'] ?? null;
                    $eImgUrl = $eImgVal ? Storage::url($eImgVal) : null;
                @endphp
                @if(!empty($eTitle))
                <div class="factory-block gs-reveal">
                    <div class="factory-text-header">
                        <span class="factory-badge">{{ $eTag }}</span>
                        <h3 class="factory-title">{!! $eTitle !!}</h3>
                        <p class="factory-desc">{!! nl2br(e($eDesc)) !!}</p>
                    </div>

                    @if($eImgUrl)
                    <hr class="factory-divider">

                    <div class="factory-img-wrap">
                        <img src="{{ $eImgUrl }}" alt="{{ $eTitle }}">
                    </div>
                    @endif
                </div>
                @endif
            @endforeach
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-inner">
            <div class="footer-col brand-col">
                <a href="{{ url('/') }}" class="footer-logo"><img src="{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}" alt="Heritage Logo"
                        style="height: 45px; width: auto; vertical-align: middle;"></a>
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