<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Heritage Furniture</title>
    <meta name="description" content="Get in touch with Heritage Furniture to request a consultation, visit our atelier, or enquire about our bespoke services.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        .hero-contact {
            height: 50vh;
            min-height: 400px;
            background-color: var(--bg-color);
            background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/images/gallery_factory_assembly.png');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 80px;
        }
        .hero-contact-content {
            text-align: center;
            color: var(--white);
            padding: 0 20px;
        }
        .hero-contact-title {
            font-family: var(--font-heading);
            font-size: 54px;
            margin-bottom: 10px;
            color: var(--white);
        }
        
        .contact-page-wrapper {
            padding: 100px 0;
            background-color: var(--bg-color);
        }
        
        /* Map Section */
        .map-section {
            margin-top: 60px;
            height: 400px;
            width: 100%;
            background-color: #eee;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .map-section iframe {
            width: 100%;
            height: 100%;
            border: none;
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
    <section class="hero-contact">
        <div class="hero-contact-content gs-reveal">
            <h1 class="hero-contact-title">Contact Us</h1>
            <p>We invite you to reach out for consultations and bespoke enquiries.</p>
        </div>
    </section>

    <!-- Main Contact Section -->
    <div class="contact-page-wrapper">
        <div class="container">
            @php
                $contactTitle = \App\Models\Setting::where('key', 'contact_title')->first()?->value ?? 'Request a Consultation';
                $contactDesc = \App\Models\Setting::where('key', 'contact_desc')->first()?->value ?? 'Our design consultants are ready to assist you in selecting the perfect pieces for your space.';
                $contactEmail = \App\Models\Setting::where('key', 'contact_email')->first()?->value ?? 'concierge@heritagefurniture.com';
                $contactPhone = \App\Models\Setting::where('key', 'contact_phone')->first()?->value ?? '+1 (800) 123-4567';
                $contactFax = \App\Models\Setting::where('key', 'contact_fax')->first()?->value ?? '+1 (800) 123-4568';
                $contactAtelier = \App\Models\Setting::where('key', 'contact_atelier')->first()?->value ?? '123 Artisan Way, Florence, Italy';
            @endphp
            <div class="contact-inner glassmorphism gs-reveal" style="background: rgba(255,255,255,0.9); box-shadow: 0 10px 40px rgba(0,0,0,0.08);">
                <div class="contact-info">
                    <h2>{{ $contactTitle }}</h2>
                    <p>{{ $contactDesc }}</p>
                    <div class="info-item">
                        <strong>Email</strong>
                        <p>{{ $contactEmail }}</p>
                    </div>
                    <div class="info-item">
                        <strong>Tel</strong>
                        <p>{{ $contactPhone }}</p>
                    </div>
                    <div class="info-item">
                        <strong>Fax</strong>
                        <p>{{ $contactFax ?? '+1 (800) 123-4568' }}</p>
                    </div>
                    <div class="info-item">
                        <strong>Atelier</strong>
                        <p>{{ $contactAtelier }}</p>
                    </div>
                </div>
                <div class="contact-form-wrapper">
                    <div id="form-success-message" class="alert alert-success" style="display: none; color: #4CAF50; margin-bottom: 20px; font-weight: bold; background: rgba(76, 175, 80, 0.1); padding: 10px; border-radius: 5px;">
                        Your enquiry has been sent successfully!
                    </div>
                    @if(session('success'))
                        <div class="alert alert-success" style="color: #4CAF50; margin-bottom: 20px; font-weight: bold; background: rgba(76, 175, 80, 0.1); padding: 10px; border-radius: 5px;">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form id="ajax-contact-form" class="contact-form" action="{{ url('/enquiries') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Full Name" required>
                        </div>
                        <div class="form-group half">
                            <input type="email" name="email" placeholder="Email Address" required>
                            <input type="tel" name="phone" placeholder="Phone Number">
                        </div>
                        <div class="form-group">
                            <input type="text" name="country" placeholder="Country" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Your Message" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Enquiry</button>
                    </form>
                </div>
            </div>
            
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const form = document.getElementById('ajax-contact-form');
                    const successMessage = document.getElementById('form-success-message');
                    
                    if (form) {
                        form.addEventListener('submit', function(e) {
                            e.preventDefault();
                            
                            const formData = new FormData(form);
                            const submitBtn = form.querySelector('button[type="submit"]');
                            const originalBtnText = submitBtn.innerText;
                            
                            submitBtn.innerText = 'Sending...';
                            submitBtn.disabled = true;

                            fetch(form.action, {
                                method: 'POST',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                },
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    successMessage.style.display = 'block';
                                    successMessage.innerText = data.message;
                                    form.reset();
                                    
                                    setTimeout(() => {
                                        successMessage.style.display = 'none';
                                    }, 5000);
                                } else {
                                    alert('Something went wrong. Please try again.');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('An error occurred. Please try again later.');
                            })
                            .finally(() => {
                                submitBtn.innerText = originalBtnText;
                                submitBtn.disabled = false;
                            });
                        });
                    }
                });
            </script>
                        <div class="map-section gs-reveal">
                <!-- Embedded Google Map pointing to Florence, Italy -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d184551.80858489793!2d11.113038626600571!3d43.78004543743452!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x132a56a680d2d6ad%3A0x93d57917efc72a03!2sFlorence%2C%20Metropolitan%20City%20of%20Florence%2C%20Italy!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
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
</body>
</html>


