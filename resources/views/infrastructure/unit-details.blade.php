<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unit Details | Heritage Infrastructure</title>
    <meta name="description" content="In-depth details and galleries for all Heritage Furniture manufacturing units.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap"
        rel="stylesheet">

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/infrastructure.css') }}">

    <style>
        body {
            background-color: var(--bg-color);
        }

        .page-header {
            padding-top: 150px;
            padding-bottom: 50px;
            text-align: center;
            background-color: #fff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            color: #222;
            margin-bottom: 16px;
        }

        .unit-layout {
            display: flex;
            flex-direction: column;
            gap: 40px;
            padding: 60px 0;
        }

        @media (min-width: 992px) {
            .unit-layout {
                flex-direction: row;
            }
        }

        /* Sidebar */
        .unit-sidebar {
            flex: 0 0 300px;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            align-self: flex-start;
            position: sticky;
            top: 100px;
        }

        .unit-sidebar h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            margin-bottom: 20px;
            color: #222;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .unit-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .unit-nav li {
            margin-bottom: 10px;
        }

        .unit-nav a {
            display: block;
            padding: 12px 15px;
            color: #555;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-weight: 500;
            cursor: pointer;
        }

        .unit-nav a:hover,
        .unit-nav a.active {
            background-color: #f9f9f9;
            color: #c9a063;
            padding-left: 20px;
        }

        /* Main Content */
        .unit-content {
            flex: 1;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .unit-header {
            margin-bottom: 40px;
        }

        .unit-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: #222;
            margin-bottom: 20px;
        }

        .unit-header p {
            font-size: 16px;
            color: #555;
            line-height: 1.8;
        }

        /* Gallery Grid for 10 photos */
        .unit-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            opacity: 1;
            transition: opacity 0.4s ease;
        }

        .unit-gallery.fade-out {
            opacity: 0;
        }

        .gallery-item {
            position: relative;
            padding-top: 100%;
            /* 1:1 Aspect ratio */
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            cursor: pointer;
        }

        /* Make the first two items span wider to break the monotony */
        .gallery-item:nth-child(1),
        .gallery-item:nth-child(6) {
            grid-column: span 2;
            padding-top: 48%;
            /* 2:1 Aspect ratio approx */
        }

        .gallery-item img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        /* Lightbox Modal */
        .lightbox {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(5px);
            align-items: center;
            justify-content: center;
        }

        .lightbox.show {
            display: flex;
        }

        .lightbox img {
            max-width: 90%;
            max-height: 90vh;
            border-radius: 4px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        }

        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: #fff;
            font-size: 40px;
            font-weight: 300;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .lightbox-close:hover {
            color: #c9a063;
        }

        /* Force header to behave like .scrolled always on this page */
        #header {
            background-color: var(--bg-color) !important;
            padding: 16px 0 !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
        }

        #header .logo a,
        #header .nav-list a,
        #header .search-btn {
            color: var(--primary-color) !important;
        }

        /* Keep active link color */
        #header .nav-list a[href="{{ url('/') }}"] {
            color: var(--accent-color) !important;
        }

        #header .btn-outline {
            border-color: var(--primary-color) !important;
            color: var(--primary-color) !important;
        }

        #header .btn-outline:hover {
            background-color: var(--primary-color) !important;
            color: var(--white) !important;
        }

        #header .mobile-toggle span {
            background-color: var(--primary-color) !important;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="header scrolled" id="header"
        style="background-color: var(--bg-color); box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); padding: 16px 0;">
        <div class="container header-inner">
            <div class="logo">
                <a href="{{ url('/') }}"><img src="{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}" alt="Heritage Logo"
                        style="height: 45px; width: auto; vertical-align: middle;"></a>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title gs-reveal">Unit Details & Galleries</h1>
            <p class="section-text gs-reveal" style="max-width: 600px; margin: 0 auto;">Take an immersive visual tour
                across our 8 highly specialized global facilities. Explore 10 detailed photographs for each unit.</p>
        </div>
    </section>

    <!-- Content Area -->
    <section class="section" style="padding-top: 0;">
        <div class="container">
            <div class="unit-layout">

                <!-- Sidebar Navigation -->
                <aside class="unit-sidebar gs-reveal">
                    <h3>Facilities</h3>
                    <ul class="unit-nav" id="unit-nav">
                        <li><a data-unit="grand-atelier" class="active">The Grand Atelier - Florence</a></li>
                        <li><a data-unit="precision-workshops">Precision Workshops</a></li>
                        <li><a data-unit="advanced-assembly">Advanced Assembly Plant</a></li>
                        <li><a data-unit="artisan-carving">Artisan Carving Center</a></li>
                        <li><a data-unit="finishing-coating">Finishing & Coating</a></li>
                        <li><a data-unit="raw-material">Raw Material Processing</a></li>
                        <li><a data-unit="quality-control">Quality Control Labs</a></li>
                        <li><a data-unit="logistics-hub">Global Logistics Hub</a></li>
                    </ul>
                </aside>

                <!-- Main Content -->
                <main class="unit-content gs-reveal">
                    <div class="unit-header">
                        <h2 id="display-title">The Grand Atelier - Florence</h2>
                        <p id="display-desc">Our primary facility spans over 150,000 sq ft, surrounded by nature. It's
                            designed to be eco-friendly, running on 80% renewable energy while housing our master
                            carvers and assembly lines.</p>
                    </div>

                    <div class="unit-gallery" id="display-gallery">
                        <!-- 10 images will be injected here -->
                    </div>
                </main>

            </div>
        </div>
    </section>

    <!-- Lightbox Modal for Full Image View -->
    <div id="lightbox" class="lightbox">
        <span class="lightbox-close">&times;</span>
        <img id="lightbox-img" src="" alt="Full Screen View">
    </div>

    <footer class="footer">
        <div class="container footer-inner">
            <div class="footer-col brand-col">
                <a href="{{ url('/') }}" class="footer-logo"><img src="{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}"
                        alt="Heritage Logo" style="height: 45px; width: auto; vertical-align: middle;"></a>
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
                <a href="#" aria-label="Instagram"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg></a>
                <a href="#" aria-label="Twitter"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                        </path>
                    </svg></a>
                <a href="#" aria-label="LinkedIn"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect x="2" y="9" width="4" height="12"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                    </svg></a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // Available images to cycle through
            const pool = [
                '../assets/images/factory_exterior_1781095419430.png',
                '../assets/images/factory_interior_1781095431723.png',
                '../assets/images/gallery_factory_assembly.png',
                '../assets/images/gallery_factory_artisan.png',
                '../assets/images/gallery_factory_finishing.png',
                '../assets/images/materials_showcase_1780638772853.png',
                '../assets/images/cnc_router_machine.png',
                '../assets/images/edge_banding_machine.png',
                '../assets/images/multi_boring_machine.png',
                '../assets/images/spindle_moulder.png',
                '../assets/images/thickness_planer.png',
                '../assets/images/spray_paint_booth.png',
                '../assets/images/wide_belt_sander.png',
                '../assets/images/panel_saw_machine.png',
                '../assets/images/erp_quality.png',
                '../assets/images/erp_tracking.png',
                '../assets/images/erp_inventory.png',
                '../assets/images/erp_delivery.png',
                '../assets/images/erp_order.png',
                '../assets/images/erp_planning.png'
            ];

            // Helper to generate 10 unique-ish photos for a unit based on an offset
            function getPhotos(offset) {
                let photos = [];
                for (let i = 0; i < 10; i++) {
                    photos.push(pool[(offset + i * 2) % pool.length]);
                }
                return photos;
            }

            const unitData = {
                'grand-atelier': {
                    title: 'The Grand Atelier - Florence',
                    desc: "Our primary facility spans over 150,000 sq ft, surrounded by nature. It's designed to be eco-friendly, running on 80% renewable energy while housing our master carvers and assembly lines. The open-plan architecture promotes collaboration among artisans.",
                    photos: getPhotos(0)
                },
                'precision-workshops': {
                    title: 'Precision Workshops',
                    desc: "Inside our workshops, traditional hand-craftsmanship occurs seamlessly alongside cutting-edge CNC routing and precision joinery machinery, ensuring perfection in every cut. This hybrid approach guarantees both soul and structural integrity.",
                    photos: getPhotos(2)
                },
                'advanced-assembly': {
                    title: 'Advanced Assembly Plant',
                    desc: "Where individual handcrafted components are meticulously assembled. We utilize structural adhesives and traditional joinery techniques to guarantee lifelong durability. Our assembly lines are optimized for complex, bespoke furniture pieces.",
                    photos: getPhotos(4)
                },
                'artisan-carving': {
                    title: 'Artisan Carving Center',
                    desc: "A specialized space dedicated to intricate wood carving and detailing. Our master artisans breathe life into solid wood, creating the signature Heritage motifs that adorn our most exclusive luxury collections.",
                    photos: getPhotos(6)
                },
                'finishing-coating': {
                    title: 'Finishing & Coating Facility',
                    desc: "Featuring dust-free, climate-controlled spray booths and curing ovens. Every piece receives multi-layered protective coatings for a flawless, enduring finish. We utilize advanced eco-friendly lacquers that enhance the natural grain.",
                    photos: getPhotos(8)
                },
                'raw-material': {
                    title: 'Raw Material Processing',
                    desc: "The starting point of our journey. Here, responsibly sourced timber is inspected, kiln-dried, and milled to exact specifications before entering the production line. Moisture content is strictly monitored to prevent future warping.",
                    photos: getPhotos(10)
                },
                'quality-control': {
                    title: 'Quality Control Labs',
                    desc: "Rigorous testing and inspection happen here. We conduct moisture checks, dimension verifications, and stress tests to ensure our high standards are met before any piece receives the Heritage hallmark.",
                    photos: getPhotos(12)
                },
                'logistics-hub': {
                    title: 'Global Logistics Hub',
                    desc: "Our centralized distribution center, fully integrated with our ERP system, manages safe packaging and coordinates white-glove delivery to destinations worldwide, ensuring your luxury piece arrives in pristine condition.",
                    photos: getPhotos(14)
                }
            };

            const navLinks = document.querySelectorAll('#unit-nav a');
            const displayTitle = document.getElementById('display-title');
            const displayDesc = document.getElementById('display-desc');
            const displayGallery = document.getElementById('display-gallery');

            // Lightbox functionality
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxClose = document.querySelector('.lightbox-close');

            function openLightbox(src) {
                lightboxImg.src = src;
                lightbox.classList.add('show');
            }

            lightboxClose.addEventListener('click', () => {
                lightbox.classList.remove('show');
            });
            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox) lightbox.classList.remove('show');
            });

            // Function to render the unit
            function renderUnit(unitId) {
                const data = unitData[unitId];
                if (!data) return;

                // Update active state
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('data-unit') === unitId) {
                        link.classList.add('active');
                    }
                });

                // Fade out gallery
                displayGallery.classList.add('fade-out');

                setTimeout(() => {
                    displayTitle.innerText = data.title;
                    displayDesc.innerText = data.desc;

                    displayGallery.innerHTML = '';

                    data.photos.forEach(src => {
                        const item = document.createElement('div');
                        item.className = 'gallery-item';
                        item.innerHTML = `<img src="${src}" alt="${data.title}" loading="lazy">`;

                        item.addEventListener('click', () => openLightbox(src));

                        displayGallery.appendChild(item);
                    });

                    // Fade in
                    displayGallery.classList.remove('fade-out');
                }, 300); // match transition time
            }

            // Bind clicks
            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    renderUnit(link.getAttribute('data-unit'));
                });
            });

            // Check URL parameters for direct linking
            const urlParams = new URLSearchParams(window.location.search);
            const unitParam = urlParams.get('unit');
            if (unitParam && unitData[unitParam]) {
                renderUnit(unitParam);
            } else {
                // Initialize with first unit
                renderUnit('grand-atelier');
            }
        });
    </script>
</body>

</html>