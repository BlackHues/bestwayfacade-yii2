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

$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css');
$this->registerCssFile('https://unpkg.com/aos@2.3.1/dist/aos.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', ['depends' => [yii\web\JqueryAsset::class]]);
$this->registerJsFile('https://unpkg.com/aos@2.3.1/dist/aos.js', ['depends' => [yii\web\JqueryAsset::class]]);

$this->registerCss(<<<CSS
:root {
    --primary-color: #2A6C96;
    --primary-dark: #244d6e;
    --primary-light: #4a9bd8;
    --accent-color: #F4A300;
    --text-dark: #333;
    --text-light: #666;
    --bg-light: #f8f9fa;
}

body {
    font-family: 'Inria Sans', sans-serif;
}

/* Hero Banner */
.hero-banner {
    position: relative;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(42, 108, 150, 0.6)), 
                url('{$root}/assets/background-images/top-designs-windows.webp') center/cover no-repeat;
    color: #fff;
    padding: 120px 20px 80px;
    text-align: center;
    margin-top: 110px;
    z-index: 1;
    min-height: 50vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.hero-banner h1 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    color: #fff;
    font-family: 'Josefin Sans', sans-serif;
}

.hero-banner p {
    font-size: 1.2rem;
    opacity: 0.95;
    color: #fff;
    font-family: 'Inria Sans', sans-serif;
    max-width: 800px;
}

/* Divisions Section */
.divisions-section {
    padding: 100px 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-badge {
    display: inline-block;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: white;
    padding: 10px 25px;
    border-radius: 30px;
    font-size: 0.95rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
    font-family: 'Josefin Sans', sans-serif;
}

.section-title {
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 20px;
    font-family: 'Josefin Sans', sans-serif;
}

.section-subtitle {
    font-size: 1.2rem;
    color: var(--text-light);
    max-width: 700px;
    margin: 0 auto;
    font-family: 'Inria Sans', sans-serif;
}

/* Division Cards - Modern Design */
.division-card-modern {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
    border: 2px solid transparent;
    position: relative;
}

.division-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.division-card-modern:hover::before {
    transform: scaleX(1);
}

.division-card-modern:hover {
    transform: translateY(-12px);
    box-shadow: 0 15px 45px rgba(42, 108, 150, 0.2);
    border-color: rgba(42, 108, 150, 0.2);
}

.division-logo-wrapper {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    padding: 40px 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 220px;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.division-card-modern:hover .division-logo-wrapper {
    background: linear-gradient(135deg, rgba(42, 108, 150, 0.05) 0%, rgba(74, 155, 216, 0.05) 100%);
}

.division-logo-wrapper::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(42, 108, 150, 0.1) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.division-card-modern:hover .division-logo-wrapper::after {
    opacity: 1;
}

.division-logo {
    max-width: 100%;
    max-height: 140px;
    width: auto;
    height: auto;
    object-fit: contain;
    filter: grayscale(30%) opacity(0.9);
    transition: all 0.4s ease;
    position: relative;
    z-index: 1;
}

.division-card-modern:hover .division-logo {
    filter: grayscale(0%) opacity(1);
    transform: scale(1.1);
}

.division-card-body-modern {
    padding: 35px 30px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.division-card-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 15px;
    font-family: 'Josefin Sans', sans-serif;
    line-height: 1.3;
}

.division-card-description {
    font-size: 1rem;
    line-height: 1.7;
    color: var(--text-light);
    margin-bottom: 0;
    font-family: 'Inria Sans', sans-serif;
    flex-grow: 1;
}

/* Offices Section */
.offices-section {
    padding: 100px 20px;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
}

.office-card-modern {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
    border: 2px solid transparent;
    position: relative;
}

.office-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.office-card-modern:hover::before {
    transform: scaleX(1);
}

.office-card-modern:hover {
    transform: translateY(-12px);
    box-shadow: 0 15px 45px rgba(42, 108, 150, 0.2);
    border-color: rgba(42, 108, 150, 0.2);
}

.office-image-wrapper {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.office-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.office-card-modern:hover .office-image {
    transform: scale(1.1);
}

.office-image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(42, 108, 150, 0.8) 0%, rgba(36, 77, 110, 0.9) 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.office-card-modern:hover .office-image-overlay {
    opacity: 1;
}

.office-overlay-icon {
    font-size: 3rem;
    color: white;
}

.office-card-body-modern {
    padding: 35px 30px;
}

.office-card-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 25px;
    font-family: 'Josefin Sans', sans-serif;
    display: flex;
    align-items: center;
    gap: 10px;
}

.office-card-title i {
    font-size: 1.3rem;
    color: var(--accent-color);
}

.contact-info-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.contact-info-item:hover {
    background: #e9ecef;
    border-left-color: var(--primary-color);
    transform: translateX(5px);
}

.contact-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: white;
    border-radius: 10px;
    flex-shrink: 0;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.contact-info-item:hover .contact-icon {
    transform: scale(1.1) rotate(5deg);
}

.contact-text {
    flex: 1;
    font-size: 0.95rem;
    line-height: 1.6;
    color: var(--text-dark);
    font-family: 'Inria Sans', sans-serif;
}

.contact-text a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.contact-text a:hover {
    color: var(--primary-light);
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-banner h1 {
        font-size: 2.8rem;
    }
    
    .section-title {
        font-size: 2.3rem;
    }
    
    .division-logo-wrapper {
        min-height: 180px;
        padding: 30px 20px;
    }
    
    .division-logo {
        max-height: 120px;
    }
}

@media (max-width: 768px) {
    .divisions-section,
    .offices-section {
        padding: 80px 20px;
    }
    
    .hero-banner {
        padding: 80px 20px 60px;
    }
    
    .hero-banner h1 {
        font-size: 2.3rem;
    }
    
    .hero-banner p {
        font-size: 1.1rem;
    }
    
    .section-header {
        margin-bottom: 40px;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .section-subtitle {
        font-size: 1.1rem;
    }
    
    .division-card-body-modern,
    .office-card-body-modern {
        padding: 25px 20px;
    }
    
    .division-card-title,
    .office-card-title {
        font-size: 1.3rem;
    }
    
    .office-image-wrapper {
        height: 200px;
    }
}

@media (max-width: 576px) {
    .hero-banner h1 {
        font-size: 2rem;
    }
    
    .section-title {
        font-size: 1.75rem;
    }
    
    .division-logo-wrapper {
        min-height: 150px;
        padding: 25px 15px;
    }
    
    .division-logo {
        max-height: 100px;
    }
    
    .contact-info-item {
        padding: 12px;
    }
}
CSS
);

$this->registerJs(<<<JS
AOS.init({
    duration: 800,
    once: true,
    offset: 100
});
JS
);
?>

<!-- Hero Banner Section -->
<section class="hero-banner">
    <h1 class="animate__animated animate__fadeInDown">Our Divisions</h1>
    <p class="animate__animated animate__fadeInUp animate__delay-1s">Bestway Group is built on a foundation of excellence, providing services across diverse sectors for global success.</p>
</section>

<!-- Divisions Section -->
<section class="divisions-section">
    <div class="container">
        <div class="section-header animate__animated animate__fadeInDown">
            <span class="section-badge">Our Network</span>
            <h2 class="section-title">Other Group Companies</h2>
            <p class="section-subtitle">Part of the Bestway Group – Diverse Ventures, Unified Vision.</p>
        </div>
        
        <div class="row g-4">
            <!-- Bestway Entertainment -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="division-card-modern animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="0">
                    <div class="division-logo-wrapper">
                        <?= Html::img($root . '/assets/logo/Bestway-Groups-Entertainment.png', ['class' => 'division-logo', 'alt' => 'Bestway Entertainment']) ?>
                    </div>
                    <div class="division-card-body-modern">
                        <h5 class="division-card-title">Bestway Entertainment</h5>
                        <p class="division-card-description">Driving creative innovation in the entertainment sector with a commitment to engaging content and a global audience reach.</p>
                    </div>
                </div>
            </div>
            
            <!-- Bestway Holidays -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="division-card-modern animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="100">
                    <div class="division-logo-wrapper">
                        <?= Html::img($root . '/assets/logo/Bestway-Groups-Holidays.png', ['class' => 'division-logo', 'alt' => 'Bestway Holidays']) ?>
                    </div>
                    <div class="division-card-body-modern">
                        <h5 class="division-card-title">Bestway Holidays Munnar</h5>
                        <p class="division-card-description">Delivering memorable travel experiences through curated holiday packages, guided tours, and exceptional customer service across global destinations.</p>
                    </div>
                </div>
            </div>
            
            <!-- NILA Bestway Group -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="division-card-modern animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="200">
                    <div class="division-logo-wrapper">
                        <?= Html::img($root . '/assets/logo/Bestway-Groups-NILA.png', ['class' => 'division-logo', 'alt' => 'NILA Bestway Group']) ?>
                    </div>
                    <div class="division-card-body-modern">
                        <h5 class="division-card-title">NILA Bestway Group</h5>
                        <p class="division-card-description">Serving culinary excellence with a focus on authentic flavors, premium ingredients, and a welcoming ambiance for every guest.</p>
                    </div>
                </div>
            </div>
            
            <!-- Bestway Oilfields -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="division-card-modern animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="300">
                    <div class="division-logo-wrapper">
                        <?= Html::img($root . '/assets/logo/Bestway-Groups-Oil.png', ['class' => 'division-logo', 'alt' => 'Bestway Oilfields']) ?>
                    </div>
                    <div class="division-card-body-modern">
                        <h5 class="division-card-title">Bestway Oilfields FZCO</h5>
                        <p class="division-card-description">One of the leading stockists and suppliers of piping materials in the UAE, serving Offshore-Onshore, Petrochemical, Drilling, Marine, and Power sectors. Headquartered in Dubai, with branches in Sharjah and representative offices across the GCC and MENA region.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Offices Section -->
<section class="offices-section">
    <div class="container">
        <div class="section-header animate__animated animate__fadeInDown">
            <span class="section-badge">Our Locations</span>
            <h2 class="section-title">Our Offices</h2>
            <p class="section-subtitle">Strategically located to serve our global clientele efficiently.</p>
        </div>
        
        <div class="row justify-content-center g-4">
            <!-- Corporate Office - Sharjah -->
            <div class="col-lg-4 col-md-6">
                <div class="office-card-modern animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="0">
                    <div class="office-image-wrapper">
                        <?= Html::img($root . '/assets/background-images/bestway-facade-headoffice.jpg', ['class' => 'office-image', 'alt' => 'Corporate Office Sharjah']) ?>
                        <div class="office-image-overlay">
                            <i class="fas fa-building office-overlay-icon"></i>
                        </div>
                    </div>
                    <div class="office-card-body-modern">
                        <h5 class="office-card-title">
                            <i class="fas fa-briefcase"></i>
                            Corporate Office - Sharjah
                        </h5>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                Industrial Area 7,<br>Bestway Group Head Office,<br>Sharjah - United Arab Emirates
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                <a href="tel:+97165300340">+971-6530-0340</a>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-globe"></i>
                            </div>
                            <div class="contact-text">
                                <a href="https://www.bestwayfc.com" target="_blank" rel="noopener noreferrer">www.bestwayfc.com</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Factory Address -->
            <div class="col-lg-4 col-md-6">
                <div class="office-card-modern animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="200">
                    <div class="office-image-wrapper">
                        <?= Html::img($root . '/assets/background-images/premium_photo-1742457812272-59ee605a4a26.jpg', ['class' => 'office-image', 'alt' => 'Factory Address']) ?>
                        <div class="office-image-overlay">
                            <i class="fas fa-industry office-overlay-icon"></i>
                        </div>
                    </div>
                    <div class="office-card-body-modern">
                        <h5 class="office-card-title">
                            <i class="fas fa-warehouse"></i>
                            Factory Address
                        </h5>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                Ware House - 02, 03 & 04,<br>Industrial Area 7,<br>Sharjah - United Arab Emirates
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                <a href="tel:+97165300340">+971-6530-0340</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Dubai Office -->
            <div class="col-lg-4 col-md-6">
                <div class="office-card-modern animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="400">
                    <div class="office-image-wrapper">
                        <?= Html::img($root . '/assets/background-images/top-facade-company-2025.jpg', ['class' => 'office-image', 'alt' => 'Dubai Office']) ?>
                        <div class="office-image-overlay">
                            <i class="fas fa-city office-overlay-icon"></i>
                        </div>
                    </div>
                    <div class="office-card-body-modern">
                        <h5 class="office-card-title">
                            <i class="fas fa-building"></i>
                            Dubai Office
                        </h5>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                Office 16 : 2019,<br>Zabeel Street, Karama,<br>Dubai - United Arab Emirates
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                <a href="tel:+97165300340">+971-6530-0340</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
