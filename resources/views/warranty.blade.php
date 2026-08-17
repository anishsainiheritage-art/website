<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warranty | Heritage Furniture</title>
    <meta name="description" content="Heritage Furniture Warranty Policy. Learn about our coverage for manufacturing defects and natural material variations.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        .hero-warranty {
            height: 40vh;
            min-height: 300px;
            background-color: var(--bg-color);
            background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/images/gallery_factory_wood.png');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 80px;
        }
        .hero-warranty-content {
            text-align: center;
            color: var(--white);
            padding: 0 20px;
        }
        .hero-warranty-title {
            font-family: var(--font-heading);
            font-size: 48px;
            margin-bottom: 10px;
            color: var(--white);
        }
        .warranty-content {
            padding: 80px 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        .warranty-content h2 {
            font-family: var(--font-heading);
            color: var(--primary-color);
            margin: 50px 0 20px;
            font-size: 32px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            padding-bottom: 10px;
        }
        .warranty-content h2:first-child {
            margin-top: 0;
        }
        .warranty-content h3 {
            font-family: var(--font-heading);
            color: var(--primary-color);
            margin: 30px 0 15px;
            font-size: 24px;
        }
        .warranty-content p {
            color: var(--text-color);
            line-height: 1.8;
            margin-bottom: 20px;
            font-size: 16px;
        }
        .warranty-content ul {
            color: var(--text-color);
            line-height: 1.8;
            margin-bottom: 20px;
            padding-left: 20px;
        }
        .warranty-content li {
            margin-bottom: 10px;
        }
        .assistance-box {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
            margin-top: 50px;
            border-left: 4px solid var(--accent-color);
        }
        .assistance-box h3 {
            margin-top: 0;
        }
        .assistance-box p {
            margin-bottom: 8px;
        }
        .assistance-box p:last-child {
            margin-bottom: 0;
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
    <section class="hero-warranty">
        <div class="hero-warranty-content gs-reveal">
            <h1 class="hero-warranty-title">Warranty Policy</h1>
            <p>Heritage Furniture Warranty</p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="warranty-content gs-reveal">
        
        <p>At Heritage, we are dedicated to delivering high-quality furniture crafted with precision, durability, and attention to detail. We stand behind the quality of our products and strive to ensure customer satisfaction through our warranty policy.</p>

        <h2>Warranty Coverage</h2>
        <p>Heritage warrants that its furniture products are free from manufacturing defects in materials and workmanship under normal residential and commercial use.</p>
        <p>This warranty covers:</p>
        <ul>
            <li>Manufacturing defects in workmanship</li>
            <li>Structural defects in furniture frames</li>
            <li>Defects in materials used during production</li>
            <li>Faults that affect the functionality of the product under normal use</li>
        </ul>

        <h2>Warranty Period</h2>
        <p>The warranty period begins from the date of delivery and may vary depending on the product category.</p>

        <h3>Furniture Products</h3>
        <p>Standard Furniture Warranty: Up to 12 Months from the date of delivery</p>

        <h3>Custom Orders</h3>
        <p>Warranty coverage for custom-made products will be specified in the order agreement.</p>

        <h2>What Is Covered</h2>
        <p>Examples of issues covered under warranty may include:</p>
        <ul>
            <li>Structural frame defects</li>
            <li>Manufacturing-related joint failures</li>
            <li>Hardware defects under normal usage</li>
            <li>Workmanship defects identified during the warranty period</li>
        </ul>
        <p>All warranty claims are subject to inspection and approval by Heritage.</p>

        <h2>What Is Not Covered</h2>
        <p>This warranty does not cover:</p>
        <ul>
            <li>Normal wear and tear</li>
            <li>Scratches, dents, stains, or accidental damage</li>
            <li>Damage caused by misuse, abuse, negligence, or improper maintenance</li>
            <li>Exposure to excessive moisture, sunlight, heat, or environmental conditions</li>
            <li>Damage resulting from improper storage, handling, or transportation after delivery</li>
            <li>Natural variations in wood grain, texture, color, knots, or other characteristics of natural materials</li>
            <li>Modifications, repairs, or alterations performed by unauthorized parties</li>
        </ul>

        <h2>Natural Material Variations</h2>
        <p>Many Heritage products are crafted using natural wood and materials. Variations in:</p>
        <ul>
            <li>Grain patterns</li>
            <li>Color tones</li>
            <li>Texture</li>
            <li>Natural markings</li>
        </ul>
        <p>are considered natural characteristics and are not regarded as manufacturing defects.</p>

        <h2>Warranty Claim Process</h2>
        <p>If you believe your product has a warranty-related issue, please follow these steps:</p>

        <h3>Step 1</h3>
        <p>Contact our customer support team within the warranty period.</p>

        <h3>Step 2</h3>
        <p>Provide:</p>
        <ul>
            <li>Order number</li>
            <li>Product details</li>
            <li>Description of the issue</li>
            <li>Clear photographs showing the defect</li>
        </ul>

        <h3>Step 3</h3>
        <p>Our quality assurance team will review the claim and may request additional information if necessary.</p>

        <h3>Step 4</h3>
        <p>After inspection and approval, Heritage may, at its discretion:</p>
        <ul>
            <li>Repair the product</li>
            <li>Replace the defective component</li>
            <li>Replace the product</li>
            <li>Offer an appropriate solution based on the nature of the issue</li>
        </ul>

        <h2>Limitation of Liability</h2>
        <p>Heritage's responsibility under this warranty is limited to the repair, replacement, or resolution of verified manufacturing defects. The company shall not be liable for indirect, incidental, or consequential damages arising from the use of its products.</p>

        <h2>Product Care Recommendations</h2>
        <p>To maximize the lifespan of your furniture:</p>
        <ul>
            <li>Clean surfaces regularly using a soft, dry cloth.</li>
            <li>Avoid direct exposure to sunlight and moisture.</li>
            <li>Use protective pads under heavy objects.</li>
            <li>Follow the care instructions provided with the product.</li>
        </ul>

        </ul>
    </div>

    <!-- Hero Section -->
    <section class="hero-warranty">
        <div class="hero-warranty-content gs-reveal">
            <h1 class="hero-warranty-title">Warranty Policy</h1>
            <p>Heritage Furniture Warranty</p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="warranty-content gs-reveal">
        
        <p>At Heritage, we are dedicated to delivering high-quality furniture crafted with precision, durability, and attention to detail. We stand behind the quality of our products and strive to ensure customer satisfaction through our warranty policy.</p>

        <h2>Warranty Coverage</h2>
        <p>Heritage warrants that its furniture products are free from manufacturing defects in materials and workmanship under normal residential and commercial use.</p>
        <p>This warranty covers:</p>
        <ul>
            <li>Manufacturing defects in workmanship</li>
            <li>Structural defects in furniture frames</li>
            <li>Defects in materials used during production</li>
            <li>Faults that affect the functionality of the product under normal use</li>
        </ul>

        <h2>Warranty Period</h2>
        <p>The warranty period begins from the date of delivery and may vary depending on the product category.</p>

        <h3>Furniture Products</h3>
        <p>Standard Furniture Warranty: Up to 12 Months from the date of delivery</p>

        <h3>Custom Orders</h3>
        <p>Warranty coverage for custom-made products will be specified in the order agreement.</p>

        <h2>What Is Covered</h2>
        <p>Examples of issues covered under warranty may include:</p>
        <ul>
            <li>Structural frame defects</li>
            <li>Manufacturing-related joint failures</li>
            <li>Hardware defects under normal usage</li>
            <li>Workmanship defects identified during the warranty period</li>
        </ul>
        <p>All warranty claims are subject to inspection and approval by Heritage.</p>

        <h2>What Is Not Covered</h2>
        <p>This warranty does not cover:</p>
        <ul>
            <li>Normal wear and tear</li>
            <li>Scratches, dents, stains, or accidental damage</li>
            <li>Damage caused by misuse, abuse, negligence, or improper maintenance</li>
            <li>Exposure to excessive moisture, sunlight, heat, or environmental conditions</li>
            <li>Damage resulting from improper storage, handling, or transportation after delivery</li>
            <li>Natural variations in wood grain, texture, color, knots, or other characteristics of natural materials</li>
            <li>Modifications, repairs, or alterations performed by unauthorized parties</li>
        </ul>

        <h2>Natural Material Variations</h2>
        <p>Many Heritage products are crafted using natural wood and materials. Variations in:</p>
        <ul>
            <li>Grain patterns</li>
            <li>Color tones</li>
            <li>Texture</li>
            <li>Natural markings</li>
        </ul>
        <p>are considered natural characteristics and are not regarded as manufacturing defects.</p>

        <h2>Warranty Claim Process</h2>
        <p>If you believe your product has a warranty-related issue, please follow these steps:</p>

        <h3>Step 1</h3>
        <p>Contact our customer support team within the warranty period.</p>

        <h3>Step 2</h3>
        <p>Provide:</p>
        <ul>
            <li>Order number</li>
            <li>Product details</li>
            <li>Description of the issue</li>
            <li>Clear photographs showing the defect</li>
        </ul>

        <h3>Step 3</h3>
        <p>Our quality assurance team will review the claim and may request additional information if necessary.</p>

        <h3>Step 4</h3>
        <p>After inspection and approval, Heritage may, at its discretion:</p>
        <ul>
            <li>Repair the product</li>
            <li>Replace the defective component</li>
            <li>Replace the product</li>
            <li>Offer an appropriate solution based on the nature of the issue</li>
        </ul>

        <h2>Limitation of Liability</h2>
        <p>Heritage's responsibility under this warranty is limited to the repair, replacement, or resolution of verified manufacturing defects. The company shall not be liable for indirect, incidental, or consequential damages arising from the use of its products.</p>

        <h2>Product Care Recommendations</h2>
        <p>To maximize the lifespan of your furniture:</p>
        <ul>
            <li>Clean surfaces regularly using a soft, dry cloth.</li>
            <li>Avoid direct exposure to sunlight and moisture.</li>
            <li>Use protective pads under heavy objects.</li>
            <li>Follow the care instructions provided with the product.</li>
        </ul>

        <div class="assistance-box">
            <h3>Contact Us</h3>
            <p>For warranty-related questions or claims, please contact our support team:</p>
            <p style="margin-top: 15px; font-weight: 600;">Heritage</p>
            <p><strong>Email:</strong> <a href="mailto:info@heritage.com" style="color: var(--primary-color);">info@heritage.com</a></p>
            <p><strong>Business Hours:</strong> Monday – Saturday, 9:00 AM – 6:00 PM</p>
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
