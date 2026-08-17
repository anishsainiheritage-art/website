<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers | Heritage Furniture</title>
    <meta name="description" content="Join the Heritage Furniture team. Explore our current job openings and become part of a legacy of craftsmanship and excellence.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        .hero-careers {
            height: 60vh;
            min-height: 400px;
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 80px;
        }
        .hero-careers::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }
        .hero-careers-content {
            position: relative;
            text-align: center;
            color: var(--white);
            max-width: 800px;
            padding: 0 20px;
        }
        .hero-careers-title {
            font-family: var(--font-heading);
            font-size: 56px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent-color);
        }
        .hero-careers-subtitle {
            font-size: 20px;
            font-weight: 300;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }
        .benefit-card {
            background: #fff;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            text-align: center;
            transition: var(--transition-smooth);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-color: var(--accent-color);
        }
        .benefit-icon {
            font-size: 40px;
            margin-bottom: 20px;
        }
        .benefit-card h3 {
            font-family: var(--font-heading);
            font-size: 24px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        .benefit-card p {
            color: var(--secondary-color);
            line-height: 1.6;
        }

        .jobs-section {
            background-color: #f4f0ea;
        }
        .jobs-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 40px;
        }
        .job-card {
            background: #fff;
            padding: 30px 40px;
            border-radius: 4px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
            border-left: 4px solid transparent;
            transition: var(--transition-smooth);
        }
        @media (min-width: 768px) {
            .job-card {
                flex-direction: row;
                align-items: center;
            }
        }
        .job-card:hover {
            border-left-color: var(--accent-color);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .job-info h3 {
            font-family: var(--font-heading);
            font-size: 22px;
            color: var(--primary-color);
            margin-bottom: 8px;
        }
        .job-meta {
            font-size: 14px;
            color: var(--secondary-color);
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }
        @media (min-width: 768px) {
            .job-meta {
                margin-bottom: 0;
            }
        }
        .job-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-apply {
            padding: 10px 25px;
            font-size: 14px;
        }

        .apply-cta {
            text-align: center;
            max-width: 600px;
            margin: 60px auto 0;
            padding: 40px;
            background: #fff;
            border-radius: 4px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .apply-cta h3 {
            font-family: var(--font-heading);
            font-size: 28px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        .apply-cta p {
            color: var(--secondary-color);
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .apply-cta a {
            color: var(--accent-color);
            font-weight: 500;
            text-decoration: underline;
        }

        .modal {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            background-color: rgba(0,0,0,0.8); 
            backdrop-filter: blur(5px);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
        }
        .modal-content {
            background-color: var(--white);
            margin: auto;
            width: 90%;
            max-width: 600px;
            padding: 40px;
            border-radius: 8px;
            position: relative;
            transform: translateY(-20px);
            transition: transform 0.3s ease;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal.show .modal-content {
            transform: translateY(0);
        }
        .close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            color: var(--secondary-color);
            font-size: 28px;
            cursor: pointer;
            line-height: 1;
            transition: color 0.3s ease;
        }
        .close-btn:hover {
            color: var(--accent-color);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--primary-color);
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 4px;
            font-family: inherit;
            font-size: 16px;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--accent-color);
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
        $careersHeroTitle = \App\Models\Setting::where('key', 'careers_hero_title')->first()?->value ?? 'Careers at Heritage';
        $careersHeroSubtitle = \App\Models\Setting::where('key', 'careers_hero_subtitle')->first()?->value ?? 'Join our legacy of craftsmanship, passion, and luxury design excellence.';
        $careersHeroImgVal = \App\Models\Setting::where('key', 'careers_hero_image')->first()?->value;
        $careersHeroImg = $careersHeroImgVal ? Storage::url($careersHeroImgVal) : asset('assets/images/gallery_factory_assembly.png');
        $careersIntroTitle = \App\Models\Setting::where('key', 'careers_intro_title')->first()?->value ?? 'Why Build Your Career With Us?';
        $careersIntroText = \App\Models\Setting::where('key', 'careers_intro_text')->first()?->value ?? '';
        $careersJobs = json_decode(\App\Models\Setting::where('key', 'careers_jobs')->first()?->value ?? '[]', true) ?: [];
    @endphp

    <!-- 1. Hero Section -->
    <section class="hero-careers" style="background-image: url('{{ $careersHeroImg }}');">
        <div class="hero-careers-content gs-reveal">
            <h1 class="hero-careers-title">{{ $careersHeroTitle }}</h1>
            <p class="hero-careers-subtitle">{{ $careersHeroSubtitle }}</p>
        </div>
    </section>

    <!-- 2. Why Join Heritage -->
    <section class="section">
        <div class="container">
            <div class="section-header text-center">
                <span class="subtitle">Careers</span>
                <h2 class="section-title gs-reveal">{{ $careersIntroTitle }}</h2>
                @if($careersIntroText)
                    <p class="section-text gs-reveal" style="max-width: 800px; margin: 15px auto 0;">{{ $careersIntroText }}</p>
                @endif
            </div>
            <div class="benefits-grid gs-reveal">
                <div class="benefit-card">
                    <div class="benefit-icon">🛠️</div>
                    <h3>Master Your Craft</h3>
                    <p>Work alongside master artisans in a state-of-the-art facility, continuously refining your skills and embracing traditional techniques.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">🌍</div>
                    <h3>Global Exposure</h3>
                    <p>Contribute to high-profile hospitality, commercial, and luxury residential projects that ship worldwide.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">📈</div>
                    <h3>Growth & Stability</h3>
                    <p>Join a company with a 135-year legacy of stability that invests in the continuous professional development of its team.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Open Positions -->
    <section class="section jobs-section" id="open-positions">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title gs-reveal">Current Openings</h2>
                <p class="section-text gs-reveal">Explore our available roles and find where you fit perfectly.</p>
            </div>
            <div class="jobs-list gs-reveal">
                @if(count($careersJobs) > 0)
                    @foreach($careersJobs as $job)
                        <div class="job-card">
                            <div class="job-info">
                                <h3>{{ $job['title'] ?? 'Position' }}</h3>
                                <div class="job-meta">
                                    <span>📍 {{ $job['location'] ?? 'Florence' }}</span>
                                    <span>💼 {{ $job['type'] ?? 'Full-Time' }}</span>
                                    <span>📌 {{ $job['department'] ?? 'General' }}</span>
                                </div>
                                @if(!empty($job['description']))
                                    <p style="margin-top: 10px; font-size: 14px; color: var(--secondary-color);">{{ $job['description'] }}</p>
                                @endif
                            </div>
                            <button class="btn btn-primary btn-apply" onclick="openApplicationModal('{{ addslashes($job['title'] ?? 'Position') }}')">Apply Now</button>
                        </div>
                    @endforeach
                @else
                    <div class="job-card" style="text-align: center; justify-content: center; width: 100%;">
                        <p style="margin: 0; color: var(--secondary-color);">No current open positions. Send your CV to careers@heritagefurniture.com for future consideration.</p>
                    </div>
                @endif
            </div>

            <!-- Application Instructions CTA -->
            <div class="apply-cta gs-reveal">
                <h3>Don't see a fit?</h3>
                <p>We're always looking for talented individuals who share our passion for craftsmanship. Send your resume and portfolio to our HR department.</p>
                <a href="mailto:careers@heritagefurniture.com">careers@heritagefurniture.com</a>
            </div>

        </div>
    </section>

    <!-- Application Modal -->
    <div id="apply-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeApplicationModal()">&times;</span>
            <h3 id="modal-job-title" style="font-family: var(--font-heading); font-size: 28px; color: var(--primary-color); margin-bottom: 20px;">Apply for Position</h3>
            <form id="application-form">
                <input type="hidden" id="job-role" name="job-role">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="resume">Upload Resume / CV</label>
                    <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required style="padding: 8px 15px; border: 1px dashed rgba(0,0,0,0.2);">
                </div>
                <div class="form-group">
                    <label for="cover-letter">Cover Letter (Optional)</label>
                    <textarea id="cover-letter" name="cover-letter" rows="4"></textarea>
                </div>
                <button type="button" class="btn btn-primary" style="width: 100%; margin-top: 10px;" onclick="submitApplication()">Submit Application</button>
            </form>
        </div>
    </div>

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
        function openApplicationModal(roleTitle) {
            document.getElementById('job-role').value = roleTitle;
            document.getElementById('modal-job-title').innerText = 'Apply for ' + roleTitle;
            const modal = document.getElementById('apply-modal');
            modal.classList.add('show');
        }

        function closeApplicationModal() {
            const modal = document.getElementById('apply-modal');
            modal.classList.remove('show');
        }

        function submitApplication() {
            alert('Thank you for submitting your application! Our HR team will review your CV shortly.');
            closeApplicationModal();
        }
    </script>
</body>
</html>
