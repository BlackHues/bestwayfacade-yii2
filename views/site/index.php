<?php

/** @var yii\web\View $this */

use yii\helpers\Url;
use yii\helpers\Html;

$root = Yii::$app->request->baseUrl;

// Enhanced SEO Meta Tags
$siteName = 'Bestway Facade Co. L.L.C';
$siteDescription = 'Premium facade contractors in the UAE specializing in high-quality aluminium, steel, glazing, and wooden fabrication. Expert solutions for modern architecture.';
$siteUrl = 'https://www.bestwayfc.com';
$siteImage = $siteUrl . '/assets/og/bestway-facade-dubai-no1.jpg';

$this->title = $siteName . ' - Premium Facade Contractors in the UAE';

// Meta Description
$this->registerMetaTag(['name' => 'description', 'content' => $siteDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'facade contractors UAE, aluminium facade, glass facade, curtainwall systems, cladding works, facade design Dubai, architectural glazing, bestway facade']);

// Open Graph Tags
$this->registerMetaTag(['property' => 'og:type', 'content' => 'website']);
$this->registerMetaTag(['property' => 'og:site_name', 'content' => $siteName]);
$this->registerMetaTag(['property' => 'og:url', 'content' => $siteUrl . '/']);
$this->registerMetaTag(['property' => 'og:title', 'content' => $this->title]);
$this->registerMetaTag(['property' => 'og:description', 'content' => $siteDescription]);
$this->registerMetaTag(['property' => 'og:image', 'content' => $siteImage]);
$this->registerMetaTag(['property' => 'og:image:width', 'content' => '1200']);
$this->registerMetaTag(['property' => 'og:image:height', 'content' => '630']);
$this->registerMetaTag(['property' => 'og:locale', 'content' => 'en_US']);

// Twitter Card Tags
$this->registerMetaTag(['name' => 'twitter:card', 'content' => 'summary_large_image']);
$this->registerMetaTag(['name' => 'twitter:site', 'content' => '@bestwayfacade']);
$this->registerMetaTag(['name' => 'twitter:creator', 'content' => '@bestwayfacade']);
$this->registerMetaTag(['name' => 'twitter:url', 'content' => $siteUrl . '/']);
$this->registerMetaTag(['name' => 'twitter:title', 'content' => $this->title]);
$this->registerMetaTag(['name' => 'twitter:description', 'content' => $siteDescription]);
$this->registerMetaTag(['name' => 'twitter:image', 'content' => $siteImage]);

// Canonical URL
$this->registerLinkTag(['rel' => 'canonical', 'href' => $siteUrl . '/']);

// Structured Data (JSON-LD)
$structuredData = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $siteName,
    'url' => $siteUrl,
    'logo' => $siteUrl . '/assets/logo/bestway-facade-co-logo.png',
    'description' => $siteDescription,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => "Za'abeel Street, Al Karama",
        'addressLocality' => 'Dubai',
        'addressCountry' => 'AE'
    ],
    'contactPoint' => [
        '@type' => 'ContactPoint',
        'telephone' => '+971-6530-0340',
        'contactType' => 'Customer Service',
        'email' => 'bestwayfacadecompany@gmail.com',
        'areaServed' => 'AE',
        'availableLanguage' => ['English', 'Arabic']
    ],
    'sameAs' => [
        'https://www.facebook.com/bestwayfacade',
        'https://www.instagram.com/bestway_facade/',
        'https://www.linkedin.com/company/106608399/admin/dashboard/'
    ]
];

$this->registerJs(
    json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
    \yii\web\View::POS_HEAD,
    'structured-data'
);

// Owl Carousel CSS and JS
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', ['depends' => [yii\web\JqueryAsset::class]]);
$this->registerJsFile('https://unpkg.com/aos@2.3.4/dist/aos.js', ['depends' => [yii\web\JqueryAsset::class]]);
$this->registerCssFile('https://unpkg.com/aos@2.3.4/dist/aos.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

$this->registerJs(<<<JS
AOS.init();

jQuery(document).ready(function($) {
    var carousel = $('.hero-carousel');
    
    // Preload all images to prevent white gaps
    carousel.find('img').each(function() {
        var img = new Image();
        img.src = $(this).attr('src');
    });
    
    carousel.owlCarousel({
        loop: true,
        rewind: false,
        autoplay: true,
        autoplayTimeout: 4000,
        autoplaySpeed: 500,
        autoplayHoverPause: true,
        items: 1,
        nav: false,
        dots: true,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        smartSpeed: 500,
        margin: 0,
        lazyLoad: false,
        fluidSpeed: false,
        startPosition: 0
    });
    
    // Ensure seamless loop - restart from beginning when reaching end
    carousel.on('changed.owl.carousel', function(event) {
        if (event.item.index === event.item.count - 1) {
            setTimeout(function() {
                carousel.trigger('to.owl.carousel', [0, 500]);
            }, 4000);
        }
    });
});
JS
);

$this->registerCss(<<<CSS
/* Homepage Additional Sections */
.services-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
    margin-top: 60px;
}

.service-card {
    background: white;
    padding: 40px 30px;
    border-radius: 16px;
    box-shadow: 0 6px 30px rgba(0,0,0,0.08);
    transition: all 0.4s ease;
    text-align: center;
    border-top: 4px solid #2A6C96;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 40px rgba(42, 108, 150, 0.15);
}

.service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #2A6C96, #4a9bd8);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    font-size: 2rem;
    color: white;
    transition: all 0.3s ease;
}

.service-card:hover .service-icon {
    transform: scale(1.1) rotate(5deg);
}

.service-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2A6C96;
    margin-bottom: 15px;
}

.service-card p {
    color: #666;
    line-height: 1.8;
    font-size: 1rem;
}

.stats-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #2A6C96 0%, #244d6e 100%);
    color: white;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 40px;
    text-align: center;
}

.stat-item h2 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 10px;
    color: white;
}

.stat-item p {
    font-size: 1.1rem;
    opacity: 0.9;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.testimonials-section {
    padding: 100px 0;
    background: #f8f9fa;
}

.testimonial-card {
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    margin: 20px 0;
    border-left: 5px solid #2A6C96;
}

.testimonial-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
    font-style: italic;
    margin-bottom: 25px;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 15px;
}

.testimonial-author strong {
    color: #2A6C96;
    font-size: 1.1rem;
}

.cta-banner {
    padding: 80px 0;
    background: linear-gradient(135deg, #2A6C96 0%, #244d6e 50%, #4a9bd8 100%);
    color: white;
    text-align: center;
}

.cta-banner h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 20px;
}

.cta-banner p {
    font-size: 1.2rem;
    margin-bottom: 30px;
    opacity: 0.95;
}

.cta-banner .btn-cta {
    display: inline-block;
    background: white;
    color: #2A6C96;
    padding: 15px 40px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.cta-banner .btn-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

@media (max-width: 992px) {
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
}

@media (max-width: 768px) {
    .services-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
    
    .cta-banner h2 {
        font-size: 2rem;
    }
}
CSS
);

?>

<!-- HERO SLIDER -->
<section class="hero">
    <div class="hero-carousel owl-carousel">
        <div class="carousel-item">
            <?= Html::img($root . '/assets/slide/homepage-slide-01.webp', ['alt' => 'Bestway Facade - Aluminium and Glazing Solutions']) ?>
            <div class="overlay-text">
                <h2 class="animate__animated animate__fadeInDown">Build with Precision</h2>
                <p class="animate__animated animate__fadeInUp animate__delay-1s">Advanced aluminium and glazing solutions engineered for the UAE skyline.</p>
                <a href="<?= Url::to(['/our-products/index']) ?>" class="custom-button animate__animated animate__fadeInUp animate__delay-2s">Explore Products</a>
            </div>
        </div>
        <div class="carousel-item">
            <?= Html::img($root . '/assets/slide/homepage-slide-02.webp', ['alt' => 'Bestway Facade - Glass Facades']) ?>
            <div class="overlay-text">
                <h2 class="animate__animated animate__fadeInDown">Glass Facades That Inspire</h2>
                <p class="animate__animated animate__fadeInUp animate__delay-1s">Where architecture meets innovation with modern design excellence.</p>
                <a href="<?= Url::to(['/projects/index']) ?>" class="custom-button animate__animated animate__fadeInUp animate__delay-2s">Our Projects</a>
            </div>
        </div>
        <div class="carousel-item">
            <?= Html::img($root . '/assets/slide/homepage-slide-03.webp', ['alt' => 'Bestway Facade - Architectural Solutions']) ?>
            <div class="overlay-text">
                <h2 class="animate__animated animate__fadeInDown">Beyond Aesthetics</h2>
                <p class="animate__animated animate__fadeInUp animate__delay-1s">Combining strength, sustainability, and sophistication in every structure.</p>
                <a href="<?= Url::to(['/our-division/index']) ?>" class="custom-button animate__animated animate__fadeInUp animate__delay-2s">Our Divisions</a>
            </div>
        </div>
        <div class="carousel-item">
            <?= Html::img($root . '/assets/slide/homepage-slide-04.webp', ['alt' => 'Bestway Facade - Premium Cladding Solutions']) ?>
            <div class="overlay-text">
                <h2 class="animate__animated animate__fadeInDown">Premium Cladding Excellence</h2>
                <p class="animate__animated animate__fadeInUp animate__delay-1s">Transform your building's exterior with our advanced cladding and facade systems.</p>
                <a href="<?= Url::to(['/our-products/index']) ?>" class="custom-button animate__animated animate__fadeInUp animate__delay-2s">View Solutions</a>
            </div>
        </div>
        <div class="carousel-item">
            <?= Html::img($root . '/assets/slide/homepage-slide-05.webp', ['alt' => 'Bestway Facade - Innovative Design']) ?>
            <div class="overlay-text">
                <h2 class="animate__animated animate__fadeInDown">Innovation Meets Excellence</h2>
                <p class="animate__animated animate__fadeInUp animate__delay-1s">Delivering cutting-edge facade solutions that redefine modern architecture.</p>
                <a href="<?= Url::to(['/contactus/index']) ?>" class="custom-button animate__animated animate__fadeInUp animate__delay-2s">Get In Touch</a>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT US - Modern Card Design -->
<section class="about-section animate__animated animate__fadeInUp">
    <div class="about-content">
        <div class="about-header">
            <span class="about-badge animate__animated animate__fadeInDown" style="color: #fff !important;">Who We Are</span>
            <h1 class="animate__animated animate__fadeInUp">About Us</h1>
        </div>
        <p>
            <span>Bestway Facade CO. L.L.C</span> is a rapidly emerging company in the UAE market, 
            specializing in high-quality aluminium, steel, glazing, and wooden fabrication. 
            With a strong focus on excellence and innovation, we deliver premium architectural 
            solutions designed to meet modern construction demands.
        </p>
        <p style="margin-top: 25px;">
            Backed by <span>Bestway Group</span>, established in 2001, our expertise spans multiple 
            sectors including metal fabrication, stainless steel works, and hospitality. 
            We pride ourselves on contributing to the UAE's ever-evolving skyline through 
            superior craftsmanship and service excellence.
        </p>
    </div>
</section>

<!-- Services Section -->
<section class="services-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="about-badge animate__animated animate__fadeInDown">Our Expertise</span>
            <h2 class="animate__animated animate__fadeInUp" style="font-size: 2.5rem; font-weight: 700; color: #2A6C96; margin-top: 15px;">What We Offer</h2>
            <p class="animate__animated animate__fadeInUp" style="font-size: 1.1rem; color: #666; max-width: 700px; margin: 20px auto;">Comprehensive facade solutions tailored to your architectural vision</p>
        </div>
        <div class="services-grid">
            <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="service-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h3>Curtainwall Systems</h3>
                <p>High-performance aluminium glazed curtainwall systems including unitized, structural glazing, and capped systems for modern buildings.</p>
            </div>
            <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="service-icon">
                    <i class="fas fa-window-maximize"></i>
                </div>
                <h3>Doors & Windows</h3>
                <p>Premium aluminium glazed doors and windows designed for durability, energy efficiency, and aesthetic appeal.</p>
            </div>
            <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <div class="service-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <h3>Cladding Works</h3>
                <p>Aluminium composite panel cladding solutions that enhance building aesthetics while providing weather protection.</p>
            </div>
            <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                <div class="service-icon">
                    <i class="fas fa-glass-water"></i>
                </div>
                <h3>Glass Solutions</h3>
                <p>Frameless glass partitions, handrails, balustrades, and spider glazing systems for contemporary spaces.</p>
            </div>
            <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                <div class="service-icon">
                    <i class="fas fa-sun"></i>
                </div>
                <h3>Skylights & Canopies</h3>
                <p>Aluminium skylights and canopies that bring natural light into buildings while maintaining structural integrity.</p>
            </div>
            <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">
                <div class="service-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Specialized Works</h3>
                <p>Fire-rated windows, soundproof systems, and custom fabrication for unique architectural requirements.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <h2>2024</h2>
                <p>Established</p>
            </div>
            <div class="stat-item animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <h2>2</h2>
                <p>Projects Completed</p>
            </div>
            <div class="stat-item animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <h2>50+</h2>
                <p>Expert Team</p>
            </div>
            <div class="stat-item animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                <h2>2+</h2>
                <p>Years of Excellence</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="testimonials-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="about-badge animate__animated animate__fadeInDown">Why Choose Us</span>
            <h2 class="animate__animated animate__fadeInUp" style="font-size: 2.5rem; font-weight: 700; color: #2A6C96; margin-top: 15px;">Our Competitive Edge</h2>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="testimonial-card animate__animated animate__fadeInLeft" style="animation-delay: 0.1s;">
                    <div class="testimonial-text">
                        "Bestway Facade delivers exceptional quality and precision in every project. Their attention to detail and commitment to excellence sets them apart in the industry."
                    </div>
                    <div class="testimonial-author">
                        <i class="fas fa-quote-left fa-2x" style="color: #2A6C96; opacity: 0.3;"></i>
                        <div>
                            <strong>Quality First</strong>
                            <p style="margin: 0; color: #666; font-size: 0.9rem;">Premium Materials & Craftsmanship</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <div class="testimonial-text">
                        "Their team understands the complexities of modern architecture and provides innovative solutions that combine aesthetics with functionality."
                    </div>
                    <div class="testimonial-author">
                        <i class="fas fa-quote-left fa-2x" style="color: #2A6C96; opacity: 0.3;"></i>
                        <div>
                            <strong>Innovation</strong>
                            <p style="margin: 0; color: #666; font-size: 0.9rem;">Cutting-Edge Technology</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                    <div class="testimonial-text">
                        "From design to installation, Bestway Facade ensures timely delivery and seamless project execution. A reliable partner for all facade needs."
                    </div>
                    <div class="testimonial-author">
                        <i class="fas fa-quote-left fa-2x" style="color: #2A6C96; opacity: 0.3;"></i>
                        <div>
                            <strong>Reliability</strong>
                            <p style="margin: 0; color: #666; font-size: 0.9rem;">On-Time Delivery</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2 class="animate__animated animate__fadeInDown">Ready to Transform Your Building?</h2>
        <p class="animate__animated animate__fadeInUp">Let's discuss your facade project and bring your architectural vision to life.</p>
        <a href="<?= Url::to(['/contactus/index']) ?>" class="btn-cta animate__animated animate__pulse animate__infinite">
            <i class="fas fa-arrow-right me-2"></i>Get Free Consultation
        </a>
    </div>
</section>

<script type="application/ld+json">
<?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
