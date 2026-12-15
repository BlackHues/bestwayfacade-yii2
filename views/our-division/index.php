<?php

/** @var yii\web\View $this */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Our Divisions - Bestway Group Companies | Bestway Facade Co.';

$root = Yii::$app->request->baseUrl;
$siteUrl = 'https://www.bestwayfc.com';
$pageUrl = $siteUrl . '/our-division';
$pageDescription = 'Explore Bestway Group divisions including Bestway Entertainment, Bestway Holidays, NILA Bestway Group, and Bestway Oilfields. Comprehensive solutions across diverse sectors.';
$pageImage = $siteUrl . '/assets/og/bestway-facade-dubai-no1.jpg';

// SEO Meta Tags
$this->registerMetaTag(['name' => 'description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'bestway group, bestway divisions, bestway companies UAE']);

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

$this->registerCssFile('https://unpkg.com/aos@2.3.4/dist/aos.css');
$this->registerJsFile('https://unpkg.com/aos@2.3.4/dist/aos.js', ['depends' => [yii\web\JqueryAsset::class]]);

$this->registerJs(<<<JS
if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 750, easing: 'ease-out-cubic', once: true, offset: 50 });
}
JS
);
?>

<main class="nova-page">
    <!-- 1. LIVE SKYLINE VIDEO MIST HERO -->
    <section class="nova-page-hero">
        <video class="nova-page-hero-video" autoplay muted loop playsinline preload="auto" poster="<?= Html::encode($root . '/assets/banners/bestwayfacade-divisions.jpg') ?>">
            <source src="<?= Html::encode($root . '/assets/video/skyline-tower.mp4') ?>" type="video/mp4">
        </video>
        <div class="nova-page-hero-mist"></div>
        <div class="nova-container">
            <div class="nova-page-hero-content">
                <h1 class="nova-page-title">Our <span>Divisions</span></h1>
                <p class="nova-page-lead">
                    Bestway Group is built on a foundation of excellence since 2001 — delivering trusted services across industrial, hospitality, and architectural sectors.
                </p>
            </div>
        </div>
    </section>

    <!-- 2. GROUP COMPANIES -->
    <section class="nova-section">
        <div class="nova-container">
            <div class="nova-section-header text-center" data-aos="fade-up">
                <h2 class="nova-heading">Bestway Group <span>Companies</span></h2>
                <p class="nova-lead mx-auto">Diverse ventures united by one vision of engineering quality, hospitality, and regional excellence.</p>
            </div>

            <div class="nova-divisions-grid">
                <div class="nova-division-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="nova-division-logo-box">
                        <?= Html::img($root . '/assets/logo/Bestway-Groups-Entertainment.png', ['alt' => 'Bestway Entertainment']) ?>
                    </div>
                    <div class="nova-division-body">
                        <h3>Bestway Entertainment</h3>
                        <p>Driving creative innovation in the entertainment sector with a commitment to engaging content and global audience reach.</p>
                    </div>
                </div>

                <div class="nova-division-card" data-aos="fade-up" data-aos-delay="90">
                    <div class="nova-division-logo-box">
                        <?= Html::img($root . '/assets/logo/Bestway-Groups-Holidays.png', ['alt' => 'Bestway Holidays']) ?>
                    </div>
                    <div class="nova-division-body">
                        <h3>Bestway Holidays Munnar</h3>
                        <p>Delivering memorable travel experiences through curated holiday packages, guided tours, and dedicated guest hospitality.</p>
                    </div>
                </div>

                <div class="nova-division-card" data-aos="fade-up" data-aos-delay="180">
                    <div class="nova-division-logo-box">
                        <?= Html::img($root . '/assets/logo/Bestway-Groups-NILA.png', ['alt' => 'NILA Bestway Group']) ?>
                    </div>
                    <div class="nova-division-body">
                        <h3>NILA Bestway Group</h3>
                        <p>Serving culinary excellence with authentic flavors, premium ingredients, and a welcoming ambiance for every guest.</p>
                    </div>
                </div>

                <div class="nova-division-card" data-aos="fade-up" data-aos-delay="270">
                    <div class="nova-division-logo-box">
                        <?= Html::img($root . '/assets/logo/Bestway-Groups-Oil.png', ['alt' => 'Bestway Oilfields']) ?>
                    </div>
                    <div class="nova-division-body">
                        <h3>Bestway Oilfields FZCO</h3>
                        <p>Leading stockists and suppliers of piping materials in the UAE, serving Offshore-Onshore, Petrochemical, Marine, and Power sectors across GCC &amp; MENA.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. OUR OFFICES -->
    <section class="nova-section" style="padding-top: 24px;">
        <div class="nova-container">
            <div class="nova-soft-surface">
                <div class="nova-section-header text-center" data-aos="fade-up">
                    <h2 class="nova-heading">Offices &amp; <span>Facilities</span></h2>
                    <p class="nova-lead mx-auto">Strategically located across Sharjah and Dubai to serve projects efficiently across the UAE.</p>
                </div>

                <div class="nova-offices-grid">
                    <!-- Corporate Office - Sharjah -->
                    <div class="nova-office-card" data-aos="fade-up" data-aos-delay="0">
                        <div class="nova-office-img">
                            <?= Html::img($root . '/assets/background-images/bestway-facade-headoffice.jpg', ['alt' => 'Corporate Office Sharjah']) ?>
                        </div>
                        <div class="nova-office-body">
                            <h3><i class="fas fa-briefcase"></i> Corporate Office - Sharjah</h3>
                            <div class="nova-office-row">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Industrial Area 7, Bestway Group Head Office, Sharjah - UAE</span>
                            </div>
                            <div class="nova-office-row">
                                <i class="fas fa-phone"></i>
                                <a href="tel:+97165300340">+971-6530-0340</a>
                            </div>
                            <div class="nova-office-row">
                                <i class="fas fa-globe"></i>
                                <a href="https://www.bestwayfc.com" target="_blank" rel="noopener noreferrer">www.bestwayfc.com</a>
                            </div>
                        </div>
                    </div>

                    <!-- Factory Address -->
                    <div class="nova-office-card" data-aos="fade-up" data-aos-delay="120">
                        <div class="nova-office-img">
                            <?= Html::img($root . '/assets/background-images/premium_photo-1742457812272-59ee605a4a26.jpg', ['alt' => 'Factory Address']) ?>
                        </div>
                        <div class="nova-office-body">
                            <h3><i class="fas fa-industry"></i> Factory Facility</h3>
                            <div class="nova-office-row">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Warehouse 02, 03 &amp; 04, Industrial Area 7, Sharjah - UAE</span>
                            </div>
                            <div class="nova-office-row">
                                <i class="fas fa-phone"></i>
                                <a href="tel:+97165300340">+971-6530-0340</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dubai Office -->
                    <div class="nova-office-card" data-aos="fade-up" data-aos-delay="240">
                        <div class="nova-office-img">
                            <?= Html::img($root . '/assets/background-images/top-facade-company-2025.jpg', ['alt' => 'Dubai Office']) ?>
                        </div>
                        <div class="nova-office-body">
                            <h3><i class="fas fa-building"></i> Dubai Office</h3>
                            <div class="nova-office-row">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Office 16 : 2019, Zabeel Street, Karama, Dubai - UAE</span>
                            </div>
                            <div class="nova-office-row">
                                <i class="fas fa-phone"></i>
                                <a href="tel:+97165300340">+971-6530-0340</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. CTA BANNER -->
    <section class="nova-section nova-cta-section">
        <div class="nova-container">
            <div class="nova-cta-banner" data-aos="fade-up">
                <?= Html::img($root . '/assets/slide/homepage-slide-03.webp', [
                    'alt' => 'Partner with Bestway Group',
                    'class' => 'nova-cta-bg nova-ken-burns-alt'
                ]) ?>
                <div class="nova-cta-gradient"></div>
                <div class="nova-cta-content">
                    <h2>Partner With<br>Bestway Group</h2>
                    <p>Connect with our Sharjah headquarters or Dubai office to discuss your upcoming architectural facade requirements.</p>
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-cta-btn">
                        Get In Touch <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
