<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Guide | Heritage Furniture</title>
    <meta name="description" content="Learn how to care for your Heritage Furniture pieces, including wood, leather, fabric, and metal maintenance tips.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        .hero-privacy {
            height: 40vh;
            min-height: 300px;
            background-color: var(--bg-color);
            background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/images/materials_showcase_1780638772853.png');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 80px;
        }
        .hero-privacy-content {
            text-align: center;
            color: var(--white);
            padding: 0 20px;
        }
        .hero-privacy-title {
            font-family: var(--font-heading);
            font-size: 48px;
            margin-bottom: 10px;
            color: var(--white);
        }
        .privacy-content {
            padding: 80px 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        .privacy-content h2 {
            font-family: var(--font-heading);
            color: var(--primary-color);
            margin: 40px 0 20px;
            font-size: 28px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            padding-bottom: 10px;
        }
        .privacy-content p {
            color: var(--text-color);
            line-height: 1.8;
            margin-bottom: 20px;
            font-size: 16px;
        }
        .privacy-content ul {
            color: var(--text-color);
            line-height: 1.8;
            margin-bottom: 20px;
            padding-left: 20px;
        }
        .privacy-content li {
            margin-bottom: 10px;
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

    <!-- Hero Section -->
    <section class="hero-privacy">
        <div class="hero-privacy-content gs-reveal">
            <h1 class="hero-privacy-title">Care Guide</h1>
            <p>Preserving the beauty and longevity of your Heritage Furniture.</p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="privacy-content gs-reveal">
        <p>Your Heritage Furniture is crafted using the finest materials and traditional artisan techniques. With the right care and attention, our pieces are designed to become treasured heirlooms that last for generations. Please follow these guidelines to maintain the pristine condition of your furniture.</p>

        <h2>Wood Furniture Care</h2>
        <p>Our solid wood and veneer pieces are finished to highlight their natural grain while offering protection against everyday use.</p>
        <ul>
            <li><strong>Dusting:</strong> Dust frequently using a clean, dry, lint-free cloth. Wipe in the direction of the wood grain.</li>
            <li><strong>Cleaning:</strong> Use a slightly damp cloth to wipe away spills immediately. Dry the surface thoroughly. Do not use abrasive cleaners or silicone-based polishes, as they can damage the protective finish.</li>
            <li><strong>Environment:</strong> Keep wood furniture away from direct sunlight, heating vents, and fireplaces. Extreme fluctuations in humidity and temperature can cause wood to warp or crack.</li>
            <li><strong>Protection:</strong> Always use coasters under glasses, mugs, and hot dishes. Place felt pads under lamps and decorative items to prevent scratching.</li>
        </ul>

        <h2>Upholstery & Fabric Care</h2>
        <p>We source premium textiles that combine luxurious texture with durability.</p>
        <ul>
            <li><strong>Vacuuming:</strong> Vacuum weekly using an upholstery attachment to remove loose dust and prevent it from settling into the fibers.</li>
            <li><strong>Spills:</strong> Blot liquid spills immediately with a clean, dry, absorbent cloth. Never rub, as this will push the liquid deeper into the fabric.</li>
            <li><strong>Cleaning:</strong> For deep stains, we strongly recommend hiring a professional upholstery cleaning service. Do not remove cushion covers for machine washing unless explicitly labeled as machine washable.</li>
            <li><strong>Fading:</strong> Rotate cushions regularly for even wear and keep fabrics out of prolonged direct sunlight to prevent premature fading.</li>
        </ul>

        <h2>Leather Care</h2>
        <p>Our full-grain and top-grain leathers develop a beautiful, unique patina over time.</p>
        <ul>
            <li><strong>Dusting:</strong> Wipe weekly with a soft, dry cloth.</li>
            <li><strong>Conditioning:</strong> Treat your leather furniture with a high-quality leather conditioner every 6 to 12 months to prevent it from drying out and cracking.</li>
            <li><strong>Spills:</strong> Blot spills quickly with a dry cloth. For stubborn spots, use a cloth lightly dampened with distilled water. Avoid saddle soap or harsh chemicals.</li>
            <li><strong>Environment:</strong> Leather is sensitive to heat. Place leather pieces at least 60 cm (2 feet) away from radiators and other heat sources.</li>
        </ul>

        <h2>Metal & Brass Care</h2>
        <p>Our brass, stainless steel, and iron accents add structural integrity and elegance to our designs.</p>
        <ul>
            <li><strong>Cleaning:</strong> Dust with a soft, dry cloth. Fingerprints and smudges can be removed using a slightly damp cloth, followed immediately by a dry one.</li>
            <li><strong>Polishing:</strong> For unlacquered brass, use a specialized brass polish when tarnishing occurs. For lacquered metals, polishing is not required and may damage the protective coating.</li>
            <li><strong>Chemicals:</strong> Avoid all acidic or abrasive cleaners, including glass cleaners, which can strip away protective finishes and cause permanent discoloration.</li>
        </ul>
    </div>

    <!-- Hero Section -->
    <section class="hero-privacy">
        <div class="hero-privacy-content gs-reveal">
            <h1 class="hero-privacy-title">Care Guide</h1>
            <p>Preserving the beauty and longevity of your Heritage Furniture.</p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="privacy-content gs-reveal">
        <p>Your Heritage Furniture is crafted using the finest materials and traditional artisan techniques. With the right care and attention, our pieces are designed to become treasured heirlooms that last for generations. Please follow these guidelines to maintain the pristine condition of your furniture.</p>

        <h2>Wood Furniture Care</h2>
        <p>Our solid wood and veneer pieces are finished to highlight their natural grain while offering protection against everyday use.</p>
        <ul>
            <li><strong>Dusting:</strong> Dust frequently using a clean, dry, lint-free cloth. Wipe in the direction of the wood grain.</li>
            <li><strong>Cleaning:</strong> Use a slightly damp cloth to wipe away spills immediately. Dry the surface thoroughly. Do not use abrasive cleaners or silicone-based polishes, as they can damage the protective finish.</li>
            <li><strong>Environment:</strong> Keep wood furniture away from direct sunlight, heating vents, and fireplaces. Extreme fluctuations in humidity and temperature can cause wood to warp or crack.</li>
            <li><strong>Protection:</strong> Always use coasters under glasses, mugs, and hot dishes. Place felt pads under lamps and decorative items to prevent scratching.</li>
        </ul>

        <h2>Upholstery & Fabric Care</h2>
        <p>We source premium textiles that combine luxurious texture with durability.</p>
        <ul>
            <li><strong>Vacuuming:</strong> Vacuum weekly using an upholstery attachment to remove loose dust and prevent it from settling into the fibers.</li>
            <li><strong>Spills:</strong> Blot liquid spills immediately with a clean, dry, absorbent cloth. Never rub, as this will push the liquid deeper into the fabric.</li>
            <li><strong>Cleaning:</strong> For deep stains, we strongly recommend hiring a professional upholstery cleaning service. Do not remove cushion covers for machine washing unless explicitly labeled as machine washable.</li>
            <li><strong>Fading:</strong> Rotate cushions regularly for even wear and keep fabrics out of prolonged direct sunlight to prevent premature fading.</li>
        </ul>

        <h2>Leather Care</h2>
        <p>Our full-grain and top-grain leathers develop a beautiful, unique patina over time.</p>
        <ul>
            <li><strong>Dusting:</strong> Wipe weekly with a soft, dry cloth.</li>
            <li><strong>Conditioning:</strong> Treat your leather furniture with a high-quality leather conditioner every 6 to 12 months to prevent it from drying out and cracking.</li>
            <li><strong>Spills:</strong> Blot spills quickly with a dry cloth. For stubborn spots, use a cloth lightly dampened with distilled water. Avoid saddle soap or harsh chemicals.</li>
            <li><strong>Environment:</strong> Leather is sensitive to heat. Place leather pieces at least 60 cm (2 feet) away from radiators and other heat sources.</li>
        </ul>

        <h2>Metal & Brass Care</h2>
        <p>Our brass, stainless steel, and iron accents add structural integrity and elegance to our designs.</p>
        <ul>
            <li><strong>Cleaning:</strong> Dust with a soft, dry cloth. Fingerprints and smudges can be removed using a slightly damp cloth, followed immediately by a dry one.</li>
            <li><strong>Polishing:</strong> For unlacquered brass, use a specialized brass polish when tarnishing occurs. For lacquered metals, polishing is not required and may damage the protective coating.</li>
            <li><strong>Chemicals:</strong> Avoid all acidic or abrasive cleaners, including glass cleaners, which can strip away protective finishes and cause permanent discoloration.</li>
        </ul>

        <h2>Outdoor Furniture Care</h2>
        <p>Our outdoor collections are built with weather-resistant teak and performance fabrics.</p>
        <ul>
            <li><strong>Teak Wood:</strong> Untreated teak will naturally weather to a beautiful silvery-gray over time. To maintain its original golden honey color, apply a teak protector at the start of each season.</li>
            <li><strong>Covers:</strong> We recommend using high-quality protective covers when the furniture is not in use for extended periods.</li>
        </ul>

        <p style="margin-top: 60px;"><em>If you require specific advice or maintenance services for a bespoke piece, please reach out to our concierge team at <a href="mailto:concierge@heritagefurniture.com" style="color: var(--accent-color);">concierge@heritagefurniture.com</a>.</em></p>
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
