<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infrastructure | Heritage Furniture</title>
    <meta name="description" content="Explore Heritage Furniture's state-of-the-art factories and seamless ERP digital operations.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/infrastructure.css') }}">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        /* Responsive Hero Section */
        @media (max-width: 768px) {
            .hero {
                height: 60vw !important;
                min-height: 300px !important;
                padding-top: 30px !important;
                padding-bottom: 20px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            .hero-content {
                padding-top: 0 !important;
            }
            .hero-title {
                font-size: 1.8rem !important;
                line-height: 1.2;
                margin-bottom: 10px;
            }
            .hero-subtitle {
                font-size: 0.9rem !important;
                padding: 0 15px;
            }
            .hero-bg {
                height: 100% !important;
                background-size: 100% auto !important;
                background-repeat: no-repeat !important;
                background-position: center !important;
                background-color: #000;
            }
            .prod-title {
                font-size: 2rem !important;
            }
            .prod-stats-container {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 20px !important;
                justify-content: center !important;
            }
            .prod-stat-item {
                text-align: center;
                margin-bottom: 20px;
            }
            .prod-stat-item h3 {
                font-size: 1.5rem !important;
            }
            .prod-images-container {
                grid-template-columns: 1fr !important;
            }
        }
        .factory-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
            margin-top: 50px;
        }
        @media (min-width: 768px) {
            .factory-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        .factory-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        .factory-card:hover {
            transform: translateY(-5px);
        }
        .factory-img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }
        .factory-content {
            padding: 30px;
        }
        .factory-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #333;
        }
        .dark-mode .factory-content h3 {
            color: #f4f4f4;
        }
        .factory-content p {
            color: #666;
            line-height: 1.6;
        }
        
        .erp-section {
            background-color: #fdfbf7;
            padding: 80px 0;
        }
        .erp-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
            align-items: center;
        }
        @media (min-width: 992px) {
            .erp-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        .erp-img {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .erp-img img {
            width: 100%;
            height: auto;
            display: block;
        }
        .erp-text h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #222;
        }
        .erp-text p {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 20px;
            line-height: 1.7;
        }
        .erp-features {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }
        .erp-features li {
            position: relative;
            padding-left: 30px;
            margin-bottom: 15px;
            font-weight: 500;
            color: #333;
        }
        .erp-features li::before {
            content: "✓";
            position: absolute;
            left: 0;
            top: 0;
            color: #c9a063; /* primary accent color */
            font-weight: bold;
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

    <!-- Hero Section -->
    <section class="hero" style="min-height: 60vh;">
        @php
            $heroBg = \App\Models\Setting::where('key', 'infrastructure_hero_image')->first()?->value;
            $heroBgUrl = $heroBg ? Storage::url($heroBg) : '../assets/images/factory_exterior_1781095419430.png';
            $heroTitle = \App\Models\Setting::where('key', 'infrastructure_hero_title')->value('value') ?? 'Our Infrastructure';
            $heroSubtitle = \App\Models\Setting::where('key', 'infrastructure_hero_subtitle')->value('value') ?? 'Where traditional artisanship meets state-of-the-art manufacturing and digital innovation.';
        @endphp
        <div class="hero-bg" style="background-image: url('{{ $heroBgUrl }}'); background-position: center 30%;"></div>
        <div class="hero-overlay"></div>
        <div class="container hero-content text-center">
            <h1 class="hero-title gs-reveal">{!! $heroTitle !!}</h1>
            <p class="hero-subtitle gs-reveal" style="margin: 0 auto;">{!! nl2br(e($heroSubtitle)) !!}</p>
        </div>
    </section>

    <!-- Overview Section (Vertically integrated) -->
    <section class="section" style="background-color: #f4f0ea; padding-top: 80px;">
        @php
            $prodSubtitle = \App\Models\Setting::where('key', 'infrastructure_production_subtitle')->value('value') ?? 'Production Facilities';
            $prodTitle = \App\Models\Setting::where('key', 'infrastructure_production_title')->value('value') ?? 'Vertically integrated, end to end';
            $prodDesc = \App\Models\Setting::where('key', 'infrastructure_production_desc')->value('value') ?? 'A company with end-to-end in-house facilities — Seasoning, White Goods Production, and Finishing / Packing / Shipping Units.';
            
            $stat1Val = \App\Models\Setting::where('key', 'infrastructure_stat_1_val')->value('value') ?? '6,00,000+';
            $stat1Lbl = \App\Models\Setting::where('key', 'infrastructure_stat_1_lbl')->value('value') ?? 'Sq. ft. spread';
            $stat2Val = \App\Models\Setting::where('key', 'infrastructure_stat_2_val')->value('value') ?? '900+';
            $stat2Lbl = \App\Models\Setting::where('key', 'infrastructure_stat_2_lbl')->value('value') ?? 'Directly employed workers';
            $stat3Val = \App\Models\Setting::where('key', 'infrastructure_stat_3_val')->value('value') ?? '20,000+';
            $stat3Lbl = \App\Models\Setting::where('key', 'infrastructure_stat_3_lbl')->value('value') ?? 'Pieces produced / month';
            $stat4Val = \App\Models\Setting::where('key', 'infrastructure_stat_4_val')->value('value') ?? '60,000+';
            $stat4Lbl = \App\Models\Setting::where('key', 'infrastructure_stat_4_lbl')->value('value') ?? 'Cubic ft. wood / month';
            $stat5Val = \App\Models\Setting::where('key', 'infrastructure_stat_5_val')->value('value') ?? '1,000+';
            $stat5Lbl = \App\Models\Setting::where('key', 'infrastructure_stat_5_lbl')->value('value') ?? 'Containers / annum worldwide';
            
            $img1 = \App\Models\Setting::where('key', 'infrastructure_factory_img_1')->first()?->value;
            $img1Url = $img1 ? Storage::url($img1) : asset('assets/images/factory_interior_1781095431723.png');
            $img2 = \App\Models\Setting::where('key', 'infrastructure_factory_img_2')->first()?->value;
            $img2Url = $img2 ? Storage::url($img2) : asset('assets/images/gallery_factory_assembly.png');
        @endphp
        <div class="container">
            <h5 style="color: #b58e45; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">{{ $prodSubtitle }}</h5>
            <h2 class="prod-title" style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #2a2522; margin-bottom: 20px;">{!! $prodTitle !!}</h2>
            <p style="font-size: 1.1rem; color: #555; max-width: 800px; margin-bottom: 40px; line-height: 1.6;">{!! nl2br(e($prodDesc)) !!}</p>
            
            <div class="prod-stats-container" style="display: flex; justify-content: space-between; flex-wrap: wrap; margin-bottom: 40px; border-top: 1px solid #d5c8b5; padding-top: 20px; gap: 20px;">
                <div class="prod-stat-item" style="text-align: center;">
                    <h3 style="color: #b58e45; font-size: 2rem; font-weight: 600; margin-bottom: 5px;">{{ $stat1Val }}</h3>
                    <p style="font-size: 0.9rem; font-weight: 600; color: #555; text-transform: uppercase;">{{ $stat1Lbl }}</p>
                </div>
                <div class="prod-stat-item" style="text-align: center;">
                    <h3 style="color: #b58e45; font-size: 2rem; font-weight: 600; margin-bottom: 5px;">{{ $stat2Val }}</h3>
                    <p style="font-size: 0.9rem; font-weight: 600; color: #555; text-transform: uppercase;">{{ $stat2Lbl }}</p>
                </div>
                <div class="prod-stat-item" style="text-align: center;">
                    <h3 style="color: #b58e45; font-size: 2rem; font-weight: 600; margin-bottom: 5px;">{{ $stat3Val }}</h3>
                    <p style="font-size: 0.9rem; font-weight: 600; color: #555; text-transform: uppercase;">{{ $stat3Lbl }}</p>
                </div>
                <div class="prod-stat-item" style="text-align: center;">
                    <h3 style="color: #b58e45; font-size: 2rem; font-weight: 600; margin-bottom: 5px;">{{ $stat4Val }}</h3>
                    <p style="font-size: 0.9rem; font-weight: 600; color: #555; text-transform: uppercase;">{{ $stat4Lbl }}</p>
                </div>
                <div class="prod-stat-item" style="text-align: center;">
                    <h3 style="color: #b58e45; font-size: 2rem; font-weight: 600; margin-bottom: 5px;">{{ $stat5Val }}</h3>
                    <p style="font-size: 0.9rem; font-weight: 600; color: #555; text-transform: uppercase;">{{ $stat5Lbl }}</p>
                </div>
            </div>

            <div class="prod-images-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <img src="{{ $img1Url }}" alt="Factory" style="width: 100%; height: 400px; object-fit: cover; border-radius: 4px;">
                <img src="{{ $img2Url }}" alt="Factory 2" style="width: 100%; height: 400px; object-fit: cover; border-radius: 4px;">
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="section" style="background-color: #ffffff; padding: 80px 0;">
        <div class="container">
            <div style="display: flex; flex-wrap: wrap; gap: 40px; align-items: center;">
                <!-- Left side: Video -->
                <div style="flex: 1; min-width: 300px; position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <iframe src="https://www.youtube.com/embed?listType=search&list=furniture+manufacturing+factory+tour&autoplay=1&mute=1" 
                            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;" 
                            title="Furniture Factory Tour"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
                <!-- Right side: Theory -->
                <div style="flex: 1; min-width: 300px;">
                    <h5 style="color: #b58e45; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">Behind The Scenes</h5>
                    <h2 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #2a2522; margin-bottom: 20px;">The Art of Manufacturing</h2>
                    <p style="font-size: 1.1rem; color: #555; line-height: 1.8; margin-bottom: 20px;">
                        Step inside our state-of-the-art facilities and witness the intricate balance of traditional artisanship and modern precision engineering. Every piece of Heritage furniture begins its journey here, carefully crafted by our master artisans.
                    </p>
                    <p style="font-size: 1.1rem; color: #555; line-height: 1.8;">
                        From the initial selection of premium timber to the final meticulous polishing process, our video tour showcases the dedication, technology, and human touch that goes into creating our luxurious collections.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Seasoning Facility -->
    <section class="section" style="background-color: #edebe6; padding-top: 80px;">
        @php
            $seasoningSubtitle = \App\Models\Setting::where('key', 'infrastructure_seasoning_subtitle')->value('value') ?? 'Production Facilities';
            $seasoningTitle = \App\Models\Setting::where('key', 'infrastructure_seasoning_title')->value('value') ?? 'World-Class Seasoning Facility';
            $seasoningPt1 = \App\Models\Setting::where('key', 'infrastructure_seasoning_point_1')->value('value') ?? 'Italian Drying technology provided by pioneers in this field since more than 25 years.';
            $seasoningPt2 = \App\Models\Setting::where('key', 'infrastructure_seasoning_point_2')->value('value') ?? '15 wood drying kilns with a total capacity to process around 1800 cubic meters of wood per month.';
            $seasoningPt3 = \App\Models\Setting::where('key', 'infrastructure_seasoning_point_3')->value('value') ?? 'Digitally monitored on-site and remotely to ensure precise control of the drying process.';

            $seasoningImgLeftPath = \App\Models\Setting::where('key', 'infrastructure_seasoning_img_left')->first()?->value;
            $seasoningImgLeftUrl = $seasoningImgLeftPath ? Storage::url($seasoningImgLeftPath) : asset('assets/images/erp_planning.png');

            $seasoningImgRight1Path = \App\Models\Setting::where('key', 'infrastructure_seasoning_img_right_1')->first()?->value;
            $seasoningImgRight1Url = $seasoningImgRight1Path ? Storage::url($seasoningImgRight1Path) : asset('assets/images/materials_showcase_1780638772853.png');

            $seasoningImgRight2Path = \App\Models\Setting::where('key', 'infrastructure_seasoning_img_right_2')->first()?->value;
            $seasoningImgRight2Url = $seasoningImgRight2Path ? Storage::url($seasoningImgRight2Path) : asset('assets/images/factory_exterior_1781095419430.png');
        @endphp
        <div class="container">
            <div style="display: flex; flex-wrap: wrap; gap: 40px; align-items: center;">
                <div style="flex: 1; min-width: 300px;">
                    <h5 style="color: #b58e45; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">{{ $seasoningSubtitle }}</h5>
                    <h2 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #2a2522; margin-bottom: 30px; border-bottom: 2px solid #b58e45; display: inline-block; padding-bottom: 15px;">{!! $seasoningTitle !!}</h2>
                    
                    @if(!empty($seasoningPt1))
                        <p style="font-size: 1.1rem; color: #555; margin-bottom: 20px; line-height: 1.8;">{!! nl2br(e($seasoningPt1)) !!}</p>
                    @endif
                    @if(!empty($seasoningPt2))
                        <p style="font-size: 1.1rem; color: #555; margin-bottom: 20px; line-height: 1.8;">{!! nl2br(e($seasoningPt2)) !!}</p>
                    @endif
                    @if(!empty($seasoningPt3))
                        <p style="font-size: 1.1rem; color: #555; margin-bottom: 30px; line-height: 1.8;">{!! nl2br(e($seasoningPt3)) !!}</p>
                    @endif
                    
                    <img src="{{ $seasoningImgLeftUrl }}" alt="Monitoring" style="width: 100%; max-width: 100%; height: 320px; object-fit: cover; border: 1px solid rgba(0,0,0,0.1); border-radius: 6px; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                </div>
                <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; gap: 20px;">
                    <img src="{{ $seasoningImgRight1Url }}" alt="Stacked Wood" style="width: 100%; height: 250px; object-fit: cover; border-radius: 4px;">
                    <img src="{{ $seasoningImgRight2Url }}" alt="Kilns" style="width: 100%; height: 350px; object-fit: cover; border-radius: 4px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Timber Timeline -->
    <section class="section" style="background-color: #f4f0ea; padding-top: 80px;">
        @php
            $timelineSubtitle = \App\Models\Setting::where('key', 'infrastructure_timeline_subtitle')->value('value') ?? 'Production Facilities';
            $timelineTitle = \App\Models\Setting::where('key', 'infrastructure_timeline_title')->value('value') ?? 'Processing Freshly Sawn Timber';
            $timelineStartTitle = \App\Models\Setting::where('key', 'infrastructure_timeline_start_title')->value('value') ?? 'Freshly Sawn Timber';
            $timelineStartDesc = \App\Models\Setting::where('key', 'infrastructure_timeline_start_desc')->value('value') ?? 'Carefully sourced from all parts of India';
            
            $timelineStep1Title = \App\Models\Setting::where('key', 'infrastructure_timeline_step1_title')->value('value') ?? 'Unloading';
            $timelineStep1Desc = \App\Models\Setting::where('key', 'infrastructure_timeline_step1_desc')->value('value') ?? 'The freshly sawn timber is carefully unloaded, with each plank being inspected for defects. The planks are sorted by thickness and directly stacked onto pallets.';
            $step1ImgPath = \App\Models\Setting::where('key', 'infrastructure_timeline_step1_img')->first()?->value;
            $step1ImgUrl = $step1ImgPath ? Storage::url($step1ImgPath) : asset('assets/images/thickness_planer.png');

            $timelineStep2Title = \App\Models\Setting::where('key', 'infrastructure_timeline_step2_title')->value('value') ?? 'Chemical Treatment';
            $timelineStep2Desc = \App\Models\Setting::where('key', 'infrastructure_timeline_step2_desc')->value('value') ?? 'The pallets are then moved into the chemical treatment chamber. Here we use vacuum pressure impregnation to eliminate bugs and fungal growth in the timber.';
            $step2ImgPath = \App\Models\Setting::where('key', 'infrastructure_timeline_step2_img')->first()?->value;
            $step2ImgUrl = $step2ImgPath ? Storage::url($step2ImgPath) : asset('assets/images/spray_paint_booth.png');

            $timelineStep3Title = \App\Models\Setting::where('key', 'infrastructure_timeline_step3_title')->value('value') ?? 'Air Drying';
            $timelineStep3Desc = \App\Models\Setting::where('key', 'infrastructure_timeline_step3_desc')->value('value') ?? 'The chemically treated wood is then sorted by length and stacked onto pallets with crossers. We then allow the stacks to release excess moisture and they are closely monitored to plan kiln loading.';
            $step3ImgPath = \App\Models\Setting::where('key', 'infrastructure_timeline_step3_img')->first()?->value;
            $step3ImgUrl = $step3ImgPath ? Storage::url($step3ImgPath) : asset('assets/images/materials_showcase_1780638772853.png');

            $timelineStep4Title = \App\Models\Setting::where('key', 'infrastructure_timeline_step4_title')->value('value') ?? 'Seasoning';
            $timelineStep4Desc = \App\Models\Setting::where('key', 'infrastructure_timeline_step4_desc')->value('value') ?? 'When the stacks reach a viable moisture level they are loaded into the kilns. Drying programs are carefully tuned to avoid seasoning defects. Upon unloading, a detailed QC report is made for each cycle.';
            $step4ImgPath = \App\Models\Setting::where('key', 'infrastructure_timeline_step4_img')->first()?->value;
            $step4ImgUrl = $step4ImgPath ? Storage::url($step4ImgPath) : asset('assets/images/erp_tracking.png');

            $timelineEndTitle = \App\Models\Setting::where('key', 'infrastructure_timeline_end_title')->value('value') ?? 'Seasoned Timber';
            $timelineEndDesc = \App\Models\Setting::where('key', 'infrastructure_timeline_end_desc')->value('value') ?? 'Dispatched to our production units';
        @endphp
        <div class="container-fluid" style="max-width: 1440px; margin-left: auto; margin-right: auto; padding-left: 40px; padding-right: 40px;">
            <h5 style="color: #b58e45; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">{{ $timelineSubtitle }}</h5>
            <h2 class="responsive-heading-lg" style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #2a2522; margin-bottom: 50px;">{!! $timelineTitle !!}</h2>

            <div class="timber-timeline-container">
                <!-- Desktop View (Screens >= 992px) -->
                <div class="timber-timeline-desktop">
                    <!-- Row 1: Header Titles -->
                    <div class="timber-header-row">
                        <div class="timber-header-col">{!! nl2br(e($timelineStartTitle)) !!}</div>
                        <div class="timber-header-col">{{ $timelineStep1Title }}</div>
                        <div class="timber-header-col">{{ $timelineStep2Title }}</div>
                        <div class="timber-header-col">{{ $timelineStep3Title }}</div>
                        <div class="timber-header-col">{{ $timelineStep4Title }}</div>
                        <div class="timber-header-col">{!! nl2br(e($timelineEndTitle)) !!}</div>
                    </div>

                    <!-- Row 2: Connecting Line & Dots -->
                    <div class="timber-axis-row">
                        <div class="timber-axis-line"></div>
                        <div class="timber-axis-col"><div class="timber-dot start"></div></div>
                        <div class="timber-axis-col"><div class="timber-dot step"></div></div>
                        <div class="timber-axis-col"><div class="timber-dot step"></div></div>
                        <div class="timber-axis-col"><div class="timber-dot step"></div></div>
                        <div class="timber-axis-col"><div class="timber-dot step"></div></div>
                        <div class="timber-axis-col"><div class="timber-dot end"></div></div>
                    </div>

                    <!-- Row 3: Subtext & Step Cards -->
                    <div class="timber-content-row">
                        <!-- Start Subtext -->
                        <div class="timber-content-col">
                            <p class="timber-subtext">{{ $timelineStartDesc }}</p>
                        </div>

                        <!-- Step 1 Card -->
                        <div class="timber-content-col">
                            <div class="timber-card-box">
                                <div class="timber-card-img-wrap">
                                    <img src="{{ $step1ImgUrl }}" alt="{{ $timelineStep1Title }}" class="timber-card-img">
                                </div>
                                <p class="timber-card-desc">{{ $timelineStep1Desc }}</p>
                            </div>
                        </div>

                        <!-- Step 2 Card -->
                        <div class="timber-content-col">
                            <div class="timber-card-box">
                                <div class="timber-card-img-wrap">
                                    <img src="{{ $step2ImgUrl }}" alt="{{ $timelineStep2Title }}" class="timber-card-img">
                                </div>
                                <p class="timber-card-desc">{{ $timelineStep2Desc }}</p>
                            </div>
                        </div>

                        <!-- Step 3 Card -->
                        <div class="timber-content-col">
                            <div class="timber-card-box">
                                <div class="timber-card-img-wrap">
                                    <img src="{{ $step3ImgUrl }}" alt="{{ $timelineStep3Title }}" class="timber-card-img">
                                </div>
                                <p class="timber-card-desc">{{ $timelineStep3Desc }}</p>
                            </div>
                        </div>

                        <!-- Step 4 Card -->
                        <div class="timber-content-col">
                            <div class="timber-card-box">
                                <div class="timber-card-img-wrap">
                                    <img src="{{ $step4ImgUrl }}" alt="{{ $timelineStep4Title }}" class="timber-card-img">
                                </div>
                                <p class="timber-card-desc">{{ $timelineStep4Desc }}</p>
                            </div>
                        </div>

                        <!-- End Subtext -->
                        <div class="timber-content-col">
                            <p class="timber-subtext">{{ $timelineEndDesc }}</p>
                        </div>
                    </div>
                </div>

                <!-- Mobile & Tablet Vertical Timeline View (Screens < 992px) -->
                <div class="timber-timeline-mobile">
                    <div class="timber-mobile-track">
                        <!-- Step 0: Start -->
                        <div class="timber-mobile-item start">
                            <div class="timber-mobile-marker">
                                <div class="timber-mobile-dot start"></div>
                            </div>
                            <div class="timber-mobile-body">
                                <h4 class="timber-mobile-title">{!! nl2br(e($timelineStartTitle)) !!}</h4>
                                <p class="timber-mobile-desc">{{ $timelineStartDesc }}</p>
                            </div>
                        </div>

                        <!-- Step 1 -->
                        <div class="timber-mobile-item">
                            <div class="timber-mobile-marker">
                                <div class="timber-mobile-dot step"></div>
                            </div>
                            <div class="timber-mobile-body">
                                <span class="timber-mobile-step-num">Step 01</span>
                                <h4 class="timber-mobile-title">{{ $timelineStep1Title }}</h4>
                                <div class="timber-mobile-img-wrap">
                                    <img src="{{ $step1ImgUrl }}" alt="{{ $timelineStep1Title }}" class="timber-mobile-img">
                                </div>
                                <p class="timber-mobile-desc">{{ $timelineStep1Desc }}</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="timber-mobile-item">
                            <div class="timber-mobile-marker">
                                <div class="timber-mobile-dot step"></div>
                            </div>
                            <div class="timber-mobile-body">
                                <span class="timber-mobile-step-num">Step 02</span>
                                <h4 class="timber-mobile-title">{{ $timelineStep2Title }}</h4>
                                <div class="timber-mobile-img-wrap">
                                    <img src="{{ $step2ImgUrl }}" alt="{{ $timelineStep2Title }}" class="timber-mobile-img">
                                </div>
                                <p class="timber-mobile-desc">{{ $timelineStep2Desc }}</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="timber-mobile-item">
                            <div class="timber-mobile-marker">
                                <div class="timber-mobile-dot step"></div>
                            </div>
                            <div class="timber-mobile-body">
                                <span class="timber-mobile-step-num">Step 03</span>
                                <h4 class="timber-mobile-title">{{ $timelineStep3Title }}</h4>
                                <div class="timber-mobile-img-wrap">
                                    <img src="{{ $step3ImgUrl }}" alt="{{ $timelineStep3Title }}" class="timber-mobile-img">
                                </div>
                                <p class="timber-mobile-desc">{{ $timelineStep3Desc }}</p>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="timber-mobile-item">
                            <div class="timber-mobile-marker">
                                <div class="timber-mobile-dot step"></div>
                            </div>
                            <div class="timber-mobile-body">
                                <span class="timber-mobile-step-num">Step 04</span>
                                <h4 class="timber-mobile-title">{{ $timelineStep4Title }}</h4>
                                <div class="timber-mobile-img-wrap">
                                    <img src="{{ $step4ImgUrl }}" alt="{{ $timelineStep4Title }}" class="timber-mobile-img">
                                </div>
                                <p class="timber-mobile-desc">{{ $timelineStep4Desc }}</p>
                            </div>
                        </div>

                        <!-- Step 5: End -->
                        <div class="timber-mobile-item end">
                            <div class="timber-mobile-marker">
                                <div class="timber-mobile-dot end"></div>
                            </div>
                            <div class="timber-mobile-body">
                                <h4 class="timber-mobile-title">{!! nl2br(e($timelineEndTitle)) !!}</h4>
                                <p class="timber-mobile-desc">{{ $timelineEndDesc }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Monthly Output -->
    <section class="section" style="background-color: #231f1e; color: #fff; padding-top: 80px; padding-bottom: 80px;">
        @php
            $monthlySubtitle = \App\Models\Setting::where('key', 'infrastructure_monthly_subtitle')->value('value') ?? 'Monthly Output';
            $monthlyStatVal = \App\Models\Setting::where('key', 'infrastructure_monthly_stat_val')->value('value') ?? '20,000+';
            $monthlyStatLbl = \App\Models\Setting::where('key', 'infrastructure_monthly_stat_lbl')->value('value') ?? 'pieces per month';
            $monthlyDesc = \App\Models\Setting::where('key', 'infrastructure_monthly_desc')->value('value') ?? 'Consistent, high-volume production backed by a 900-strong workforce and integrated lines.';

            $monthlyImgMain = \App\Models\Setting::where('key', 'infrastructure_monthly_img_main')->first()?->value;
            $monthlyImgMainUrl = $monthlyImgMain ? Storage::url($monthlyImgMain) : asset('assets/images/erp_inventory.png');

            $monthlyImgTopRight = \App\Models\Setting::where('key', 'infrastructure_monthly_img_top_right')->first()?->value;
            $monthlyImgTopRightUrl = $monthlyImgTopRight ? Storage::url($monthlyImgTopRight) : asset('assets/images/gallery_factory_assembly.png');

            $monthlyImgBottomRight = \App\Models\Setting::where('key', 'infrastructure_monthly_img_bottom_right')->first()?->value;
            $monthlyImgBottomRightUrl = $monthlyImgBottomRight ? Storage::url($monthlyImgBottomRight) : asset('assets/images/materials_showcase_1780638772853.png');
        @endphp
        <div class="container">
            <div style="display: flex; flex-wrap: wrap; gap: 40px; align-items: center;">
                <div style="flex: 1; min-width: 300px;">
                    <h5 style="color: #b58e45; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">{{ $monthlySubtitle }}</h5>
                    <h2 class="huge-stat-number" style="font-family: 'Playfair Display', serif; color: #c9a063; margin-bottom: 0;">{!! $monthlyStatVal !!}</h2>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: clamp(1.4rem, 3.5vw, 2.2rem); color: #f4f0ea; font-weight: 300; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #b58e45; display: inline-block;">{!! $monthlyStatLbl !!}</h3>
                    
                    <p style="font-size: 1.1rem; color: #d0d0d0; margin-top: 20px; line-height: 1.6; max-width: 400px;">{!! nl2br(e($monthlyDesc)) !!}</p>
                </div>
                <div style="flex: 1.8; min-width: 300px;" class="stat-images-grid-1">
                    <img src="{{ $monthlyImgMainUrl }}" alt="Monthly Output Main" class="monthly-main-img">
                    <img src="{{ $monthlyImgTopRightUrl }}" alt="Monthly Output Detail 1" class="monthly-sub-img">
                    <img src="{{ $monthlyImgBottomRightUrl }}" alt="Monthly Output Detail 2" class="monthly-sub-img">
                </div>
            </div>
        </div>
    </section>

    <!-- World Class Machinery -->
    <section class="section" style="background-color: #f4f0ea; padding-top: 80px; padding-bottom: 80px;">
        @php
            $machinerySubtitle = \App\Models\Setting::where('key', 'infrastructure_machinery_subtitle')->value('value') ?? 'Production Facilities';
            $machineryTitle = \App\Models\Setting::where('key', 'infrastructure_machinery_title')->value('value') ?? 'World-class machinery';
            $machineryDesc1 = \App\Models\Setting::where('key', 'infrastructure_machinery_desc_1')->value('value') ?? 'Production machines from leading global manufacturers — including Holytek, Weinig, Altendorf, Homag, Balestrini, Felder, Kaeser, Grecon, Pade, Festo Tool, CNC, DET, Spectra and CNHF.';
            $machineryDesc2 = \App\Models\Setting::where('key', 'infrastructure_machinery_desc_2')->value('value') ?? 'Optimum working conditions with modern machines ensure quality as well as craftsmanship.';

            $machImg1 = \App\Models\Setting::where('key', 'infrastructure_machinery_img_1')->first()?->value;
            $machImg1Url = $machImg1 ? Storage::url($machImg1) : asset('assets/images/panel_saw_machine.png');

            $machImg2 = \App\Models\Setting::where('key', 'infrastructure_machinery_img_2')->first()?->value;
            $machImg2Url = $machImg2 ? Storage::url($machImg2) : asset('assets/images/edge_banding_machine.png');

            $machImg3 = \App\Models\Setting::where('key', 'infrastructure_machinery_img_3')->first()?->value;
            $machImg3Url = $machImg3 ? Storage::url($machImg3) : asset('assets/images/cnc_router_machine.png');

            $machImg4 = \App\Models\Setting::where('key', 'infrastructure_machinery_img_4')->first()?->value;
            $machImg4Url = $machImg4 ? Storage::url($machImg4) : asset('assets/images/thickness_planer.png');

            $machImg5 = \App\Models\Setting::where('key', 'infrastructure_machinery_img_5')->first()?->value;
            $machImg5Url = $machImg5 ? Storage::url($machImg5) : asset('assets/images/spindle_moulder.png');

            $machImg6 = \App\Models\Setting::where('key', 'infrastructure_machinery_img_6')->first()?->value;
            $machImg6Url = $machImg6 ? Storage::url($machImg6) : asset('assets/images/multi_boring_machine.png');

            $machImg7 = \App\Models\Setting::where('key', 'infrastructure_machinery_img_7')->first()?->value;
            $machImg7Url = $machImg7 ? Storage::url($machImg7) : asset('assets/images/wide_belt_sander.png');

            $machImg8 = \App\Models\Setting::where('key', 'infrastructure_machinery_img_8')->first()?->value;
            $machImg8Url = $machImg8 ? Storage::url($machImg8) : asset('assets/images/spray_paint_booth.png');

            $machineryList = [
                ['url' => $machImg1Url, 'title' => 'Panel Saw Machine'],
                ['url' => $machImg2Url, 'title' => 'Edge Banding Machine'],
                ['url' => $machImg3Url, 'title' => 'CNC Router Machine'],
                ['url' => $machImg4Url, 'title' => 'Thickness Planer'],
                ['url' => $machImg5Url, 'title' => 'Spindle Moulder'],
                ['url' => $machImg6Url, 'title' => 'Multi Boring Machine'],
                ['url' => $machImg7Url, 'title' => 'Wide Belt Sander'],
                ['url' => $machImg8Url, 'title' => 'Spray Paint Booth'],
            ];

            $brands = ['Holytek', 'Weinig', 'Altendorf', 'Homag', 'Balestrini', 'Felder', 'Kaeser', 'Grecon', 'Pade', 'Festo', 'CNC', 'Spectra'];
        @endphp
        <div class="container-fluid" style="max-width: 1440px; margin-left: auto; margin-right: auto; padding-left: 40px; padding-right: 40px;">
            <div style="max-width: 900px;">
                <h5 style="color: #b58e45; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">{{ $machinerySubtitle }}</h5>
                <h2 class="responsive-heading-lg" style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #2a2522; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #b58e45; display: inline-block;">{!! $machineryTitle !!}</h2>
                
                @if(!empty($machineryDesc1))
                    <p style="font-size: 1.1rem; color: #555; margin-bottom: 15px; line-height: 1.8;">{!! nl2br(e($machineryDesc1)) !!}</p>
                @endif
                @if(!empty($machineryDesc2))
                    <p style="font-size: 1.05rem; color: #666; line-height: 1.7;">{!! nl2br(e($machineryDesc2)) !!}</p>
                @endif

                <div class="machinery-brands-pills">
                    @foreach($brands as $brand)
                        <span class="machinery-brand-pill">{{ $brand }}</span>
                    @endforeach
                </div>
            </div>

            <!-- 4-Column Machinery Grid Showcase -->
            <div class="machinery-grid-4col">
                @foreach($machineryList as $item)
                    <div class="machinery-card-item">
                        <img src="{{ $item['url'] }}" alt="{{ $item['title'] }}">
                        <div class="machinery-card-overlay">
                            <h4 class="machinery-card-title">{{ $item['title'] }}</h4>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Manufacturing Machinery & Production Line Section -->
    <section class="section section-machinery" id="production-line">
        @php
            $prodTitle = \App\Models\Setting::where('key', 'infrastructure_prodline_title')->value('value') ?? 'Manufacturing Machinery & Production Line';
            $prodSubtitle = \App\Models\Setting::where('key', 'infrastructure_prodline_subtitle')->value('value') ?? 'Equipped with state-of-the-art machinery for precision and scale.';

            $machines = [
                1 => ['default_title' => 'Panel Saw Machine', 'default_desc' => 'Used for accurate cutting of MDF, plywood, particle boards, and other sheet materials with high precision.', 'default_img' => 'assets/images/panel_saw_machine.png'],
                2 => ['default_title' => 'CNC Router Machine', 'default_desc' => 'Automated cutting, carving, grooving, and drilling operations for custom furniture manufacturing.', 'default_img' => 'assets/images/cnc_router_machine.png'],
                3 => ['default_title' => 'Edge Banding Machine', 'default_desc' => 'Applies PVC edge banding to panels for durability, aesthetics, and professional finishing.', 'default_img' => 'assets/images/edge_banding_machine.png'],
                4 => ['default_title' => 'Multi Boring / Drilling Machine', 'default_desc' => 'Used for precise drilling of hinges, fittings, connectors, and assembly components.', 'default_img' => 'assets/images/multi_boring_machine.png'],
                5 => ['default_title' => 'Thickness Planer', 'default_desc' => 'Ensures uniform wood thickness and smooth surface preparation before machining.', 'default_img' => 'assets/images/thickness_planer.png'],
                6 => ['default_title' => 'Spindle Moulder', 'default_desc' => 'Creates decorative profiles, mouldings, grooves, and custom edge designs.', 'default_img' => 'assets/images/spindle_moulder.png'],
                7 => ['default_title' => 'Wide Belt Sander', 'default_desc' => 'Provides superior surface finishing and sanding for flawless furniture production.', 'default_img' => 'assets/images/wide_belt_sander.png'],
                8 => ['default_title' => 'Spray Paint Booth', 'default_desc' => 'Dedicated finishing area for PU, Melamine, Lacquer, and premium furniture coatings.', 'default_img' => 'assets/images/spray_paint_booth.png'],
            ];

            $features = [
                \App\Models\Setting::where('key', 'infrastructure_prodline_feat_1')->value('value') ?? 'High Precision Manufacturing',
                \App\Models\Setting::where('key', 'infrastructure_prodline_feat_2')->value('value') ?? 'Consistent Quality Standards',
                \App\Models\Setting::where('key', 'infrastructure_prodline_feat_3')->value('value') ?? 'Custom Furniture Production',
                \App\Models\Setting::where('key', 'infrastructure_prodline_feat_4')->value('value') ?? 'Bulk Production Capability',
                \App\Models\Setting::where('key', 'infrastructure_prodline_feat_5')->value('value') ?? 'Export Quality Finishing',
            ];
        @endphp
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title gs-reveal">{!! $prodTitle !!}</h2>
                <p class="section-text gs-reveal">{!! $prodSubtitle !!}</p>
            </div>
            
            <div class="machinery-grid gs-reveal">
                @foreach($machines as $i => $mDefaults)
                    @php
                        $mTitle = \App\Models\Setting::where('key', "infrastructure_prodline_m{$i}_title")->value('value') ?? $mDefaults['default_title'];
                        $mDesc = \App\Models\Setting::where('key', "infrastructure_prodline_m{$i}_desc")->value('value') ?? $mDefaults['default_desc'];
                        $mImg = \App\Models\Setting::where('key', "infrastructure_prodline_m{$i}_img")->first()?->value;
                        $mImgUrl = $mImg ? Storage::url($mImg) : asset($mDefaults['default_img']);
                    @endphp
                    <div class="machinery-card">
                        <div class="machinery-img-wrapper">
                            <img src="{{ $mImgUrl }}" alt="{{ $mTitle }}" class="machinery-img">
                        </div>
                        <div class="machinery-card-content">
                            <h3>{!! $mTitle !!}</h3>
                            <p>{!! nl2br(e($mDesc)) !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="machinery-features gs-reveal">
                <h3>Section Features</h3>
                <ul class="features-list">
                    @foreach($features as $feat)
                        @if(!empty($feat))
                            <li><i class="ph-fill ph-check-circle"></i> {!! $feat !!}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <!-- Quality Control Section -->
    @php
        $qcTitle = \App\Models\Setting::where('key', 'infrastructure_qc_title')->value('value') ?? 'Quality Control Department';
        $qcSubtitle = \App\Models\Setting::where('key', 'infrastructure_qc_subtitle')->value('value') ?? 'Uncompromising standards at every stage of manufacturing.';
        
        $qcImgVal = \App\Models\Setting::where('key', 'infrastructure_qc_image')->value('value');
        $qcImgUrl = $qcImgVal ? Storage::url($qcImgVal) : asset('assets/images/erp_quality.png');

        $qcBadge1 = \App\Models\Setting::where('key', 'infrastructure_qc_badge_1')->value('value') ?? 'Moisture Check';
        $qcBadge2 = \App\Models\Setting::where('key', 'infrastructure_qc_badge_2')->value('value') ?? 'Dimension Check';
        $qcBadge3 = \App\Models\Setting::where('key', 'infrastructure_qc_badge_3')->value('value') ?? 'Finish Inspection';
        $qcBadge4 = \App\Models\Setting::where('key', 'infrastructure_qc_badge_4')->value('value') ?? 'Packaging Inspection';

        $qcC1Title = \App\Models\Setting::where('key', 'infrastructure_qc_c1_title')->value('value') ?? 'Incoming Material Inspection';
        $qcC1Desc = \App\Models\Setting::where('key', 'infrastructure_qc_c1_desc')->value('value') ?? 'Checking wood, plywood, hardware.';
        $qcC1Icon = \App\Models\Setting::where('key', 'infrastructure_qc_c1_icon')->value('value') ?? 'ph ph-magnifying-glass';

        $qcC2Title = \App\Models\Setting::where('key', 'infrastructure_qc_c2_title')->value('value') ?? 'In-Process Inspection';
        $qcC2Desc = \App\Models\Setting::where('key', 'infrastructure_qc_c2_desc')->value('value') ?? 'Inspection during production.';
        $qcC2Icon = \App\Models\Setting::where('key', 'infrastructure_qc_c2_icon')->value('value') ?? 'ph ph-wrench';

        $qcC3Title = \App\Models\Setting::where('key', 'infrastructure_qc_c3_title')->value('value') ?? 'Final Inspection';
        $qcC3Desc = \App\Models\Setting::where('key', 'infrastructure_qc_c3_desc')->value('value') ?? '100% inspection before packing.';
        $qcC3Icon = \App\Models\Setting::where('key', 'infrastructure_qc_c3_icon')->value('value') ?? 'ph ph-check-square-offset';

        $qcC4Title = \App\Models\Setting::where('key', 'infrastructure_qc_c4_title')->value('value') ?? 'Pre-Shipment Inspection';
        $qcC4Desc = \App\Models\Setting::where('key', 'infrastructure_qc_c4_desc')->value('value') ?? 'Final export quality verification.';
        $qcC4Icon = \App\Models\Setting::where('key', 'infrastructure_qc_c4_icon')->value('value') ?? 'ph ph-airplane-tilt';
    @endphp
    <section class="section section-quality-control" id="quality-control">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title gs-reveal">{{ $qcTitle }}</h2>
                <p class="section-text gs-reveal">{{ $qcSubtitle }}</p>
            </div>
            
            <div class="qc-split-layout gs-reveal">
                <div class="qc-image-container">
                    <img src="{{ $qcImgUrl }}" alt="{{ $qcTitle }}" class="qc-image">
                </div>
                <div class="qc-content">
                    <div class="qc-badges">
                        @if($qcBadge1) <span class="qc-badge"><i class="ph-fill ph-check-circle"></i> {{ $qcBadge1 }}</span> @endif
                        @if($qcBadge2) <span class="qc-badge"><i class="ph-fill ph-check-circle"></i> {{ $qcBadge2 }}</span> @endif
                        @if($qcBadge3) <span class="qc-badge"><i class="ph-fill ph-check-circle"></i> {{ $qcBadge3 }}</span> @endif
                        @if($qcBadge4) <span class="qc-badge"><i class="ph-fill ph-check-circle"></i> {{ $qcBadge4 }}</span> @endif
                    </div>

                    <div class="qc-grid">
                        <div class="qc-card">
                            <div class="qc-icon"><i class="{{ $qcC1Icon }}"></i></div>
                            <h3>{{ $qcC1Title }}</h3>
                            <p>{{ $qcC1Desc }}</p>
                        </div>
                        <div class="qc-card">
                            <div class="qc-icon"><i class="{{ $qcC2Icon }}"></i></div>
                            <h3>{{ $qcC2Title }}</h3>
                            <p>{{ $qcC2Desc }}</p>
                        </div>
                        <div class="qc-card">
                            <div class="qc-icon"><i class="{{ $qcC3Icon }}"></i></div>
                            <h3>{{ $qcC3Title }}</h3>
                            <p>{{ $qcC3Desc }}</p>
                        </div>
                        <div class="qc-card">
                            <div class="qc-icon"><i class="{{ $qcC4Icon }}"></i></div>
                            <h3>{{ $qcC4Title }}</h3>
                            <p>{{ $qcC4Desc }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Colour Development Lab Section -->
    <section class="section section-colour-lab" id="colour-lab">
        @php
            $labKicker = \App\Models\Setting::where('key', 'infrastructure_lab_kicker')->value('value') ?? 'PRODUCTION & FINISHING CAPABILITIES';
            $labTitle = \App\Models\Setting::where('key', 'infrastructure_lab_title')->value('value') ?? 'Colour Development Lab';
            $labDesc1 = \App\Models\Setting::where('key', 'infrastructure_lab_desc1')->value('value') ?? 'Our in-house colour lab develops and tests stains, sealers, lacquers, and surface finishes to ensure accurate shade matching, consistent quality, and reliable results across every production batch.';
            $labDesc2 = \App\Models\Setting::where('key', 'infrastructure_lab_desc2')->value('value') ?? 'Equipped with state-of-the-art testing equipment, our expert finish specialists formulate custom stains and coatings tailored precisely to client specifications and international quality standards.';

            $labH1Title = \App\Models\Setting::where('key', 'infrastructure_lab_h1_title')->value('value') ?? 'Custom Colour Matching';
            $labH1Desc = \App\Models\Setting::where('key', 'infrastructure_lab_h1_desc')->value('value') ?? 'Finishes developed according to buyer samples and design requirements.';

            $labH2Title = \App\Models\Setting::where('key', 'infrastructure_lab_h2_title')->value('value') ?? 'Controlled Testing';
            $labH2Desc = \App\Models\Setting::where('key', 'infrastructure_lab_h2_desc')->value('value') ?? 'Stains, sealers, and coatings evaluated before production approval.';

            $labH3Title = \App\Models\Setting::where('key', 'infrastructure_lab_h3_title')->value('value') ?? 'Batch Consistency';
            $labH3Desc = \App\Models\Setting::where('key', 'infrastructure_lab_h3_desc')->value('value') ?? 'Approved standards help maintain uniform colour across repeat orders.';

            $labBtnText = \App\Models\Setting::where('key', 'infrastructure_lab_btn_text')->value('value') ?? 'Request Colour Samples';
            $labBtnUrl = \App\Models\Setting::where('key', 'infrastructure_lab_btn_url')->value('value') ?? url('contact');

            // Dynamic Images & Content from Admin Panel (Setting Model)
            $labImg1Val = \App\Models\Setting::where('key', 'infrastructure_lab_img_1')->value('value') ?? \App\Models\Setting::where('key', 'infrastructure_lab_img')->value('value');
            $labImg1Url = $labImg1Val ? Storage::url($labImg1Val) : asset('assets/images/colour_lab.png');

            $labImg2Val = \App\Models\Setting::where('key', 'infrastructure_lab_img_2')->value('value');
            $labImg2Url = $labImg2Val ? Storage::url($labImg2Val) : asset('assets/images/colour_lab_swatches.png');

            $labImg3Val = \App\Models\Setting::where('key', 'infrastructure_lab_img_3')->value('value');
            $labImg3Url = $labImg3Val ? Storage::url($labImg3Val) : asset('assets/images/colour_lab_testing.png');
        @endphp
        <div class="container">
            <div class="colour-lab-wrapper">
                <!-- Left side: 3 Images Grid -->
                <div class="colour-lab-image-box gs-reveal">
                    <div class="colour-lab-images-grid">
                        <div class="lab-main-img-wrapper">
                            <img src="{{ $labImg1Url }}" alt="Colour Development Lab" class="lab-grid-img main-img">
                            <div class="colour-lab-badge">
                                <i class="ph-fill ph-flask"></i>
                                <span>In-House R&D Lab</span>
                            </div>
                        </div>
                        <div class="lab-sub-images">
                            <div class="lab-sub-img-wrapper">
                                <img src="{{ $labImg2Url }}" alt="Custom Colour Swatches" class="lab-grid-img sub-img">
                                <div class="lab-img-caption">Shade Matching</div>
                            </div>
                            <div class="lab-sub-img-wrapper">
                                <img src="{{ $labImg3Url }}" alt="Controlled Quality Testing" class="lab-grid-img sub-img">
                                <div class="lab-img-caption">Quality Testing</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right side: Heading, Paragraphs & Highlights -->
                <div class="colour-lab-content gs-reveal">
                    <div class="colour-lab-text-header">
                        <h5 class="colour-lab-kicker">{{ $labKicker }}</h5>
                        <h2 class="colour-lab-title">{!! $labTitle !!}</h2>

                        <p class="colour-lab-desc">{!! nl2br(e($labDesc1)) !!}</p>
                        @if(!empty($labDesc2))
                            <p class="colour-lab-desc-sub">{!! nl2br(e($labDesc2)) !!}</p>
                        @endif
                    </div>

                    <div class="colour-lab-highlights">
                        <div class="highlight-item">
                            <div class="highlight-icon">
                                <i class="ph-fill ph-palette"></i>
                            </div>
                            <div class="highlight-text">
                                <h4>{!! $labH1Title !!}</h4>
                                <p>{!! $labH1Desc !!}</p>
                            </div>
                        </div>

                        <div class="highlight-item">
                            <div class="highlight-icon">
                                <i class="ph-fill ph-shield-check"></i>
                            </div>
                            <div class="highlight-text">
                                <h4>{!! $labH2Title !!}</h4>
                                <p>{!! $labH2Desc !!}</p>
                            </div>
                        </div>

                        <div class="highlight-item">
                            <div class="highlight-icon">
                                <i class="ph-fill ph-circles-three-plus"></i>
                            </div>
                            <div class="highlight-text">
                                <h4>{!! $labH3Title !!}</h4>
                                <p>{!! $labH3Desc !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="section section-why-choose" id="why-choose">
        @php
            $whyTitle = \App\Models\Setting::where('key', 'infrastructure_whychoose_title')->value('value') ?? 'Why Choose Our Manufacturing Facility';
            $whySubtitle = \App\Models\Setting::where('key', 'infrastructure_whychoose_subtitle')->value('value') ?? 'OUR MANUFACTURING STRENGTHS';

            $cards = [
                1 => [
                    'title' => \App\Models\Setting::where('key', 'infrastructure_whychoose_c1_title')->value('value') ?? 'Advanced Machinery',
                    'desc'  => \App\Models\Setting::where('key', 'infrastructure_whychoose_c1_desc')->value('value') ?? 'Modern equipment for precision manufacturing.',
                    'icon'  => \App\Models\Setting::where('key', 'infrastructure_whychoose_c1_icon')->value('value') ?? 'ph ph-nut',
                ],
                2 => [
                    'title' => \App\Models\Setting::where('key', 'infrastructure_whychoose_c2_title')->value('value') ?? 'Skilled Workforce',
                    'desc'  => \App\Models\Setting::where('key', 'infrastructure_whychoose_c2_desc')->value('value') ?? 'Experienced craftsmen and production specialists.',
                    'icon'  => \App\Models\Setting::where('key', 'infrastructure_whychoose_c2_icon')->value('value') ?? 'ph ph-users-three',
                ],
                3 => [
                    'title' => \App\Models\Setting::where('key', 'infrastructure_whychoose_c3_title')->value('value') ?? 'ERP Integrated Operations',
                    'desc'  => \App\Models\Setting::where('key', 'infrastructure_whychoose_c3_desc')->value('value') ?? 'Complete digital control of production and inventory.',
                    'icon'  => \App\Models\Setting::where('key', 'infrastructure_whychoose_c3_icon')->value('value') ?? 'ph ph-desktop',
                ],
                4 => [
                    'title' => \App\Models\Setting::where('key', 'infrastructure_whychoose_c4_title')->value('value') ?? 'Global Export Standards',
                    'desc'  => \App\Models\Setting::where('key', 'infrastructure_whychoose_c4_desc')->value('value') ?? 'Furniture manufactured according to international quality requirements.',
                    'icon'  => \App\Models\Setting::where('key', 'infrastructure_whychoose_c4_icon')->value('value') ?? 'ph ph-globe-hemisphere-west',
                ],
            ];
        @endphp
        <div class="container">
            <div class="section-header text-center">
                @if(!empty($whySubtitle))
                    <h5 style="color: #b58e45; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">{{ $whySubtitle }}</h5>
                @endif
                <h2 class="section-title gs-reveal">{!! $whyTitle !!}</h2>
            </div>
            
            <div class="why-grid gs-reveal">
                @foreach($cards as $card)
                    @if(!empty($card['title']))
                        <div class="why-card">
                            <i class="{{ $card['icon'] ?: 'ph ph-check-circle' }} why-icon"></i>
                            <h4>{!! $card['title'] !!}</h4>
                            <p>{!! nl2br(e($card['desc'])) !!}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <!-- Material Storage Area Section -->
    <section class="section section-storage" id="storage">
        @php
            $storageTitle = \App\Models\Setting::where('key', 'infrastructure_storage_title')->value('value') ?? 'Material Storage Area';
            $storageText = \App\Models\Setting::where('key', 'infrastructure_storage_text')->value('value') ?? 'Climate-controlled and ERP-integrated warehousing for raw materials and finished goods.';

            $storageImgVal = \App\Models\Setting::where('key', 'infrastructure_storage_image')->value('value');
            $storageImgUrl = $storageImgVal ? Storage::url($storageImgVal) : asset('assets/images/erp_inventory.png');

            $storageAreas = [
                1 => ['title' => \App\Models\Setting::where('key', 'infrastructure_storage_area_1_title')->value('value') ?? 'Solid Wood Storage', 'icon' => \App\Models\Setting::where('key', 'infrastructure_storage_area_1_icon')->value('value') ?? 'ph ph-tree'],
                2 => ['title' => \App\Models\Setting::where('key', 'infrastructure_storage_area_2_title')->value('value') ?? 'MDF Storage', 'icon' => \App\Models\Setting::where('key', 'infrastructure_storage_area_2_icon')->value('value') ?? 'ph ph-squares-four'],
                3 => ['title' => \App\Models\Setting::where('key', 'infrastructure_storage_area_3_title')->value('value') ?? 'Plywood Storage', 'icon' => \App\Models\Setting::where('key', 'infrastructure_storage_area_3_icon')->value('value') ?? 'ph ph-stack'],
                4 => ['title' => \App\Models\Setting::where('key', 'infrastructure_storage_area_4_title')->value('value') ?? 'Hardware Store', 'icon' => \App\Models\Setting::where('key', 'infrastructure_storage_area_4_icon')->value('value') ?? 'ph ph-nut'],
                5 => ['title' => \App\Models\Setting::where('key', 'infrastructure_storage_area_5_title')->value('value') ?? 'Finished Goods', 'icon' => \App\Models\Setting::where('key', 'infrastructure_storage_area_5_icon')->value('value') ?? 'ph ph-armchair'],
            ];

            $benefitsTitle = \App\Models\Setting::where('key', 'infrastructure_storage_benefits_title')->value('value') ?? 'Key Benefits';
            $benefitsList = [
                1 => ['title' => \App\Models\Setting::where('key', 'infrastructure_storage_b1_title')->value('value') ?? 'Organized Inventory', 'desc' => \App\Models\Setting::where('key', 'infrastructure_storage_b1_desc')->value('value') ?? 'Systematic arrangement for easy retrieval and safe storage.'],
                2 => ['title' => \App\Models\Setting::where('key', 'infrastructure_storage_b2_title')->value('value') ?? 'ERP Tracking', 'desc' => \App\Models\Setting::where('key', 'infrastructure_storage_b2_desc')->value('value') ?? 'Real-time digital monitoring of all stock levels.'],
                3 => ['title' => \App\Models\Setting::where('key', 'infrastructure_storage_b3_title')->value('value') ?? 'Fast Production Planning', 'desc' => \App\Models\Setting::where('key', 'infrastructure_storage_b3_desc')->value('value') ?? 'Seamless supply chain management for uninterrupted workflow.'],
            ];
        @endphp
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title gs-reveal">{!! $storageTitle !!}</h2>
                @if(!empty($storageText))
                    <p class="section-text gs-reveal">{!! nl2br(e($storageText)) !!}</p>
                @endif
            </div>

            <div class="storage-layout gs-reveal">
                <div class="storage-areas">
                    @foreach($storageAreas as $area)
                        @if(!empty($area['title']))
                            <div class="storage-card">
                                <i class="{{ $area['icon'] ?: 'ph ph-package' }} storage-icon"></i>
                                <h4>{!! $area['title'] !!}</h4>
                            </div>
                        @endif
                    @endforeach
                </div>
                
                <div class="storage-side-panel">
                    <div class="storage-image-wrapper">
                        <img src="{{ $storageImgUrl }}" alt="Material Storage Inventory" class="storage-image">
                    </div>
                    <div class="storage-benefits">
                        <h3>{!! $benefitsTitle !!}</h3>
                        <ul class="benefits-list">
                            @foreach($benefitsList as $b)
                                @if(!empty($b['title']))
                                    <li>
                                        <div class="benefit-icon"><i class="ph-fill ph-check-circle"></i></div>
                                        <div>
                                            <h4>{!! $b['title'] !!}</h4>
                                            <p>{!! nl2br(e($b['desc'])) !!}</p>
                                        </div>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Solar Power for Sustainable Manufacturing Section -->
    @php
        $solarKicker = \App\Models\Setting::where('key', 'infrastructure_solar_kicker')->value('value') ?? 'GREEN ENERGY & SUSTAINABILITY';
        $solarTitle = \App\Models\Setting::where('key', 'infrastructure_solar_title')->value('value') ?? 'Solar Power for Sustainable Manufacturing';
        $solarDesc = \App\Models\Setting::where('key', 'infrastructure_solar_desc')->value('value') ?? 'As part of our eco-friendly commitment, our facility harnesses clean solar power to drive sustainable manufacturing operations. By integrating high-efficiency solar photovoltaic arrays across our factory rooftops, we significantly reduce carbon emissions, generate clean renewable energy, and power our advanced wood seasoning, kiln drying, and CNC machining infrastructure cleanly.';
        $solarStatVal = \App\Models\Setting::where('key', 'infrastructure_solar_stat_val')->value('value');
        $solarStatLbl = \App\Models\Setting::where('key', 'infrastructure_solar_stat_lbl')->value('value');
        $solarFeatures = json_decode(\App\Models\Setting::where('key', 'infrastructure_solar_features')->value('value') ?? '[]', true) ?: [
            'High-efficiency rooftop solar PV installations powering daily factory operations.',
            'Reduced carbon footprint and net-zero clean energy initiative.',
            'Energy-efficient power distribution for kiln drying & machinery.',
            'Continuous monitoring of solar power generation and grid offset.'
        ];
        $solarImgVal = \App\Models\Setting::where('key', 'infrastructure_solar_image')->value('value');
        $solarImgUrl = $solarImgVal ? Storage::url($solarImgVal) : asset('assets/images/factory_exterior_1781095419430.png');
    @endphp

    <section class="section solar-section" id="solar-power" style="background-color: #f4f0ea; padding: 90px 0;">
        <div class="container">
            <div class="csr-flex-row gs-reveal" style="display: flex; flex-wrap: wrap; gap: 50px; align-items: center;">
                <div class="csr-flex-col-text" style="flex: 1; min-width: 300px;">
                    <span style="display: inline-block; font-size: 13px; font-weight: 600; color: var(--accent-color); text-transform: uppercase; letter-spacing: 2px; margin-bottom: 15px;">{{ $solarKicker }}</span>
                    <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(2rem, 4vw, 2.8rem); color: var(--primary-color); margin-bottom: 20px; line-height: 1.25;">{!! $solarTitle !!}</h2>
                    
                    <p style="color: var(--secondary-color); font-size: 1.05rem; line-height: 1.8; margin-bottom: 30px;">{!! nl2br(e($solarDesc)) !!}</p>
                    
                    @if($solarStatVal && $solarStatLbl)
                    <div style="background: var(--white); padding: 20px 25px; border-radius: 12px; border-left: 4px solid var(--accent-color); box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px; display: inline-block;">
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 2.2rem; color: var(--accent-color); margin: 0; line-height: 1;">{{ $solarStatVal }}</h3>
                        <p style="font-size: 0.95rem; color: var(--primary-color); margin: 5px 0 0; font-weight: 500;">{{ $solarStatLbl }}</p>
                    </div>
                    @endif

                    <ul style="list-style: none; padding-left: 0; color: var(--secondary-color); font-size: 1.05rem; line-height: 1.8;">
                        @foreach($solarFeatures as $feat)
                        <li style="margin-bottom: 14px; display: flex; align-items: flex-start;">
                            <span style="color: var(--accent-color); margin-right: 12px; font-weight: bold;">✓</span> {{ $feat }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                
                <div class="csr-flex-col-img" style="flex: 1; min-width: 300px; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 45px rgba(0,0,0,0.12); background: #fff;">
                    <img src="{{ $solarImgUrl }}" alt="{{ $solarTitle }}" style="width: 100%; height: auto; display: block; border-radius: 16px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="section section-cta" id="cta">
        <div class="container">
            <div class="cta-box gs-reveal">
                <h2>Looking for a Reliable Furniture Manufacturing Partner?</h2>
                <p>From custom furniture manufacturing to large-scale hospitality and commercial projects, our advanced machinery and ERP-driven production system ensure quality, consistency, and on-time delivery.</p>
                <div class="cta-buttons">
                    <a href="{{ url('contact') }}" class="btn btn-primary">Request a Quote</a>
                    <a href="{{ url('contact') }}" class="btn btn-outline">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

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
                    <li><a href="{{ url('/') }}">Infrastructure</a></li>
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

    <!-- Custom Scripts for Infrastructure -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            gsap.registerPlugin(ScrollTrigger);
            
            const stats = document.querySelectorAll('.stat-number');
            stats.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-target'));
                const suffix = target >= 1000 ? '+' : '+';
                
                ScrollTrigger.create({
                    trigger: ".section-stats",
                    start: "top 80%",
                    onEnter: () => {
                        let obj = { val: 0 };
                        gsap.to(obj, {
                            val: target,
                            duration: 2.5,
                            ease: "power2.out",
                            onUpdate: function() {
                                stat.innerText = Math.ceil(obj.val).toLocaleString() + suffix;
                            }
                        });
                    },
                    once: true
                });
            });
        });
    </script>

    <!-- Navigation Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const unitSlugs = {
                'The Grand Atelier - Florence': 'grand-atelier',
                'Precision Workshops': 'precision-workshops',
                'Advanced Assembly Plant': 'advanced-assembly',
                'Artisan Carving Center': 'artisan-carving',
                'Finishing & Coating Facility': 'finishing-coating',
                'Raw Material Processing': 'raw-material',
                'Quality Control Labs': 'quality-control',
                'Global Logistics Hub': 'logistics-hub'
            };

            document.querySelectorAll('.factory-card').forEach(card => {
                card.addEventListener('click', function() {
                    const title = this.querySelector('h3').innerText;
                    const slug = unitSlugs[title];
                    if (slug) {
                        window.location.href = 'unit-details.html?unit=' + slug;
                    }
                });
            });
        });
    </script>
</body>
</html>




