<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage Furniture | Luxury Handcrafted Furniture</title>
    <meta name="description"
        content="Luxury furniture inspired by tradition, handcrafted for modern living. Explore our premium collections of living, dining, and bedroom furniture.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap"
        rel="stylesheet">

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>

<body>

    <!-- Header -->
    <header class="header" id="header">
        <div class="container header-inner">
            <div class="logo">
                <a href="#"><img src="{{ \App\Models\Setting::where('key', 'website_logo')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'website_logo')->first()->value) : asset('assets/images/heritagelogo.png') }}" alt="Heritage Logo"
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
                <button class="search-btn" aria-label="Search"><svg width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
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

    <!-- Hero Section -->
    @php
        $heroTitle = \App\Models\Setting::where('key', 'hero_title')->first()?->value ?? 'Crafting Timeless <br>Heritage';
        $heroSubtitle = \App\Models\Setting::where('key', 'hero_subtitle')->first()?->value ?? 'Luxury furniture inspired by tradition, handcrafted for modern living.';
        $heroBg = \App\Models\Setting::where('key', 'hero_image')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'hero_image')->first()->value) : asset('assets/images/hero_luxury_furniture_1780638636973.png');
        $heroBtnText = \App\Models\Setting::where('key', 'hero_btn_text')->first()?->value ?? 'Request Catalogue';
        $heroBtnLink = \App\Models\Setting::where('key', 'hero_btn_link')->first()?->value ?? 'contact';
    @endphp
    <section class="hero" id="home">
        <div class="hero-bg" style="background-image: url('{{ $heroBg }}');">
        </div>
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1 class="hero-title gs-reveal">{!! $heroTitle !!}</h1>
            <p class="hero-subtitle gs-reveal">{{ $heroSubtitle }}</p>
            <div class="hero-btns gs-reveal">
                <a href="{{ url($heroBtnLink) }}" class="btn btn-secondary">{{ $heroBtnText }}</a>
            </div>
        </div>
    </section>

    <!-- Collections Section -->
    @php
        $collTitle = \App\Models\Setting::where('key', 'collections_title')->first()?->value ?? 'Our Collections';
        $collSubtitle = \App\Models\Setting::where('key', 'collections_subtitle')->first()?->value ?? 'Discover our carefully curated collections designed to elevate every space in your home.';
        
        $collectionsData = \App\Models\Setting::where('key', 'home_collections')->first();
        $collectionsItems = $collectionsData && !empty($collectionsData->value) ? json_decode($collectionsData->value, true) : [
            ['title' => 'Living Room', 'image' => 'collections/living_collection_1780638659085.png'],
            ['title' => 'Dining Collection', 'image' => 'collections/dining_collection_1780638674574.png'],
            ['title' => 'Bedroom Collection', 'image' => 'collections/bedroom_collection_1780638689240.png'],
            ['title' => 'Outdoor Collection', 'image' => 'collections/outdoor_collection_1780638741265.png']
        ];
    @endphp
    <section class="section collections" id="collections">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title gs-reveal">{{ $collTitle }}</h2>
                <p class="section-text gs-reveal">{{ $collSubtitle }}</p>
            </div>
            <div class="collections-grid">
                @foreach($collectionsItems as $item)
                <div class="collection-card gs-reveal">
                    <div class="card-img-wrapper" style="aspect-ratio: 5/7; width: 100%;">
                        <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['title'] }}" width="1000" height="1400" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; image-rendering: high-quality;">
                    </div>
                    <div class="card-content">
                        <h3>{{ $item['title'] }}</h3>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Heritage Story Section -->
    @php
        $storySubtitle = \App\Models\Setting::where('key', 'story_subtitle')->first()?->value ?? 'Our Legacy';
        $storyTitle = \App\Models\Setting::where('key', 'story_title')->first()?->value ?? '135 Years of Craftsmanship';
        $storyP1 = \App\Models\Setting::where('key', 'story_paragraph1')->first()?->value ?? 'Since 1890, Heritage has been synonymous with exceptional quality and timeless design. Our master artisans select only the finest woods, employing traditional joinery techniques passed down through generations.';
        $storyP2 = \App\Models\Setting::where('key', 'story_paragraph2')->first()?->value ?? 'Every piece is a testament to our dedication to handcrafted excellence, designed not just for today, but as heirlooms for tomorrow.';
        $storyBtnText = \App\Models\Setting::where('key', 'story_btn_text')->first()?->value ?? 'Discover Our Story';
        $storyBtnLink = \App\Models\Setting::where('key', 'story_btn_link')->first()?->value ?? '#';
        $storyImage = \App\Models\Setting::where('key', 'story_image')->first()?->value ? Storage::url(\App\Models\Setting::where('key', 'story_image')->first()->value) : asset('assets/images/story_craftsmanship_1780638759081.png');
    @endphp
        <section class="section story" id="story">
        <div class="container story-inner">
            <div class="story-img-wrapper gs-reveal">
                <img src="{{ $storyImage }}" alt="Heritage Craftsmanship" loading="lazy">
            </div>
            <div class="story-content gs-reveal">
                <span class="subtitle">{{ $storySubtitle }}</span>
                <h2 class="section-title">{{ $storyTitle }}</h2>
                <p>{{ $storyP1 }}</p>
                @if($storyP2)
                <p>{{ $storyP2 }}</p>
                @endif
                <a href="{{ url($storyBtnLink) }}" class="btn btn-outline mt-4">{{ $storyBtnText }}</a>
            </div>
        </div>
    </section>

        <!-- Featured Collections (Editorial) -->
    @php
        $featuredData = \App\Models\Setting::where('key', 'featured_collections')->first();
        $featuredItems = $featuredData && !empty($featuredData->value) ? json_decode($featuredData->value, true) : [
            [
                'subtitle' => 'Signature',
                'title' => 'Heritage Living',
                'description' => 'Where comfort meets supreme elegance. The Heritage Living collection blends sweeping curves with structured silhouettes, upholstered in premium organic fabrics.',
                'btn_text' => 'View Collection',
                'btn_link' => '#',
                'image' => 'featured/living_collection_1780638659085.png'
            ],
            [
                'subtitle' => 'Exquisite',
                'title' => 'Royal Dining',
                'description' => 'Host in unparalleled style. Our Royal Dining tables feature solid walnut tops with striking brass inlays, paired with ergonomically sculpted chairs for long evenings of conversation.',
                'btn_text' => 'View Collection',
                'btn_link' => '#',
                'image' => 'featured/dining_collection_1780638674574.png'
            ]
        ];
    @endphp
    <section class="section featured">
        <div class="container">
            <div class="featured-grid">
                @foreach($featuredItems as $index => $item)
                <div class="featured-item {{ $index % 2 !== 0 ? 'reverse' : '' }}">
                    <div class="featured-text gs-reveal">
                        <span class="subtitle">{{ $item['subtitle'] ?? '' }}</span>
                        <h2>{{ $item['title'] ?? '' }}</h2>
                        <p>{{ $item['description'] ?? '' }}</p>
                        @if(!empty($item['btn_text']))
                        <a href="{{ url($item['btn_link'] ?? '#') }}" class="btn btn-link mt-4">{{ $item['btn_text'] }} <svg width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg></a>
                        @endif
                    </div>
                    <div class="featured-img gs-reveal">
                        <img src="{{ Str::startsWith($item['image'], 'assets/') ? asset($item['image']) : Storage::url($item['image']) }}" alt="{{ $item['title'] ?? '' }}"
                            loading="lazy">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

        <!-- Materials Section -->
    @php
        $materialsTitle = \App\Models\Setting::where('key', 'materials_title')->first()?->value ?? 'Noble Materials';
        $materialsSubtitle = \App\Models\Setting::where('key', 'materials_subtitle')->first()?->value ?? 'We source only the most exceptional materials globally, ensuring durability and breathtaking aesthetics.';
        
        $materialsData = \App\Models\Setting::where('key', 'home_materials')->first();
        $materialsItems = $materialsData && !empty($materialsData->value) ? json_decode($materialsData->value, true) : [
            [
                'title' => 'Solid Teak',
                'description' => 'Responsibly sourced, naturally weather-resistant.',
                'image' => 'materials/materials_showcase_1780638772853.png'
            ],
            [
                'title' => 'Sheesham Wood',
                'description' => 'Rich, dark grains for intricate carving.',
                'image' => null
            ],
            [
                'title' => 'Italian Marble',
                'description' => 'Cool, elegant surfaces with unique veining.',
                'image' => null
            ],
            [
                'title' => 'Polished Brass',
                'description' => 'Warm metallic accents that age gracefully.',
                'image' => null
            ]
        ];
    @endphp
    <section class="section materials">
        <div class="materials-bg"></div>
        <div class="container">
            <div class="section-header text-center light-text">
                <h2 class="section-title gs-reveal">{{ $materialsTitle }}</h2>
                <p class="section-text gs-reveal">{{ $materialsSubtitle }}</p>
            </div>
            <div class="materials-grid">
                @foreach($materialsItems as $item)
                <div class="material-card gs-reveal">
                    @if(!empty($item['image']))
                    <img src="{{ Str::startsWith($item['image'], 'assets/') ? asset($item['image']) : Storage::url($item['image']) }}" alt="{{ $item['title'] }}" class="material-bg" loading="lazy">
                    @endif
                    <div class="material-info">
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
        <!-- Craftsmanship Timeline -->
    @php
        $timelineTitle = \App\Models\Setting::where('key', 'timeline_title')->first()?->value ?? 'The Art of Creation';
        $timelineSubtitle = \App\Models\Setting::where('key', 'timeline_subtitle')->first()?->value ?? 'A meticulous journey from raw material to finished masterpiece.';
        
        $timelineData = \App\Models\Setting::where('key', 'home_timeline')->first();
        $timelineItems = $timelineData && !empty($timelineData->value) ? json_decode($timelineData->value, true) : [
            [
                'title' => 'Wood Selection',
                'description' => 'Hand-picking the finest timber.'
            ],
            [
                'title' => 'Hand Carving',
                'description' => 'Shaping with traditional tools.'
            ],
            [
                'title' => 'Finishing',
                'description' => 'Multi-layered protective coating.'
            ],
            [
                'title' => 'Quality Inspection',
                'description' => 'Rigorous 50-point check.'
            ],
            [
                'title' => 'Delivery',
                'description' => 'White-glove installation.'
            ]
        ];
    @endphp
    <section class="section timeline">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title gs-reveal">{{ $timelineTitle }}</h2>
                <p class="section-text gs-reveal">{{ $timelineSubtitle }}</p>
            </div>
            <div class="timeline-container">
                <div class="timeline-line">
                    <div class="timeline-progress"></div>
                </div>
                <div class="timeline-steps">
                    @foreach($timelineItems as $item)
                    <div class="timeline-step">
                        <div class="step-dot"></div>
                        <h4>{{ $item['title'] }}</h4>
                        <p>{{ $item['description'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    
            <!-- Journal / Blog Section -->
    @php
        $journalSubtitle = \App\Models\Setting::where('key', 'journal_subtitle')->first()?->value ?? 'Heritage Journal';
        $journalTitle = \App\Models\Setting::where('key', 'journal_title')->first()?->value ?? 'Insights & Inspiration';
        $journalText = \App\Models\Setting::where('key', 'journal_text')->first()?->value ?? 'Explore our latest thoughts on design trends, sustainable craftsmanship, and luxurious living.';
        $journalBtnText = \App\Models\Setting::where('key', 'journal_btn_text')->first()?->value ?? 'View All Articles';
        $journalBtnLink = \App\Models\Setting::where('key', 'journal_btn_link')->first()?->value ?? '#';
    @endphp
    <section class="section blog" id="journal">
        <div class="container">
            <div class="section-header text-center">
                <span class="subtitle gs-reveal">{{ $journalSubtitle }}</span>
                <h2 class="section-title gs-reveal">{{ $journalTitle }}</h2>
                <p class="section-text gs-reveal">{{ $journalText }}</p>
            </div>

            <div class="blog-grid">
                @foreach(\App\Models\Post::where('is_published', true)->orderBy('published_at', 'desc')->take(3)->get() as $post)
                <!-- Blog Post -->
                <div class="blog-card gs-reveal">
                    <div class="blog-img-wrapper">
                        <span class="blog-category">Journal</span>
                        <img src="{{ $post->featured_image ? Storage::url($post->featured_image) : asset('assets/images/living_collection_1780638659085.png') }}" alt="{{ $post->title }}" loading="lazy">
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span>By Heritage Editorial</span>
                            <span>•</span>
                            <span>{{ $post->published_at ? $post->published_at->format('F d, Y') : $post->created_at->format('F d, Y') }}</span>
                        </div>
                        <h3 class="blog-title">{{ $post->title }}</h3>
                        <p class="blog-excerpt">{{ $post->excerpt }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="link-animated blog-link">Read Article</a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-4 gs-reveal" style="margin-top: 50px;">
                <a href="{{ url($journalBtnLink) }}" class="btn btn-outline">{{ $journalBtnText }}</a>
            </div>
        </div>
    </section>
        <!-- Contact Section -->
    @php
        $contactTitle = \App\Models\Setting::where('key', 'contact_title')->first()?->value ?? 'Request a Consultation';
        $contactDesc = \App\Models\Setting::where('key', 'contact_desc')->first()?->value ?? 'Our design consultants are ready to assist you in selecting the perfect pieces for your space.';
        $contactEmail = \App\Models\Setting::where('key', 'contact_email')->first()?->value ?? 'concierge@heritagefurniture.com';
        $contactPhone = \App\Models\Setting::where('key', 'contact_phone')->first()?->value ?? '+1 (800) 123-4567';
        $contactFax = \App\Models\Setting::where('key', 'contact_fax')->first()?->value ?? '+1 (800) 123-4568';
        $contactAtelier = \App\Models\Setting::where('key', 'contact_atelier')->first()?->value ?? '123 Artisan Way, Florence, Italy';
    @endphp
    <section class="section contact" id="contact">
        <div class="container">
            <div class="contact-inner glassmorphism gs-reveal">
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
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            

            // AJAX Form Submission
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


