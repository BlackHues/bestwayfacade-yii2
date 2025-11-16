<?php

/** @var yii\web\View $this */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'About Us - Bestway Facade Co. L.L.C';

$root = Yii::$app->request->baseUrl;
$siteUrl = 'https://www.bestwayfc.com';
$pageUrl = $siteUrl . '/aboutus';
$pageDescription = 'Learn about Bestway Facade Co. L.L.C - A rapidly emerging facade company in the UAE specializing in high-quality aluminium, steel, glazing, and wooden fabrication. Established in 2001.';
$pageImage = $siteUrl . '/assets/og/bestway-facade-dubai-no1.jpg';

// SEO Meta Tags
$this->registerMetaTag(['name' => 'description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'about bestway facade, facade company UAE, aluminium fabrication Dubai, facade contractors, bestway group']);

// Open Graph
$this->registerMetaTag(['property' => 'og:type', 'content' => 'website']);
$this->registerMetaTag(['property' => 'og:url', 'content' => $pageUrl]);
$this->registerMetaTag(['property' => 'og:title', 'content' => $this->title]);
$this->registerMetaTag(['property' => 'og:description', 'content' => $pageDescription]);
$this->registerMetaTag(['property' => 'og:image', 'content' => $pageImage]);

// Twitter Card
$this->registerMetaTag(['name' => 'twitter:card', 'content' => 'summary_large_image']);
$this->registerMetaTag(['name' => 'twitter:url', 'content' => $pageUrl]);
$this->registerMetaTag(['name' => 'twitter:title', 'content' => $this->title]);
$this->registerMetaTag(['name' => 'twitter:description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'twitter:image', 'content' => $pageImage]);

// Canonical
$this->registerLinkTag(['rel' => 'canonical', 'href' => $pageUrl]);

$this->registerCssFile('styles/aboutus.css', ['depends' => [app\assets\AppAsset::class]]);
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css');
$this->registerCssFile('https://unpkg.com/aos@2.3.1/dist/aos.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');
$this->registerJsFile('https://unpkg.com/aos@2.3.1/dist/aos.js', ['depends' => [yii\web\JqueryAsset::class]]);

$partners = [
    "GEX_logo.png", "testlogo.png", "hm-logo.png", "aluk.webp", "logo.webp", "elite.png",
    "alumil.webp", "logo-reynaers.webp", "schueco-logo-data.webp", "gutmann.webp",
    "Hueck-By-Hydro_clear_space_web.jpg", "guardian.png", "OIP.jpeg", "logo_Giesse.png"
];

$this->registerJs(<<<JS
AOS.init({
    duration: 800,
    once: true
});
JS
);
?>

<!-- Hero Banner Section -->
<section class="hero-banner" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(42, 108, 150, 0.6)), url('<?= $root ?>/assets/background-images/top-aluminium-louvers.webp') center/cover no-repeat; color: #fff; text-align: center; padding: 120px 20px 80px; margin-top: 110px; position: relative; z-index: 1; min-height: 50vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
    <h1 class="animate__animated animate__fadeInDown" style="font-size: 48px; font-weight: 700; margin-bottom: 10px; color: #fff;">About Us</h1>
    <p class="animate__animated animate__fadeInUp animate__delay-1s" style="font-size: 18px; opacity: 0.9; color: #fff;">Redefining Spaces with <strong style="color: #fff;">Years of Mastery</strong> in Facade Design!</p>
</section>

<!-- UAE Support Section -->
<section class="uae-support-section">
    <div class="container">
        <div class="uae-support-text animate__animated animate__fadeInUp">
            <p>
                We thank the UAE government for its continuous support and for providing various new developments in the real estate sector, creating immense opportunities for the facade industry. The UAE continues to inspire the architectural world with its wonders, becoming an 
                <strong>"encyclopedia of the facade industry."</strong>
            </p>
        </div>
    </div>
</section>

<!-- Image Gallery Section - Simple Column Display -->
<section class="image-gallery-section">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-lg-6">
                <?= Html::img($root . '/assets/background-images/top-aluminium-company.webp', ['alt' => 'Bestway Facade - Top Aluminium Company', 'class' => 'gallery-image-simple w-100']) ?>
            </div>
            <div class="col-lg-6">
                <?= Html::img($root . '/assets/background-images/top-glass-company.webp', ['alt' => 'Bestway Facade - Top Glass Company', 'class' => 'gallery-image-simple w-100']) ?>
            </div>
        </div>
    </div>
</section>

<!-- Philosophy Section -->
<section class="about-philosophy-section">
    <div class="container">
        <div class="philosophy-content animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-duration="800">
            <div class="section-badge">Our Foundation</div>
            <h1 class="section-title">Company Philosophy</h1>
            <p class="section-text">Bestway Facade Co. L.L.C recognizes and emphasizes our core values of Innovation, Quality & Excellence. We build trust and long-lasting relationships with our clients through an experienced and well-trained workforce.</p>
        </div>
    </div>
</section>

<!-- Mission, Vision, Values Section - Modern Cards -->
<section class="mvp-section">
    <div class="container">
        <div class="row g-4">
            <!-- Mission Card -->
            <div class="col-lg-4 col-md-6">
                <div class="mvp-card mission-card animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-icon-wrapper">
                        <div class="card-icon mission-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div class="icon-ring"></div>
                    </div>
                    <h2 class="card-title">Our Mission</h2>
                    <p class="card-description">To exceed our customers' expectations by delivering high-quality Aluminium, Metal, Wood & Glazing Systems with professionalism and commitment.</p>
                    <div class="card-decoration"></div>
                </div>
            </div>

            <!-- Vision Card -->
            <div class="col-lg-4 col-md-6">
                <div class="mvp-card vision-card animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-icon-wrapper">
                        <div class="card-icon vision-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="icon-ring"></div>
                    </div>
                    <h2 class="card-title">Our Vision</h2>
                    <p class="card-description">To be a top provider of Aluminium Glazed Metal & Wooden products in the region, known for quality and timely deliveries through stringent quality control.</p>
                    <div class="card-decoration"></div>
                </div>
            </div>

            <!-- Core Values Card -->
            <div class="col-lg-4 col-md-6">
                <div class="mvp-card values-card animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-icon-wrapper">
                        <div class="card-icon values-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="icon-ring"></div>
                    </div>
                    <h2 class="card-title">Core Values</h2>
                    <ul class="values-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Deliver the best quality</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Complete projects on time</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Continuous improvement with safety & eco-consciousness</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Prioritize customer satisfaction</span>
                        </li>
                    </ul>
                    <div class="card-decoration"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section - Infinite Slider -->
<section class="partners-section">
    <div class="container">
        <div class="partners-header animate__animated animate__fadeInDown">
            <h2 class="partners-title">Our Trusted Partners</h2>
            <p class="partners-subtitle">Collaborating with industry leaders worldwide</p>
        </div>
    </div>
    <div class="partners-slider-wrapper">
        <div class="partners-slider-track" id="partnersSlider">
            <?php 
            // Duplicate partners for seamless loop
            $duplicatedPartners = array_merge($partners, $partners, $partners);
            foreach ($duplicatedPartners as $partner): 
            ?>
                <div class="partner-item">
                    <div class="partner-logo-wrapper">
                        <?= Html::img($root . '/assets/partners/' . $partner, ['class' => 'partner-logo', 'alt' => str_replace(['.png', '.webp', '.jpg', '.jpeg'], '', $partner) . ' Partner']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
