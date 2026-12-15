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

$this->registerCssFile('https://unpkg.com/aos@2.3.4/dist/aos.css');
$this->registerJsFile('https://unpkg.com/aos@2.3.4/dist/aos.js', ['depends' => [yii\web\JqueryAsset::class]]);

$partners = [
    "GEX_logo.png", "testlogo.png", "hm-logo.png", "aluk.webp", "logo.webp", "elite.png",
    "alumil.webp", "logo-reynaers.webp", "schueco-logo-data.webp", "gutmann.webp",
    "Hueck-By-Hydro_clear_space_web.jpg", "guardian.png", "OIP.jpeg", "logo_Giesse.png"
];

$this->registerJs(<<<JS
if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 750, easing: 'ease-out-cubic', once: true, offset: 50 });
}
JS
);
?>

<main class="nova-page">
    <!-- 1. ARCHITECTURAL MIST HERO -->
    <section class="nova-page-hero">
        <?= Html::img($root . '/assets/slide/homepage-slide-02.webp', [
            'alt' => 'About Bestway Facade Co. LLC',
            'class' => 'nova-page-hero-bg nova-ken-burns'
        ]) ?>
        <div class="nova-page-hero-mist"></div>
        <div class="nova-container">
            <div class="nova-page-hero-content">
                <h1 class="nova-page-title">About <span>Bestway</span></h1>
                <p class="nova-page-lead">
                    Redefining architectural spaces across the UAE with years of mastery in aluminium, steel, glazing, and precision facade engineering.
                </p>
                <div class="nova-hero-cta-row">
                    <a href="<?= Url::to(['/projects/index']) ?>" class="nova-pill-btn">
                        Explore Projects <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-pill-btn-outline">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. UAE ARCHITECTURAL HERITAGE FEATURE -->
    <section class="nova-section" style="padding-bottom: 36px;">
        <div class="nova-container">
            <div class="nova-uae-feature" data-aos="fade-up">
                <div class="nova-uae-copy">
                    <span class="nova-uae-quote-mark" aria-hidden="true">&ldquo;</span>
                    <h2 class="nova-uae-heading">Inspired by the <span>UAE Skyline</span></h2>
                    <p class="nova-uae-text">
                        We thank the UAE government for its continuous support and visionary real estate developments, creating remarkable opportunities for the facade industry. The UAE continues to inspire the architectural world with its wonders, becoming an <strong>&ldquo;encyclopedia of the facade industry.&rdquo;</strong>
                    </p>
                    <div class="nova-uae-metrics">
                        <div class="nova-uae-metric">
                            <strong>2001</strong>
                            <span>Group Heritage</span>
                        </div>
                        <div class="nova-uae-metric">
                            <strong>UAE</strong>
                            <span>Dubai &amp; Sharjah</span>
                        </div>
                        <div class="nova-uae-metric">
                            <strong>Turnkey</strong>
                            <span>Design to Handover</span>
                        </div>
                    </div>
                </div>
                <div class="nova-uae-visual">
                    <video autoplay muted loop playsinline preload="metadata" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-04.webp') ?>">
                        <source src="<?= Html::encode($root . '/assets/video/skyline-tower.mp4') ?>" type="video/mp4">
                    </video>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. MAJOR MACHINERIES (FULL UNCROPPED SHOWCASE) & AMBIENT VIDEO -->
    <section class="nova-section" style="padding-top: 24px; padding-bottom: 48px;">
        <div class="nova-container">
            <!-- Major Machineries Full Showcase -->
            <div class="nova-machinery-showcase" data-aos="fade-up">
                <div class="nova-section-header text-center mb-4">
                    <h2 class="nova-heading">Major <span>Machineries</span></h2>
                    <p class="nova-lead mx-auto">Equipped with precision European and industrial aluminium &amp; glazing fabrication machinery at our Sharjah facility.</p>
                </div>

                <div class="nova-machinery-frame">
                    <?= Html::img($root . '/assets/background-images/top-aluminium-company.webp', [
                        'alt' => 'Bestway Facade Major Machineries - CNC Double-Head Cutting, Manual Cutting, Milling, and Crimping Machines',
                        'class' => 'nova-machinery-img'
                    ]) ?>
                </div>

                <div class="nova-machinery-tags">
                    <div class="nova-machine-pill"><i class="fas fa-cogs"></i> CNC Double-Head Cutting</div>
                    <div class="nova-machine-pill"><i class="fas fa-cut"></i> Manual Cutting Machine</div>
                    <div class="nova-machine-pill"><i class="fas fa-tools"></i> Precision Milling Machine</div>
                    <div class="nova-machine-pill"><i class="fas fa-compress-arrows-alt"></i> Hydraulic Crimping Machine</div>
                </div>
            </div>

            <!-- Recreated Interactive Architectural Organization Chart -->
            <div class="nova-org-section mt-5" data-aos="fade-up" data-aos-delay="80">
                <div class="nova-section-header text-center mb-4">
                    <h2 class="nova-heading">Organization <span>Chart</span></h2>
                    <p class="nova-lead mx-auto">A disciplined leadership and engineering hierarchy ensuring seamless execution from estimation to site handover.</p>
                </div>

                <div class="nova-org-tree">
                    <!-- Tier 1: Executive -->
                    <div class="nova-org-tier">
                        <div class="nova-org-node is-exec">
                            <i class="fas fa-crown"></i>
                            <span>Board of Directors / CEO</span>
                        </div>
                    </div>
                    <div class="nova-org-connector-v"></div>

                    <!-- Tier 2: Senior Leadership -->
                    <div class="nova-org-tier nova-org-tier-2">
                        <div class="nova-org-branch">
                            <div class="nova-org-node is-lead">General Manager</div>
                            <div class="nova-org-connector-v is-short"></div>
                            <div class="nova-org-node is-sublead">Operations Manager</div>
                        </div>
                        <div class="nova-org-branch">
                            <div class="nova-org-node is-lead">Finance Manager</div>
                            <div class="nova-org-connector-v is-short"></div>
                            <div class="nova-org-node is-sublead">Accountant</div>
                        </div>
                    </div>
                    <div class="nova-org-connector-v"></div>

                    <!-- Tier 3: 5 Core Departments -->
                    <div class="nova-org-depts">
                        <div class="nova-org-dept">
                            <div class="nova-org-dept-head"><i class="fas fa-drafting-compass"></i> Pre-Engineering</div>
                            <ul>
                                <li>Sales Engineer</li>
                                <li>Estimation Engineer</li>
                                <li>Technical Engineer</li>
                                <li>Design Engineer</li>
                            </ul>
                        </div>

                        <div class="nova-org-dept">
                            <div class="nova-org-dept-head"><i class="fas fa-boxes"></i> Procurement</div>
                            <ul>
                                <li>Purchaser</li>
                                <li>Store Keeper</li>
                            </ul>
                        </div>

                        <div class="nova-org-dept">
                            <div class="nova-org-dept-head"><i class="fas fa-users-cog"></i> Administration</div>
                            <ul>
                                <li>Human Resource Manager</li>
                            </ul>
                        </div>

                        <div class="nova-org-dept">
                            <div class="nova-org-dept-head"><i class="fas fa-industry"></i> Production</div>
                            <ul>
                                <li>Factory Manager</li>
                                <li>Supervisor</li>
                                <li>Fabrication Workers</li>
                            </ul>
                        </div>

                        <div class="nova-org-dept">
                            <div class="nova-org-dept-head"><i class="fas fa-hard-hat"></i> Project</div>
                            <ul>
                                <li>Project Manager</li>
                                <li>Site Engineer</li>
                                <li>Site Foreman</li>
                                <li>Site Workers</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Cross-Department Quality & Safety Bar -->
                    <div class="nova-org-crossbar">
                        <div class="nova-org-cross-pill">
                            <i class="fas fa-shield-alt"></i>
                            <span><strong>HSE</strong> — Health, Safety &amp; Environment</span>
                        </div>
                        <div class="nova-org-cross-pill">
                            <i class="fas fa-check-double"></i>
                            <span><strong>QA / QC</strong> — Quality Assurance &amp; Control</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ambient Video Highlight Card -->
            <div class="nova-video-card mt-5" data-aos="fade-up" data-aos-delay="120">
                <video autoplay muted loop playsinline preload="metadata" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-01.webp') ?>">
                    <source src="<?= Html::encode($root . '/assets/video/slide-0.mp4') ?>" type="video/mp4">
                </video>
                <div class="nova-video-card-overlay">
                    <h3>Innovation, Quality &amp; Architectural Precision</h3>
                    <p>Backed by Bestway Group since 2001, our engineering and fabrication teams deliver enduring building envelopes for landmark commercial and residential developments.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. PHILOSOPHY + MISSION / VISION / VALUES -->
    <section class="nova-section">
        <div class="nova-container">
            <div class="nova-section-header text-center" data-aos="fade-up">
                <h2 class="nova-heading">Company <span>Philosophy</span></h2>
                <p class="nova-lead mx-auto">
                    Bestway Facade Co. L.L.C emphasizes Innovation, Quality &amp; Excellence — building lasting trust with clients through an experienced, dedicated workforce.
                </p>
            </div>

            <div class="nova-mvp-grid">
                <div class="nova-mvp-card is-soft" data-aos="fade-up" data-aos-delay="80">
                    <div class="nova-mvp-icon"><i class="fas fa-bullseye"></i></div>
                    <h3>Our Mission</h3>
                    <p>To exceed our customers' expectations by delivering high-quality Aluminium, Metal, Wood &amp; Glazing Systems with professionalism and commitment.</p>
                </div>

                <div class="nova-mvp-card is-blue" data-aos="fade-up" data-aos-delay="160">
                    <div class="nova-mvp-icon"><i class="fas fa-eye"></i></div>
                    <h3>Our Vision</h3>
                    <p>To be a top provider of Aluminium Glazed, Metal &amp; Wooden architectural systems in the region, known for quality and timely deliveries through stringent quality control.</p>
                </div>

                <div class="nova-mvp-card is-soft" data-aos="fade-up" data-aos-delay="240">
                    <div class="nova-mvp-icon"><i class="fas fa-star"></i></div>
                    <h3>Core Values</h3>
                    <ul class="nova-values-list">
                        <li><i class="fas fa-check-circle"></i><span>Deliver the highest structural and visual quality</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Complete every project safely and on schedule</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Continuous improvement with eco-conscious systems</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Prioritize long-term customer satisfaction</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. INFINITE PARTNER MARQUEE -->
    <section class="nova-section" style="padding-top: 24px;">
        <div class="nova-container">
            <div class="nova-section-header text-center" data-aos="fade-up">
                <h2 class="nova-heading">Our Trusted <span>Partners</span></h2>
                <p class="nova-lead mx-auto">Collaborating with world-leading European and international architectural system suppliers.</p>
            </div>

            <div class="nova-marquee-shell" data-aos="fade-up">
                <div class="nova-marquee-track">
                    <?php
                    $marqueePartners = array_merge($partners, $partners);
                    foreach ($marqueePartners as $partner):
                    ?>
                        <div class="nova-partner-pill">
                            <?= Html::img($root . '/assets/partners/' . $partner, [
                                'alt' => str_replace(['.png', '.webp', '.jpg', '.jpeg'], '', $partner) . ' Partner'
                            ]) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. CTA BANNER -->
    <section class="nova-section nova-cta-section">
        <div class="nova-container">
            <div class="nova-cta-banner" data-aos="fade-up">
                <?= Html::img($root . '/assets/slide/homepage-slide-01.webp', [
                    'alt' => 'Consult with Bestway Facade',
                    'class' => 'nova-cta-bg nova-ken-burns-alt'
                ]) ?>
                <div class="nova-cta-gradient"></div>
                <div class="nova-cta-content">
                    <h2>Build Your Next<br>Landmark With Us</h2>
                    <p>Speak with our facade engineers for bespoke curtainwall, glazing, and cladding solutions tailored to your architectural vision.</p>
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-cta-btn">
                        Get Free Consultation <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
