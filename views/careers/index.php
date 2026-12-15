<?php

/** @var yii\web\View $this */
/** @var app\models\Career[] $careers */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Careers - Join Our Team | Bestway Facade Co.';

$root = Yii::$app->request->baseUrl;
$email = "hr@bestwayfc.com";
$siteUrl = 'https://www.bestwayfc.com';
$pageUrl = $siteUrl . '/careers';
$pageDescription = 'Join Bestway Facade Co. and build your career in the facade industry. Explore exciting job opportunities in aluminium fabrication, glazing, and architectural solutions in the UAE.';
$pageImage = $siteUrl . '/assets/og/bestway-facade-dubai-no1.jpg';

// SEO Meta Tags
$this->registerMetaTag(['name' => 'description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'facade jobs UAE, careers facade industry, facade company jobs Dubai']);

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
    <!-- 1. ARCHITECTURAL MIST HERO -->
    <section class="nova-page-hero">
        <?= Html::img($root . '/assets/slide/homepage-slide-05.webp', [
            'alt' => 'Careers at Bestway Facade Co. LLC',
            'class' => 'nova-page-hero-bg nova-ken-burns'
        ]) ?>
        <div class="nova-page-hero-mist"></div>
        <div class="nova-container">
            <div class="nova-page-hero-content">
                <h1 class="nova-page-title">Join Our <span>Team</span></h1>
                <p class="nova-page-lead">
                    Build your career with Bestway Facade Co. L.L.C — shaping iconic architectural envelopes across the UAE alongside industry specialists.
                </p>
                <div class="nova-hero-cta-row">
                    <a href="#open-positions" class="nova-pill-btn">
                        Open Positions <i class="fas fa-arrow-down"></i>
                    </a>
                    <a href="mailto:<?= Html::encode($email) ?>" class="nova-pill-btn-outline">
                        Send Your CV
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. OPEN POSITIONS -->
    <section class="nova-section" id="open-positions">
        <div class="nova-container">
            <div class="nova-section-header text-center" data-aos="fade-up">
                <h2 class="nova-heading">Explore <span>Opportunities</span></h2>
                <p class="nova-lead mx-auto">We welcome engineers, draftsmen, project supervisors, and skilled fabricators passionate about precision.</p>
            </div>

            <?php if (empty($careers)): ?>
                <div class="nova-soft-surface text-center" data-aos="fade-up">
                    <div class="nova-career-icon mx-auto"><i class="fas fa-briefcase"></i></div>
                    <h3 class="mb-2" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800;">No Open Positions Right Now</h3>
                    <p class="text-muted mb-0">We're always interested in hearing from talented professionals. Send your resume to <?= Html::encode($email) ?>.</p>
                </div>
            <?php else: ?>
                <div class="nova-careers-grid">
                    <?php foreach ($careers as $index => $career): ?>
                        <article class="nova-career-card" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 80 ?>">
                            <div class="nova-career-icon">
                                <i class="<?= Html::encode($career->icon ?: 'fas fa-briefcase') ?>"></i>
                            </div>
                            <h3><?= Html::encode($career->title) ?></h3>

                            <div class="nova-meta-chips">
                                <?php if ($career->location): ?>
                                    <span class="nova-chip">
                                        <i class="fas fa-map-marker-alt"></i> <?= Html::encode($career->location) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($career->experience_required): ?>
                                    <span class="nova-chip">
                                        <i class="fas fa-user-tie"></i> <?= Html::encode($career->experience_required) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if ($career->description): ?>
                                <div class="nova-career-desc">
                                    <?= nl2br(Html::encode($career->description)) ?>
                                </div>
                            <?php endif; ?>

                            <a href="mailto:<?= Html::encode($email) ?>?subject=Application for <?= urlencode($career->title) ?>&body=Dear Hiring Manager,%0D%0A%0D%0AI am interested in applying for the position of <?= urlencode($career->title) ?> at Bestway Facade Co. L.L.C.%0D%0A%0D%0APlease find my resume attached.%0D%0A%0D%0AThank you for your consideration.%0D%0A%0D%0ABest regards," class="nova-pill-btn w-100">
                                Apply Now <i class="fas fa-paper-plane"></i>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 3. GENERAL HR INQUIRIES CTA BANNER -->
    <section class="nova-section nova-cta-section">
        <div class="nova-container">
            <div class="nova-cta-banner" data-aos="fade-up">
                <?= Html::img($root . '/assets/slide/homepage-slide-02.webp', [
                    'alt' => 'General Career Inquiries',
                    'class' => 'nova-cta-bg nova-ken-burns-alt'
                ]) ?>
                <div class="nova-cta-gradient"></div>
                <div class="nova-cta-content">
                    <h2>Don't See Your<br>Exact Role?</h2>
                    <p>Send your portfolio or CV directly to our HR team and we'll reach out as soon as a matching opportunity opens.</p>
                    <a href="mailto:<?= Html::encode($email) ?>" class="nova-cta-btn">
                        <i class="fas fa-envelope"></i> <?= Html::encode($email) ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
