<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Gold Nest 369 - Premium Real Estate Properties. Find luxury residential and commercial properties in prime locations. Trusted by HNI clients.">
    <title>Gold Nest 369 - Premium Real Estate Properties | Luxury Homes & Commercial Spaces</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assest/css/style.css">
</head>

<body>
    <!-- ------ Header ------------  -->
    <?php include 'assest/component/header.php' ?>

    <!-- -------- Hero Banner ------------- -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="bi bi-award-fill"></i>
                    <span>Trusted Real Estate Partner</span>
                </div>
                <h1 class="hero-title">
                    GOLD NEST 369
                </h1>
                <h4 class="hero-subtitle-main mb-3">
                    PROPERTIES
                </h4>
                <p class="hero-subtitle hero-tagline">
                    Golden Spaces, Global Living
                </p>
                <p class="hero-description">
                    Discover premium residential and commercial properties crafted by India's most trusted builders. 
                    Your dream property awaits.
                </p>
                <div class="hero-buttons">
                    <a href="properties.php" class="hero-btn hero-btn-primary">
                        <i class="bi bi-building"></i> Explore Properties
                    </a>
                    <a href="contact.php" class="hero-btn hero-btn-secondary">
                        <i class="bi bi-telephone"></i> Get in touch
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- --------- Statistics Section ------------  -->
    <section class="stats-section py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <div class="stat-number" data-target="500">0</div>
                        <div class="stat-label">Properties Listed</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-number" data-target="10000">0</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-trophy"></i>
                        </div>
                        <div class="stat-number" data-target="50">0</div>
                        <div class="stat-label">Top Builders</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-award"></i>
                        </div>
                        <div class="stat-number" data-target="15">0</div>
                        <div class="stat-label">Years Experience</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- --------- Builders Partner ------------  -->
    <?php include 'assest/component/builder_Partner.php' ?>

    <!-- --------- Property Types Section ------------  -->
    <section class="property-types-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-heading">Property Types</h2>
                <p class="section-subtitle">Explore Our Diverse Property Portfolio</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="property-type-card residential-card">
                        <div class="property-type-image">
                            <img src="assest/images/features/gallery1.png" alt="Residential Properties">
                            <div class="property-type-overlay"></div>
                        </div>
                        <div class="property-type-content">
                            <div class="property-type-icon">
                                <i class="bi bi-house-door-fill"></i>
                            </div>
                            <h3 class="property-type-title">Residential Properties</h3>
                            <p class="property-type-description">
                                Discover luxury apartments, villas, and homes in prime locations. 
                                From 2 BHK to premium penthouses, find your perfect home.
                            </p>
                            <ul class="property-type-features">
                                <li><i class="bi bi-check-circle"></i> Luxury Apartments</li>
                                <li><i class="bi bi-check-circle"></i> Premium Villas</li>
                                <li><i class="bi bi-check-circle"></i> Penthouses</li>
                                <li><i class="bi bi-check-circle"></i> Ready to Move</li>
                            </ul>
                            <a href="properties.php?type=residential" class="property-type-btn">
                                Explore Residential <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="property-type-card commercial-card">
                        <div class="property-type-image">
                            <img src="assest/images/features/gallery2.png" alt="Commercial Properties">
                            <div class="property-type-overlay"></div>
                        </div>
                        <div class="property-type-content">
                            <div class="property-type-icon">
                                <i class="bi bi-briefcase-fill"></i>
                            </div>
                            <h3 class="property-type-title">Commercial Properties</h3>
                            <p class="property-type-description">
                                Invest in prime commercial spaces including offices, shops, 
                                and retail spaces in strategic business locations.
                            </p>
                            <ul class="property-type-features">
                                <li><i class="bi bi-check-circle"></i> Office Spaces</li>
                                <li><i class="bi bi-check-circle"></i> Retail Shops</li>
                                <li><i class="bi bi-check-circle"></i> Commercial Plots</li>
                                <li><i class="bi bi-check-circle"></i> High ROI</li>
                            </ul>
                            <a href="properties.php?type=commercial" class="property-type-btn">
                                Explore Commercial <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- --------- Features Properties ------------  -->
    <?php include 'assest/component/features_Properties.php' ?>

    <!-- --------- Why Choose ------------  -->
    <?php include 'assest/component/why_choose.php' ?>

    <!-- --------- Projects by Cities ------------  -->
    <section class="cities-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-heading">Properties by Cities</h2>
                <p class="section-subtitle">Find Premium Properties in Prime Locations</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="city-card">
                        <div class="city-card-image">
                            <img src="assest/images/features/gallery1.png" alt="Noida Properties">
                            <div class="city-card-overlay">
                                <span class="city-property-count">150+ Properties</span>
                            </div>
                        </div>
                        <div class="city-card-body">
                            <h5 class="city-card-title">
                                <i class="bi bi-geo-alt-fill"></i> Noida
                            </h5>
                            <p class="city-card-text">Premium properties in Noida</p>
                            <a href="properties.php?city=noida" class="city-card-link">
                                View Properties <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="city-card">
                        <div class="city-card-image">
                            <img src="assest/images/features/gallery2.png" alt="Greater Noida Properties">
                            <div class="city-card-overlay">
                                <span class="city-property-count">200+ Properties</span>
                            </div>
                        </div>
                        <div class="city-card-body">
                            <h5 class="city-card-title">
                                <i class="bi bi-geo-alt-fill"></i> Greater Noida
                            </h5>
                            <p class="city-card-text">Luxury developments in Greater Noida</p>
                            <a href="properties.php?city=greater-noida" class="city-card-link">
                                View Properties <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="city-card">
                        <div class="city-card-image">
                            <img src="assest/images/features/gallery3.png" alt="Gurgaon Properties">
                            <div class="city-card-overlay">
                                <span class="city-property-count">120+ Properties</span>
                            </div>
                        </div>
                        <div class="city-card-body">
                            <h5 class="city-card-title">
                                <i class="bi bi-geo-alt-fill"></i> Gurgaon
                            </h5>
                            <p class="city-card-text">Premium properties in Gurgaon</p>
                            <a href="properties.php?city=gurgaon" class="city-card-link">
                                View Properties <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="city-card">
                        <div class="city-card-image">
                            <img src="assest/images/features/gallery4.png" alt="Delhi Properties">
                            <div class="city-card-overlay">
                                <span class="city-property-count">80+ Properties</span>
                            </div>
                        </div>
                        <div class="city-card-body">
                            <h5 class="city-card-title">
                                <i class="bi bi-geo-alt-fill"></i> Delhi
                            </h5>
                            <p class="city-card-text">Elite properties in Delhi</p>
                            <a href="properties.php?city=delhi" class="city-card-link">
                                View Properties <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- --------- Testimonials Section ------------  -->
    <section class="testimonials-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-heading">What Our Clients Say</h2>
                <p class="section-subtitle">Trusted by thousands of satisfied customers</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <div class="testimonial-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <p class="testimonial-text">
                            "Gold Nest 369 helped us find our dream home in Greater Noida. 
                            Their team was professional, transparent, and guided us through 
                            every step of the process."
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <div class="author-info">
                                <h6 class="author-name">Rajesh Kumar</h6>
                                <p class="author-role">Property Owner</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <div class="testimonial-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <p class="testimonial-text">
                            "Excellent service! They found us a perfect commercial space 
                            for our business. The legal documentation was handled smoothly, 
                            and we couldn't be happier."
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <div class="author-info">
                                <h6 class="author-name">Priya Sharma</h6>
                                <p class="author-role">Business Owner</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <div class="testimonial-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <p class="testimonial-text">
                            "As an investor, I appreciate their market insights and 
                            transparent dealings. They helped me make smart investment 
                            decisions in prime locations."
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <div class="author-info">
                                <h6 class="author-name">Amit Verma</h6>
                                <p class="author-role">Real Estate Investor</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- --------- CTA Section ------------  -->
    <section class="home-cta-section py-5">
        <div class="container">
            <div class="cta-banner">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="cta-title">Ready to Find Your Dream Property?</h2>
                        <p class="cta-description">
                            Connect with our expert team and discover premium properties 
                            that match your requirements. We're here to help you every step of the way.
                        </p>
                    </div>
                    <div class="col-lg-4 text-end">
                        <a href="contact.php" class="cta-button">
                            <i class="bi bi-telephone"></i> Contact Us Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- --------- Footer ------------  -->
    <?php include 'assest/component/footer.php' ?>

    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- -------- JS ---------------- -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assest/js/script.js"></script>
    
    <script>
        // Scroll to top functionality
        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('show');
            } else {
                scrollToTopBtn.classList.remove('show');
            }
        });
        
        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Animated Counter for Statistics
        function animateCounter(element) {
            const target = parseInt(element.getAttribute('data-target'));
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target + (target >= 1000 ? '+' : '+');
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current) + (target >= 1000 ? '+' : '+');
                }
            }, 16);
        }

        // Intersection Observer for Statistics
        const observerOptions = {
            threshold: 0.5
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target.querySelector('.stat-number');
                    if (counter && !counter.classList.contains('animated')) {
                        counter.classList.add('animated');
                        animateCounter(counter);
                    }
                }
            });
        }, observerOptions);

        document.querySelectorAll('.stat-card').forEach(card => {
            observer.observe(card);
        });
    </script>

</body>

</html>
