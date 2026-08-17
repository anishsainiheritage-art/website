/**
 * Heritage Furniture - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // Register GSAP plugins
    gsap.registerPlugin(ScrollTrigger);

    /* =========================================
       HEADER SCROLL EFFECT
       ========================================= */
    const header = document.getElementById('header');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.add('scrolled');
            // header.classList.remove('scrolled'); // Keep transparent on top, or just keep scrolled for contrast if requested. The design requested: "Transparent header over hero. Header becomes solid ivory on scroll."
        }
    });

    // Initial check
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    }

    // Fix for initial load, make sure header starts transparent
    window.addEventListener('scroll', () => {
        if (window.scrollY > 10) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    /* =========================================
       MOBILE MENU TOGGLE
       ========================================= */
    const mobileToggle = document.getElementById('mobile-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = mobileMenu.querySelectorAll('a');

    mobileToggle.addEventListener('click', () => {
        mobileToggle.classList.toggle('active');
        mobileMenu.classList.toggle('active');
        
        // Prevent body scroll when menu is open
        if (mobileMenu.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    });

    // Close menu when clicking a link
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            mobileToggle.classList.remove('active');
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
        });
    });

    /* =========================================
       GSAP ANIMATIONS
       ========================================= */
    
    // Hero Parallax Effect
    gsap.to('.hero-bg', {
        yPercent: 20,
        ease: "none",
        scrollTrigger: {
            trigger: ".hero",
            start: "top top",
            end: "bottom top",
            scrub: true
        }
    });

    // Generic Reveal Elements (Fade Up)
    const revealElements = document.querySelectorAll('.gs-reveal');
    
    revealElements.forEach((el) => {
        gsap.fromTo(el, 
            {
                y: 50,
                opacity: 0
            },
            {
                y: 0,
                opacity: 1,
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: el,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                }
            }
        );
    });

    // Timeline Progress Animation
    const timelineProgress = document.querySelector('.timeline-progress');
    const stepDots = document.querySelectorAll('.step-dot');
    
    if (timelineProgress && stepDots.length > 0) {
        // Desktop Horizontal Timeline
        ScrollTrigger.matchMedia({
            // Desktop
            "(min-width: 769px)": function() {
                gsap.to(timelineProgress, {
                    width: "100%",
                    ease: "none",
                    scrollTrigger: {
                        trigger: ".timeline-container",
                        start: "top center",
                        end: "bottom center",
                        scrub: 1,
                        onUpdate: (self) => {
                            const progress = self.progress;
                            const totalSteps = stepDots.length;
                            
                            stepDots.forEach((dot, index) => {
                                const stepThreshold = index / (totalSteps - 1);
                                if (progress >= stepThreshold - 0.05) {
                                    dot.classList.add('active');
                                } else {
                                    dot.classList.remove('active');
                                }
                            });
                        }
                    }
                });
            },
            
            // Mobile Vertical Timeline
            "(max-width: 768px)": function() {
                gsap.to(timelineProgress, {
                    height: "100%",
                    ease: "none",
                    scrollTrigger: {
                        trigger: ".timeline-container",
                        start: "top center",
                        end: "bottom center",
                        scrub: 1,
                        onUpdate: (self) => {
                            const progress = self.progress;
                            const totalSteps = stepDots.length;
                            
                            stepDots.forEach((dot, index) => {
                                const stepThreshold = index / (totalSteps - 1);
                                if (progress >= stepThreshold - 0.05) {
                                    dot.classList.add('active');
                                } else {
                                    dot.classList.remove('active');
                                }
                            });
                        }
                    }
                });
            }
        });
    }

    // Custom smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if(targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                // Get header height for offset
                const headerHeight = header.offsetHeight;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    /* =========================================
       TESTIMONIAL SLIDER 
       (Simple drag to scroll for desktop)
       ========================================= */
    const slider = document.querySelector('.testimonial-slider');
    let isDown = false;
    let startX;
    let scrollLeft;

    if (slider) {
        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.style.cursor = 'grabbing';
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        
        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.style.cursor = 'grab';
        });
        
        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.style.cursor = 'grab';
        });
        
        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2; // Scroll-fast
            slider.scrollLeft = scrollLeft - walk;
        });
        
        // Initial state
        slider.style.cursor = 'grab';
    }

    /* =========================================
       SEARCH DROPDOWN
       ========================================= */
    const searchDropdownHTML = `
        <div class="search-dropdown" style="display: none;">
            <div class="search-form-small">
                <input type="text" placeholder="Search..." id="search-input-small">
                <button class="search-submit-small"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
            </div>
            <div class="search-suggestions-small">
                <div class="suggestion-item">Dining Tables</div>
                <div class="suggestion-item">Premium Cabinets</div>
                <div class="suggestion-item">Sofa Sets</div>
                <div class="suggestion-item">Wood Types</div>
            </div>
        </div>
    `;

    const searchBtns = document.querySelectorAll('.search-btn');
    
    searchBtns.forEach(btn => {
        // Find the parent header-actions to append the dropdown
        const headerActions = btn.closest('.header-actions');
        if (headerActions) {
            headerActions.style.position = 'relative';
            // Only insert if it doesn't already exist
            if (!headerActions.querySelector('.search-dropdown')) {
                headerActions.insertAdjacentHTML('beforeend', searchDropdownHTML);
            }
            
            const dropdown = headerActions.querySelector('.search-dropdown');
            const input = dropdown.querySelector('input');
            
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                // Toggle display
                if (dropdown.style.display === 'none') {
                    dropdown.style.display = 'block';
                    // small timeout for display block to render before opacity transition
                    setTimeout(() => {
                        dropdown.classList.add('active');
                        input.focus();
                    }, 10);
                } else {
                    dropdown.classList.remove('active');
                    setTimeout(() => {
                        dropdown.style.display = 'none';
                    }, 300);
                }
            });
            
            // Prevent clicks inside dropdown from closing it
            dropdown.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', () => {
        document.querySelectorAll('.search-dropdown.active').forEach(dropdown => {
            dropdown.classList.remove('active');
            setTimeout(() => {
                dropdown.style.display = 'none';
            }, 300);
        });
    });

    // Close on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.search-dropdown.active').forEach(dropdown => {
                dropdown.classList.remove('active');
                setTimeout(() => {
                    dropdown.style.display = 'none';
                }, 300);
            });
        }
    });

});
