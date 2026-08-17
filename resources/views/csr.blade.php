<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corporate Social Responsibility | Heritage Furniture</title>
    <meta name="description" content="Learn about Heritage Furniture's commitment to Employee Welfare, Worker Safety, Skill Development, and Community Support.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        .hero-csr {
            position: relative;
            height: 75vh;
            min-height: 550px;
            max-height: 850px;
            background-size: cover;
            background-position: top center;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 0;
            padding: 140px 20px 70px;
        }
        .hero-csr::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(180deg, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0.45) 50%, rgba(0,0,0,0.75) 100%);
        }
        .hero-csr-content {
            position: relative;
            text-align: center;
            color: var(--white);
            max-width: 900px;
            z-index: 2;
        }
        .hero-csr-title {
            font-family: var(--font-heading);
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent-color);
            line-height: 1.25;
        }
        .hero-csr-subtitle {
            font-size: clamp(1.1rem, 2.5vw, 1.5rem);
            font-family: var(--font-heading);
            font-style: italic;
            font-weight: 300;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
        }

        .csr-section-wrapper {
            padding: clamp(50px, 8vw, 90px) 0;
        }

        .csr-heading {
            font-family: var(--font-heading);
            font-size: clamp(1.8rem, 4vw, 2.6rem);
            color: var(--primary-color);
            line-height: 1.3;
        }

        .csr-tag {
            display: inline-block;
            font-size: 13px;
            font-weight: 600;
            color: var(--accent-color);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .csr-desc {
            color: var(--secondary-color);
            font-size: clamp(1rem, 2vw, 1.125rem);
            line-height: 1.8;
        }

        .csr-flex-row {
            display: flex;
            flex-wrap: wrap;
            gap: clamp(30px, 5vw, 60px);
            align-items: center;
        }

        .csr-flex-col-text {
            flex: 1;
            min-width: 280px;
        }

        .csr-flex-col-img {
            flex: 1;
            min-width: 280px;
        }

        .csr-img-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .csr-img-grid .img-full {
            grid-column: span 2;
            height: 240px;
            object-fit: cover;
            border-radius: 8px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .csr-img-grid .img-half {
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .csr-card-box {
            background: var(--white);
            padding: clamp(25px, 4vw, 40px);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .csr-single-img-wrap {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            background: var(--white);
        }
        .csr-single-img-wrap img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 12px;
        }

        @media (max-width: 768px) {
            .hero-csr {
                margin-top: 0;
                height: 55vh;
                min-height: 420px;
                background-position: top center;
                padding: 100px 16px 40px;
            }
            .csr-flex-col-text {
                order: 1 !important;
            }
            .csr-flex-col-img {
                order: 2 !important;
            }
            .csr-img-grid {
                grid-template-columns: 1fr;
            }
            .csr-img-grid .img-full,
            .csr-img-grid .img-half {
                grid-column: span 1 !important;
                height: 200px !important;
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
                        <li><a href="{{ url($menu->url) }}" @if(request()->is(ltrim($menu->url, '/'))) class="active" @endif>{{ $menu->name }}</a></li>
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

    @php
        $heroImgVal = \App\Models\Setting::where('key', 'csr_hero_image')->first()?->value;
        $heroImgUrl = $heroImgVal ? Storage::url($heroImgVal) : asset('assets/images/gallery_factory_artisan.png');
        $heroTitle = \App\Models\Setting::where('key', 'csr_hero_title')->first()?->value ?? 'Corporate Social Responsibility';
        $heroSubtitle = \App\Models\Setting::where('key', 'csr_hero_subtitle')->first()?->value ?? 'Empowering People, Elevating Communities';

        $safetyTag = \App\Models\Setting::where('key', 'csr_safety_tag')->first()?->value ?? 'Safety First';
        $safetyTitle = \App\Models\Setting::where('key', 'csr_safety_title')->first()?->value ?? 'Safety Mock Drill';
        $safetyDesc = \App\Models\Setting::where('key', 'csr_safety_desc')->first()?->value ?? 'Ensuring a safe working environment is our top priority. We regularly conduct comprehensive safety mock drills to prepare our team for any emergency, emphasizing awareness, readiness, and teamwork.';
        $safetyImgVal = \App\Models\Setting::where('key', 'csr_safety_image')->first()?->value;
        $safetyImgUrl = $safetyImgVal ? Storage::url($safetyImgVal) : asset('assets/images/safety_mock_drill.jpg');

        $welfareTag = \App\Models\Setting::where('key', 'csr_welfare_tag')->first()?->value ?? 'Social Responsibility';
        $welfareTitle = \App\Models\Setting::where('key', 'csr_welfare_title')->first()?->value ?? 'Employee Welfare';
        $welfareItems = json_decode(\App\Models\Setting::where('key', 'csr_welfare_items')->first()?->value ?? '[]', true) ?: [
            'Scholarships to the wards of labour & staff for pursuing middle and higher education.',
            'Weekly doctor visits with free check-ups and medicines.',
            'RO purified drinking water with a total capacity of 3000 litres / hour.',
            'Performance incentives plus medical and accidental insurance for all employees.'
        ];
        $welfareQuote = \App\Models\Setting::where('key', 'csr_welfare_quote')->first()?->value ?? 'Heritage is a socially responsible company, committed to the welfare and safety of its workforce as well as sustainable development.';
        $welfareImg1Val = \App\Models\Setting::where('key', 'csr_welfare_img1')->first()?->value;
        $welfareImg1Url = $welfareImg1Val ? Storage::url($welfareImg1Val) : asset('assets/images/erp_quality.png');
        $welfareImg2Val = \App\Models\Setting::where('key', 'csr_welfare_img2')->first()?->value;
        $welfareImg2Url = $welfareImg2Val ? Storage::url($welfareImg2Val) : asset('assets/images/gallery_factory_artisan.png');
        $welfareImg3Val = \App\Models\Setting::where('key', 'csr_welfare_img3')->first()?->value;
        $welfareImg3Url = $welfareImg3Val ? Storage::url($welfareImg3Val) : asset('assets/images/factory_interior_1781095431723.png');

        $envTag = \App\Models\Setting::where('key', 'csr_env_tag')->first()?->value ?? 'Workplace Environment';
        $envTitle = \App\Models\Setting::where('key', 'csr_env_title')->first()?->value ?? 'Employee Safety';
        $envCard1Title = \App\Models\Setting::where('key', 'csr_env_card1_title')->first()?->value ?? 'Health & Fire Safety';
        $envCard1Items = json_decode(\App\Models\Setting::where('key', 'csr_env_card1_items')->first()?->value ?? '[]', true) ?: [
            'First-aid facilities, staffed by Red Cross-trained personnel.',
            'Fagus Grecon Spark Detection System for advanced fire safety.',
            'Fire hydrant system with over 450,000 litres capacity.',
            'Adequate fire-fighting equipment installed at all units.'
        ];
        $envCard2Title = \App\Models\Setting::where('key', 'csr_env_card2_title')->first()?->value ?? 'Environment & Protection';
        $envCard2Items = json_decode(\App\Models\Setting::where('key', 'csr_env_card2_items')->first()?->value ?? '[]', true) ?: [
            'Dust exhaust system installed across production facilities.',
            'Personal protective equipment (PPE) distributed to all workers at no cost.',
            'Proper segregation and storage of hazardous and electronic waste.'
        ];

        $sustainTag = \App\Models\Setting::where('key', 'csr_sustain_tag')->first()?->value ?? 'Eco-Friendly Practices';
        $sustainTitle = \App\Models\Setting::where('key', 'csr_sustain_title')->first()?->value ?? 'Sustainable Development';
        $sustainItems = json_decode(\App\Models\Setting::where('key', 'csr_sustain_items')->first()?->value ?? '[]', true) ?: [
            'Rain water harvesting across the campus.',
            'Wood used in production comes exclusively from legal and sustainable sources.',
            '100% recycling of production-generated waste materials.',
            'Regular tree-plantation activity, including distribution of plants to Heritage team members.'
        ];
        $sustainImg1Val = \App\Models\Setting::where('key', 'csr_sustain_img1')->first()?->value;
        $sustainImg1Url = $sustainImg1Val ? Storage::url($sustainImg1Val) : asset('assets/images/factory_exterior_1781095419430.png');
        $sustainImg2Val = \App\Models\Setting::where('key', 'csr_sustain_img2')->first()?->value;
        $sustainImg2Url = $sustainImg2Val ? Storage::url($sustainImg2Val) : asset('assets/images/gallery_factory_assembly.png');
        $sustainImg3Val = \App\Models\Setting::where('key', 'csr_sustain_img3')->first()?->value;
        $sustainImg3Url = $sustainImg3Val ? Storage::url($sustainImg3Val) : asset('assets/images/gallery_factory_finishing.png');

        $treeTag = \App\Models\Setting::where('key', 'csr_tree_tag')->first()?->value ?? 'Community Impact';
        $treeTitle = \App\Models\Setting::where('key', 'csr_tree_title')->first()?->value ?? 'Plantation of trees every year';
        $treeDesc = \App\Models\Setting::where('key', 'csr_tree_desc')->first()?->value ?? 'An annual plantation drive carried out together with the Heritage team and surrounding communities. Giving back to the land that provides us with our most essential materials.';
        $treeImgVal = \App\Models\Setting::where('key', 'csr_tree_image')->first()?->value;
        $treeImgUrl = $treeImgVal ? Storage::url($treeImgVal) : asset('assets/images/gallery_factory_artisan.png');
    @endphp

    <!-- 1. Hero Section -->
    <section class="hero-csr" style="background-image: url('{{ $heroImgUrl }}');">
        <div class="hero-csr-content gs-reveal">
            <h1 class="hero-csr-title">{!! $heroTitle !!}</h1>
            <p class="hero-csr-subtitle">{!! $heroSubtitle !!}</p>
        </div>
    </section>

    <!-- 3. Safety Mock Drill -->
    <section class="csr-section-wrapper" style="background-color: #fdfbf7;">
        <div class="container">
            <div class="csr-flex-row gs-reveal">
                <div class="csr-flex-col-text">
                    <span class="csr-tag">{{ $safetyTag }}</span>
                    <h2 class="csr-heading" style="margin-bottom: 25px;">{!! $safetyTitle !!}</h2>
                    <p class="csr-desc">{!! nl2br(e($safetyDesc)) !!}</p>
                </div>
                <div class="csr-flex-col-img csr-single-img-wrap">
                    <img src="{{ $safetyImgUrl }}" alt="{{ $safetyTitle }}">
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Employee Welfare -->
    <section class="csr-section-wrapper" style="background-color: var(--white);">
        <div class="container">
            <div class="csr-flex-row gs-reveal">
                <div class="csr-flex-col-text" style="order: 2;">
                    <span class="csr-tag">{{ $welfareTag }}</span>
                    <h2 class="csr-heading" style="margin-bottom: 25px;">{!! $welfareTitle !!}</h2>
                    
                    <ul style="list-style: none; padding-left: 0; color: var(--secondary-color); font-size: 1.05rem; line-height: 1.8; margin-bottom: 30px;">
                        @foreach($welfareItems as $item)
                        <li style="margin-bottom: 15px; display: flex; align-items: flex-start;"><span style="color: var(--accent-color); margin-right: 12px; font-weight: bold;">✓</span> {{ $item }}</li>
                        @endforeach
                    </ul>
                    
                    <div style="border-left: 3px solid var(--accent-color); padding-left: 20px; margin-top: 30px;">
                        <p style="font-family: var(--font-heading); font-style: italic; font-size: 1.15rem; color: var(--primary-color); margin: 0;">
                            "{!! $welfareQuote !!}"
                        </p>
                    </div>
                </div>
                <div class="csr-flex-col-img csr-img-grid" style="order: 1;">
                    <img src="{{ $welfareImg1Url }}" class="img-full" alt="Employee Welfare 1">
                    <img src="{{ $welfareImg2Url }}" class="img-half" alt="Employee Welfare 2">
                    <img src="{{ $welfareImg3Url }}" class="img-half" alt="Employee Welfare 3">
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Employee Safety -->
    <section class="csr-section-wrapper" style="background-color: #fdfbf7;">
        <div class="container gs-reveal">
            <div style="text-align: center; max-width: 800px; margin: 0 auto 50px;">
                <span class="csr-tag">{{ $envTag }}</span>
                <h2 class="csr-heading">{!! $envTitle !!}</h2>
                <div style="width: 60px; height: 3px; background-color: var(--accent-color); margin: 20px auto 0;"></div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                <div class="csr-card-box">
                    <h3 style="font-family: var(--font-heading); font-size: 24px; color: var(--primary-color); margin-bottom: 20px;">{{ $envCard1Title }}</h3>
                    <ul style="list-style: none; padding-left: 0; color: var(--secondary-color); font-size: 1.05rem; line-height: 1.8;">
                        @foreach($envCard1Items as $item)
                        <li style="margin-bottom: 15px; display: flex; align-items: flex-start;"><span style="color: var(--accent-color); margin-right: 10px;">✓</span> {{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="csr-card-box">
                    <h3 style="font-family: var(--font-heading); font-size: 24px; color: var(--primary-color); margin-bottom: 20px;">{{ $envCard2Title }}</h3>
                    <ul style="list-style: none; padding-left: 0; color: var(--secondary-color); font-size: 1.05rem; line-height: 1.8;">
                        @foreach($envCard2Items as $item)
                        <li style="margin-bottom: 15px; display: flex; align-items: flex-start;"><span style="color: var(--accent-color); margin-right: 10px;">✓</span> {{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Sustainable Development -->
    <section class="csr-section-wrapper" style="background-color: var(--white);">
        <div class="container">
            <div class="csr-flex-row gs-reveal">
                <div class="csr-flex-col-text">
                    <span class="csr-tag">{{ $sustainTag }}</span>
                    <h2 class="csr-heading" style="margin-bottom: 25px;">{!! $sustainTitle !!}</h2>
                    
                    <ul style="list-style: none; padding-left: 0; color: var(--secondary-color); font-size: 1.05rem; line-height: 1.8;">
                        @foreach($sustainItems as $item)
                        <li style="margin-bottom: 18px; display: flex; align-items: flex-start;"><span style="color: var(--accent-color); margin-right: 12px; font-weight: bold;">✓</span> {{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="csr-flex-col-img csr-img-grid">
                    <img src="{{ $sustainImg1Url }}" class="img-half" alt="Sustainable Development 1">
                    <img src="{{ $sustainImg2Url }}" class="img-half" alt="Sustainable Development 2">
                    <img src="{{ $sustainImg3Url }}" class="img-full" alt="Sustainable Development 3">
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Giving Back to the Land -->
    <section class="csr-section-wrapper" style="background-color: #fdfbf7;">
        <div class="container">
            <div class="csr-flex-row gs-reveal">
                <div class="csr-flex-col-text" style="order: 2;">
                    <span class="csr-tag">{{ $treeTag }}</span>
                    
                    <h2 class="csr-heading" style="margin-bottom: 25px;">{!! $treeTitle !!}</h2>
                    <div style="width: 60px; height: 3px; background-color: var(--accent-color); margin-bottom: 25px;"></div>
                    
                    <p class="csr-desc">{!! nl2br(e($treeDesc)) !!}</p>
                </div>
                <div class="csr-flex-col-img csr-single-img-wrap" style="order: 1;">
                    <img src="{{ $treeImgUrl }}" alt="{{ $treeTitle }}">
                </div>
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
