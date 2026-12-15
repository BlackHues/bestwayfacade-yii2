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
        'email' => 'sales@bestwayfc.com',
        'areaServed' => 'AE',
        'availableLanguage' => ['English', 'Arabic']
    ],
    'sameAs' => [
        'https://www.facebook.com/bestwayfacade',
        'https://www.instagram.com/bestway_facade/',
        'https://www.linkedin.com/company/106608399/admin/dashboard/'
    ]
];

// Owl Carousel & AOS
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', ['depends' => [yii\web\JqueryAsset::class]]);
$this->registerJsFile('https://unpkg.com/aos@2.3.4/dist/aos.js', ['depends' => [yii\web\JqueryAsset::class]]);
$this->registerCssFile('https://unpkg.com/aos@2.3.4/dist/aos.css');

$this->registerJs(<<<JS
if (typeof AOS !== 'undefined') {
    AOS.init({
        duration: 750,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50
    });
}

jQuery(document).ready(function($) {
    var carousel = $('.nova-hero-carousel');
    if (carousel.length && $.fn.owlCarousel) {
        carousel.owlCarousel({
            loop: true,
            autoplay: true,
            autoplayTimeout: 6500,
            autoplaySpeed: 900,
            autoplayHoverPause: false,
            items: 1,
            nav: false,
            dots: true,
            animateOut: 'fadeOut',
            animateIn: 'fadeIn',
            smartSpeed: 900,
            margin: 0
        });

        carousel.on('translated.owl.carousel', function() {
            carousel.find('video').each(function() {
                if (this.paused) {
                    this.play().catch(function() {});
                }
            });
        });
    }

    // Animated counters when visible
    var counters = document.querySelectorAll('[data-count-to]');
    if ('IntersectionObserver' in window && counters.length) {
        var obs = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                var target = parseInt(el.getAttribute('data-count-to'), 10);
                var suffix = el.getAttribute('data-count-suffix') || '';
                var start = 0;
                var duration = 1200;
                var startTime = performance.now();
                function step(now) {
                    var progress = Math.min((now - startTime) / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.floor(start + (target - start) * eased) + suffix;
                    if (progress < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
                obs.unobserve(el);
            });
        }, { threshold: 0.4 });
        counters.forEach(function(el) { obs.observe(el); });
    }

    // Hover preview + click lightbox for interactive video thumbnails
    var videoCards = document.querySelectorAll('.nova-video-thumb-card');
    var modal = document.getElementById('novaVideoModal');
    var modalPlayer = document.getElementById('novaVideoModalPlayer');
    var modalTitle = document.getElementById('novaVideoModalTitle');
    var modalClose = document.getElementById('novaVideoModalClose');

    videoCards.forEach(function(card) {
        var preview = card.querySelector('video');
        card.addEventListener('mouseenter', function() {
            if (preview) preview.play().catch(function() {});
        });
        card.addEventListener('mouseleave', function() {
            if (preview) { preview.pause(); preview.currentTime = 0; }
        });
        card.addEventListener('click', function() {
            if (!modal || !modalPlayer) return;
            modalTitle.textContent = card.getAttribute('data-video-title') || 'Showcase';
            modalPlayer.src = card.getAttribute('data-video-src');
            modal.classList.add('active');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            modalPlayer.play().catch(function() {});
        });
    });

    function closeVideoModal() {
        if (!modal || !modalPlayer) return;
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        modalPlayer.pause();
        modalPlayer.removeAttribute('src');
        modalPlayer.load();
        document.body.style.overflow = '';
    }

    if (modalClose) modalClose.addEventListener('click', closeVideoModal);
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeVideoModal();
        });
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
            closeVideoModal();
        }
    });
});
JS
);
?>

<main class="nova-homepage">
    <!-- 1. ARCHITECTURAL CINEMATIC VIDEO & MOTION HERO SECTION -->
    <section class="nova-hero">
        <div class="nova-hero-carousel owl-carousel">
            <!-- Slide 1: Live Architectural Video Hero -->
            <div class="nova-hero-slide is-video-slide">
                <video
                    class="nova-hero-video"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="auto"
                    poster="<?= Html::encode($root . '/assets/slide/homepage-slide-01.webp') ?>"
                >
                    <source src="<?= Html::encode($root . '/assets/video/slide-0.mp4') ?>" type="video/mp4">
                </video>
                <div class="nova-hero-mist"></div>
                <div class="nova-container">
                    <div class="nova-hero-content">
                        <h1 class="nova-hero-title">
                            In<span>nova</span>tive<br>Facades
                        </h1>
                        <p class="nova-hero-sub">
                            Precision aluminium, architectural glazing, and custom cladding engineered for the UAE skyline.
                        </p>
                        <div class="nova-hero-cta-row">
                            <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-pill-btn">
                                Get A Presentation <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="<?= Url::to(['/our-products/index']) ?>" class="nova-pill-btn-outline">
                                Explore Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Live Architectural Glass Facade Video -->
            <div class="nova-hero-slide is-video-slide">
                <video
                    class="nova-hero-video"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    poster="<?= Html::encode($root . '/assets/slide/homepage-slide-02.webp') ?>"
                >
                    <source src="<?= Html::encode($root . '/assets/video/glass-facade-1.mp4') ?>" type="video/mp4">
                </video>
                <div class="nova-hero-mist"></div>
                <div class="nova-container">
                    <div class="nova-hero-content">
                        <h1 class="nova-hero-title">
                            Sculpted<br><span>Glass</span> Design
                        </h1>
                        <p class="nova-hero-sub">
                            High-performance unitized curtainwalls and panoramic glazing built for lasting clarity.
                        </p>
                        <div class="nova-hero-cta-row">
                            <a href="<?= Url::to(['/projects/index']) ?>" class="nova-pill-btn">
                                View Projects <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-pill-btn-outline">
                                Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Live Modern Skyline Tower Video -->
            <div class="nova-hero-slide is-video-slide">
                <video
                    class="nova-hero-video"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    poster="<?= Html::encode($root . '/assets/slide/homepage-slide-03.webp') ?>"
                >
                    <source src="<?= Html::encode($root . '/assets/video/skyline-tower.mp4') ?>" type="video/mp4">
                </video>
                <div class="nova-hero-mist"></div>
                <div class="nova-container">
                    <div class="nova-hero-content">
                        <h1 class="nova-hero-title">
                            Beyond<br><span>Aesthetics</span>
                        </h1>
                        <p class="nova-hero-sub">
                            Combining structural strength, thermal efficiency, and refined craftsmanship in every building envelope.
                        </p>
                        <div class="nova-hero-cta-row">
                            <a href="<?= Url::to(['/our-division/index']) ?>" class="nova-pill-btn">
                                Our Divisions <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="<?= Url::to(['/aboutus/index']) ?>" class="nova-pill-btn-outline">
                                About Bestway
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subtle floating scroll cue -->
        <a href="#nova-generation" class="nova-scroll-cue" aria-label="Scroll down">
            <span>Scroll</span>
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <!-- 2. NEW GENERATION OF FACADES (3-PILLAR COLLAGE + 2x2 BENTO GRID) -->
    <section class="nova-section nova-generation" id="nova-generation">
        <div class="nova-container">
            <div class="nova-split-grid">
                <!-- Left: 3 Staggered Vertical Rounded Panels -->
                <div class="nova-pillar-collage" data-aos="fade-up">
                    <div class="nova-pillar nova-pillar-1">
                        <?= Html::img($root . '/assets/slide/homepage-slide-02.webp', ['alt' => 'Architectural Glass Facade']) ?>
                    </div>
                    <div class="nova-pillar nova-pillar-2">
                        <?= Html::img($root . '/assets/slide/homepage-slide-04.webp', ['alt' => 'Modern Aluminium Cladding']) ?>
                    </div>
                    <div class="nova-pillar nova-pillar-3">
                        <?= Html::img($root . '/assets/slide/homepage-slide-05.webp', ['alt' => 'Contemporary Building Envelope']) ?>
                    </div>
                </div>

                <!-- Right: Dual-Tone Heading + 2x2 Checkerboard Bento Cards -->
                <div class="nova-generation-content" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="nova-heading">
                        New <span>generation</span><br>of facades
                    </h2>
                    <p class="nova-lead">
                        Bestway Facade Co. L.L.C delivers high-precision aluminium, steel, glazing, and cladding systems across the UAE. Backed by Bestway Group since 2001, we craft durable envelopes that unite architectural beauty with thermal performance.
                    </p>

                    <div class="nova-bento-2x2">
                        <a href="<?= Url::to(['/our-products/index']) ?>" class="nova-bento-card is-blue" data-aos="zoom-in" data-aos-delay="120">
                            <div class="nova-bento-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <h3>Curtainwall Systems</h3>
                            <p>Unitized, structural glazing, and capped aluminium systems for iconic towers.</p>
                        </a>

                        <a href="<?= Url::to(['/our-products/index']) ?>" class="nova-bento-card is-soft" data-aos="zoom-in" data-aos-delay="180">
                            <div class="nova-bento-icon">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <h3>Sustainable Materials</h3>
                            <p>Thermal-break profiles and eco-conscious glazing built to last for generations.</p>
                        </a>

                        <a href="<?= Url::to(['/our-products/index']) ?>" class="nova-bento-card is-soft" data-aos="zoom-in" data-aos-delay="240">
                            <div class="nova-bento-icon">
                                <i class="fas fa-border-all"></i>
                            </div>
                            <h3>Panoramic Glazing</h3>
                            <p>Frameless partitions, skylights, balustrades, and spider glazing filled with natural light.</p>
                        </a>

                        <a href="<?= Url::to(['/our-products/index']) ?>" class="nova-bento-card is-blue" data-aos="zoom-in" data-aos-delay="300">
                            <div class="nova-bento-icon">
                                <i class="fas fa-layer-group"></i>
                            </div>
                            <h3>Precision Fabrication</h3>
                            <p>ACP cladding, fire-rated windows, and bespoke architectural metalwork.</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. FROM VISION TO REALITY (PROCESS TIMELINE) -->
    <section class="nova-section nova-process-section">
        <div class="nova-container">
            <div class="nova-section-header text-center" data-aos="fade-up">
                <h2 class="nova-heading">
                    From <span>Vision to</span> Reality
                </h2>
                <p class="nova-lead mx-auto">
                    A disciplined end-to-end workflow from architectural concept to final facade handover.
                </p>
            </div>

            <div class="nova-process-board" data-aos="fade-up" data-aos-delay="100">
                <div class="nova-process-grid">
                    <!-- Step 1 -->
                    <div class="nova-step" data-aos="fade-up" data-aos-delay="80">
                        <div class="nova-step-card">
                            <span class="nova-step-num">01</span>
                            <h4>Consultation</h4>
                            <p>Site assessment, structural requirements, and facade concept alignment.</p>
                        </div>
                        <div class="nova-step-badge">
                            <i class="fas fa-compass-drafting"></i>
                        </div>
                    </div>

                    <!-- Step 2 (Inverted like reference) -->
                    <div class="nova-step is-flipped" data-aos="fade-up" data-aos-delay="140">
                        <div class="nova-step-badge">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <div class="nova-step-card">
                            <span class="nova-step-num">02</span>
                            <h4>Engineering</h4>
                            <p>Shop drawings, thermal calculations, and material approvals.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="nova-step" data-aos="fade-up" data-aos-delay="200">
                        <div class="nova-step-card">
                            <span class="nova-step-num">03</span>
                            <h4>Fabrication</h4>
                            <p>Precision CNC cutting, assembly, and strict factory QA checks.</p>
                        </div>
                        <div class="nova-step-badge">
                            <i class="fas fa-industry"></i>
                        </div>
                    </div>

                    <!-- Step 4 (Inverted) -->
                    <div class="nova-step is-flipped" data-aos="fade-up" data-aos-delay="260">
                        <div class="nova-step-badge">
                            <i class="fas fa-hard-hat"></i>
                        </div>
                        <div class="nova-step-card">
                            <span class="nova-step-num">04</span>
                            <h4>Installation</h4>
                            <p>Certified on-site erection under full safety and engineering supervision.</p>
                        </div>
                    </div>

                    <!-- Step 5 -->
                    <div class="nova-step" data-aos="fade-up" data-aos-delay="320">
                        <div class="nova-step-card">
                            <span class="nova-step-num">05</span>
                            <h4>Delivery</h4>
                            <p>Water/air performance testing, final inspection, and key handover.</p>
                        </div>
                        <div class="nova-step-badge">
                            <i class="fas fa-check-double"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. GALLERY & IMPACT BENTO SHOWCASE (WITH AMBIENT VIDEO FEATURE CARD) -->
    <section class="nova-section nova-gallery-section">
        <div class="nova-container">
            <div class="nova-gallery-layout">
                <!-- Left Column: Metric Card + Thumbnail Mosaic + Gallery Wordmark -->
                <div class="nova-gallery-left" data-aos="fade-up">
                    <div class="nova-stat-card">
                        <span class="nova-stat-dot"></span>
                        <div class="nova-stat-row">
                            <div class="nova-stat-block">
                                <span class="nova-stat-figure" data-count-to="50" data-count-suffix="+">50+</span>
                                <span class="nova-stat-label">Specialist engineers &amp; fabrication craftsmen</span>
                            </div>
                            <div class="nova-stat-divider"></div>
                            <div class="nova-stat-block">
                                <span class="nova-stat-figure" data-count-to="24" data-count-suffix="+">24+</span>
                                <span class="nova-stat-label">Years of Bestway Group heritage in the UAE</span>
                            </div>
                        </div>
                    </div>

                    <div class="nova-thumb-grid">
                        <a href="<?= Url::to(['/projects/index']) ?>" class="nova-thumb">
                            <?= Html::img($root . '/assets/projects/Nad-Al-Sheba-Gardens-Phase-10-TH1-GARDEN-01.jpg', ['alt' => 'Nad Al Sheba Gardens Facade Project']) ?>
                        </a>
                        <a href="<?= Url::to(['/projects/index']) ?>" class="nova-thumb">
                            <?= Html::img($root . '/assets/projects/Sportz-by-Danube-Properties.jpg', ['alt' => 'Sportz by Danube Properties Project']) ?>
                        </a>
                        <a href="<?= Url::to(['/projects/index']) ?>" class="nova-thumb">
                            <?= Html::img($root . '/assets/projects/main.jpg', ['alt' => 'Bestway Architectural Glazing']) ?>
                        </a>
                        <a href="<?= Url::to(['/projects/index']) ?>" class="nova-gallery-word-tile">
                            <span>Gallery</span>
                            <small>Explore all projects <i class="fas fa-arrow-right"></i></small>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Tall Featured Live Motion Showcase Card -->
                <div class="nova-gallery-featured" data-aos="fade-up" data-aos-delay="120">
                    <video autoplay muted loop playsinline preload="metadata" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-03.webp') ?>">
                        <source src="<?= Html::encode($root . '/assets/video/glass-facade-1.mp4') ?>" type="video/mp4">
                    </video>
                    <div class="nova-featured-overlay">
                        <p>
                            Sculptural <span>architecture</span>,<br>
                            panoramic views, and engineered<br>
                            facades in one masterpiece.
                        </p>
                        <a href="<?= Url::to(['/projects/index']) ?>" class="nova-featured-link">
                            View Portfolio <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4B. ARCHITECTURE IN MOTION — INTERACTIVE VIDEO THUMBNAILS -->
    <section class="nova-section nova-video-reel-section">
        <div class="nova-container">
            <div class="nova-section-header text-center" data-aos="fade-up">
                <h2 class="nova-heading">Architecture <span>In Motion</span></h2>
                <p class="nova-lead mx-auto">Hover to preview or click any showcase clip to watch our architectural facade inspiration in full view.</p>
            </div>

            <div class="nova-video-reel-grid">
                <div class="nova-video-thumb-card" data-aos="fade-up" data-aos-delay="0" data-video-src="<?= Html::encode($root . '/assets/video/glass-facade-1.mp4') ?>" data-video-title="Curtainwall &amp; Structural Glazing">
                    <video muted loop playsinline preload="metadata" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-02.webp') ?>">
                        <source src="<?= Html::encode($root . '/assets/video/glass-facade-1.mp4') ?>" type="video/mp4">
                    </video>
                    <div class="nova-video-thumb-overlay">
                        <div class="nova-play-circle"><i class="fas fa-play"></i></div>
                        <div class="nova-video-thumb-meta">
                            <h4>Curtainwall &amp; Structural Glazing</h4>
                            <p>Seamless glass elevations engineered for clarity and thermal control.</p>
                        </div>
                    </div>
                </div>

                <div class="nova-video-thumb-card" data-aos="fade-up" data-aos-delay="100" data-video-src="<?= Html::encode($root . '/assets/video/skyline-tower.mp4') ?>" data-video-title="High-Rise Architectural Envelopes">
                    <video muted loop playsinline preload="metadata" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-03.webp') ?>">
                        <source src="<?= Html::encode($root . '/assets/video/skyline-tower.mp4') ?>" type="video/mp4">
                    </video>
                    <div class="nova-video-thumb-overlay">
                        <div class="nova-play-circle"><i class="fas fa-play"></i></div>
                        <div class="nova-video-thumb-meta">
                            <h4>High-Rise Architectural Envelopes</h4>
                            <p>Unitized aluminium systems tailored for landmark UAE towers.</p>
                        </div>
                    </div>
                </div>

                <div class="nova-video-thumb-card" data-aos="fade-up" data-aos-delay="200" data-video-src="<?= Html::encode($root . '/assets/video/glass-facade-2.mp4') ?>" data-video-title="Precision Cladding &amp; Daylight Systems">
                    <video muted loop playsinline preload="metadata" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-04.webp') ?>">
                        <source src="<?= Html::encode($root . '/assets/video/glass-facade-2.mp4') ?>" type="video/mp4">
                    </video>
                    <div class="nova-video-thumb-overlay">
                        <div class="nova-play-circle"><i class="fas fa-play"></i></div>
                        <div class="nova-video-thumb-meta">
                            <h4>Precision Cladding &amp; Skylights</h4>
                            <p>Weather-sealed ACP cladding, louvers, and daylight canopies.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Lightbox Modal -->
    <div class="nova-video-modal" id="novaVideoModal" aria-hidden="true">
        <div class="nova-video-modal-dialog">
            <div class="nova-video-modal-head">
                <h4 id="novaVideoModalTitle">Showcase</h4>
                <button type="button" class="nova-video-modal-close" id="novaVideoModalClose" aria-label="Close video">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
            <video id="novaVideoModalPlayer" controls playsinline></video>
        </div>
    </div>

    <!-- 5. FULL-WIDTH ARCHITECTURAL CTA BANNER -->
    <section class="nova-section nova-cta-section">
        <div class="nova-container">
            <div class="nova-cta-banner" data-aos="fade-up">
                <?= Html::img($root . '/assets/slide/homepage-slide-01.webp', [
                    'alt' => 'Bestway Facade Architectural Consultation',
                    'class' => 'nova-cta-bg nova-ken-burns-alt'
                ]) ?>
                <div class="nova-cta-gradient"></div>
                <div class="nova-cta-content">
                    <h2>See Your Project<br>Come To Life</h2>
                    <p>
                        Your landmark facade is just a conversation away. Whether commercial towers, luxury villas, or custom glazing, our team delivers unmatched precision, quality, and architectural style.
                    </p>
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-cta-btn">
                        Get Free Consultation <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<script type="application/ld+json">
<?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
