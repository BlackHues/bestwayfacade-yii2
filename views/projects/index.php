<?php

/** @var yii\web\View $this */
/** @var app\models\Project[] $projects */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Our Projects - Facade Projects Portfolio | Bestway Facade Co.';

$root = Yii::$app->request->baseUrl;
$siteUrl = 'https://www.bestwayfc.com';
$pageUrl = $siteUrl . '/projects';
$pageDescription = 'View our portfolio of completed facade projects across the UAE. Engineering iconic façades with precision and modern aesthetics for commercial and residential buildings.';
$pageImage = $siteUrl . '/assets/og/bestway-facade-dubai-no1.jpg';

// SEO Meta Tags
$this->registerMetaTag(['name' => 'description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'facade projects UAE, completed projects, facade portfolio, architectural projects Dubai']);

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
?>

<main class="nova-page">
    <!-- 1. AMBIENT VIDEO ARCHITECTURAL MIST HERO -->
    <section class="nova-page-hero">
        <video class="nova-page-hero-video" autoplay muted loop playsinline preload="auto" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-03.webp') ?>">
            <source src="<?= Html::encode($root . '/assets/video/slide-0.mp4') ?>" type="video/mp4">
        </video>
        <div class="nova-page-hero-mist"></div>
        <div class="nova-container">
            <div class="nova-page-hero-content">
                <h1 class="nova-page-title">Iconic <span>Projects</span></h1>
                <p class="nova-page-lead">
                    Design-driven cladding, curtainwalls, and architectural glazing delivered with precision across landmark developments in the UAE.
                </p>
                <div class="nova-hero-cta-row">
                    <a href="#projects" class="nova-pill-btn">
                        Explore Portfolio <i class="fas fa-arrow-down"></i>
                    </a>
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-pill-btn-outline">
                        Start a Project
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. EDITORIAL PROJECTS LIST -->
    <section class="nova-section" id="projects">
        <div class="nova-container">
            <div class="nova-section-header text-center" data-aos="fade-up">
                <h2 class="nova-heading">Featured <span>Portfolio</span></h2>
                <p class="nova-lead mx-auto">Click any project to expand its architectural gallery and explore our facade craftsmanship up close.</p>
            </div>

            <?php if (empty($projects)): ?>
                <div class="nova-soft-surface text-center">
                    <h3 class="mb-2">No projects available yet</h3>
                    <p class="text-muted mb-0">Please check back soon for our latest completed architectural works.</p>
                </div>
            <?php else: ?>
                <?php
                $index = 0;
                foreach ($projects as $project):
                    $index++;
                    $isEven = $index % 2 === 0;
                ?>
                    <article class="nova-project-card <?= $isEven ? 'is-reversed' : '' ?>" data-aos="fade-up" data-aos-delay="<?= min(($index - 1) * 80, 240) ?>">
                        <div class="nova-project-main">
                            <div class="nova-project-media project-toggle" data-target="#project<?= $project->id ?>">
                                <?php if ($project->main_image): ?>
                                    <?= Html::img($root . $project->main_image, ['alt' => $project->title]) ?>
                                <?php else: ?>
                                    <?= Html::img($root . '/assets/projects/main.jpg', ['alt' => $project->title]) ?>
                                <?php endif; ?>
                                <div class="nova-project-media-caption">
                                    <h3><?= Html::encode($project->title) ?></h3>
                                </div>
                            </div>

                            <div class="nova-project-info">
                                <div class="nova-meta-chips">
                                    <?php if ($project->location): ?>
                                        <span class="nova-chip">
                                            <i class="fas fa-map-marker-alt"></i> <?= Html::encode($project->location) ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($project->project_type): ?>
                                        <span class="nova-chip is-solid">
                                            <?= Html::encode($project->project_type) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <h4><?= Html::encode($project->subtitle ?: $project->title) ?></h4>

                                <?php if ($project->description): ?>
                                    <p><?= nl2br(Html::encode($project->description)) ?></p>
                                <?php endif; ?>

                                <div>
                                    <button type="button" class="nova-pill-btn project-toggle" data-target="#project<?= $project->id ?>" style="border: none; cursor: pointer;">
                                        View Gallery <i class="fas fa-images"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Expandable Gallery Drawer -->
                        <div class="nova-project-drawer" id="project<?= $project->id ?>">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <h4 class="mb-0" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; color: #111827;">
                                        <?= Html::encode($project->title) ?>
                                    </h4>
                                </div>
                                <button type="button" class="nova-pill-btn-outline project-toggle" data-target="#project<?= $project->id ?>" style="padding: 8px 18px; font-size: 0.84rem; cursor: pointer;">
                                    Close <i class="fas fa-xmark ms-1"></i>
                                </button>
                            </div>

                            <div class="nova-project-gallery-grid">
                                <?php if (!empty($project->projectImages)): ?>
                                    <?php foreach ($project->projectImages as $image): ?>
                                        <div class="nova-project-gallery-item">
                                            <?= Html::img($root . $image->image_path, ['alt' => $image->alt_text ?: $project->title]) ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php elseif ($project->main_image): ?>
                                    <div class="nova-project-gallery-item">
                                        <?= Html::img($root . $project->main_image, ['alt' => $project->title]) ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted mb-0">No gallery images available.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- 2B. FACADE MOTION HIGHLIGHTS -->
    <section class="nova-section" style="padding-top: 10px; padding-bottom: 44px;">
        <div class="nova-container">
            <div class="nova-section-header text-center" data-aos="fade-up">
                <h2 class="nova-heading">Facades <span>In Motion</span></h2>
                <p class="nova-lead mx-auto">Architectural glass, structural precision, and contemporary skyline aesthetics.</p>
            </div>
            <div class="nova-video-reel-grid" style="grid-template-columns: repeat(2, 1fr);">
                <div class="nova-video-card" style="min-height: 300px;" data-aos="fade-up">
                    <video autoplay muted loop playsinline preload="metadata" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-02.webp') ?>">
                        <source src="<?= Html::encode($root . '/assets/video/glass-facade-2.mp4') ?>" type="video/mp4">
                    </video>
                    <div class="nova-video-card-overlay">
                        <h3>Structural Glazing &amp; Curtainwalls</h3>
                        <p>Precision-engineered glass elevations built for UAE climate performance.</p>
                    </div>
                </div>
                <div class="nova-video-card" style="min-height: 300px;" data-aos="fade-up" data-aos-delay="120">
                    <video autoplay muted loop playsinline preload="metadata" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-03.webp') ?>">
                        <source src="<?= Html::encode($root . '/assets/video/skyline-tower.mp4') ?>" type="video/mp4">
                    </video>
                    <div class="nova-video-card-overlay">
                        <h3>Landmark Commercial &amp; Residential</h3>
                        <p>Turnkey facade design, CNC fabrication, and certified on-site installation.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. CTA BANNER -->
    <section class="nova-section nova-cta-section">
        <div class="nova-container">
            <div class="nova-cta-banner" data-aos="fade-up">
                <?= Html::img($root . '/assets/slide/homepage-slide-02.webp', [
                    'alt' => 'Discuss Your Facade Project',
                    'class' => 'nova-cta-bg nova-ken-burns-alt'
                ]) ?>
                <div class="nova-cta-gradient"></div>
                <div class="nova-cta-content">
                    <h2>Have A Project<br>In Mind?</h2>
                    <p>Let our engineering team prepare technical proposals, drawings, and material samples for your upcoming development.</p>
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-cta-btn">
                        Request Consultation <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
$this->registerJs(<<<JS
if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 750, easing: 'ease-out-cubic', once: true, offset: 50 });
}

document.querySelectorAll('.project-toggle').forEach(function(item) {
    item.addEventListener('click', function() {
        var target = document.querySelector(item.getAttribute('data-target'));
        if (!target) return;

        var isOpen = target.classList.contains('active');
        document.querySelectorAll('.nova-project-drawer').forEach(function(section) {
            section.classList.remove('active');
        });

        if (!isOpen) {
            target.classList.add('active');
            setTimeout(function() {
                target.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 250);
        }
    });
});
JS
);
?>
