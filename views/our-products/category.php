<?php

/** @var yii\web\View $this */
/** @var app\models\Product|null $product */
/** @var string $categoryKey */

use yii\helpers\Url;
use yii\helpers\Html;

$root = Yii::$app->request->baseUrl;

// Build category payload from DB product or controller-provided fallback
if (!empty($product)) {
    $images = [];
    if (!empty($product->productImages)) {
        foreach ($product->productImages as $img) {
            $images[] = $img->image_path;
        }
    }
    if (empty($images) && $product->cover_image) {
        $images[] = $product->cover_image;
    }

    $features = [];
    if (!empty($product->productFeatures)) {
        foreach ($product->productFeatures as $feat) {
            $features[] = [
                'icon' => $feat->icon ?: 'fas fa-check-circle',
                'text' => $feat->title
            ];
        }
    }

    $category = [
        'title' => $product->name,
        'description' => $product->description ?: $product->short_description,
        'short_description' => $product->short_description,
        'images' => $images,
        'advantages' => $features
    ];
} elseif (empty($category)) {
    $category = [
        "title" => "Aluminium Glazed Curtainwall Systems",
        "short_description" => "Unitized, structural glazing, and capped curtainwall systems engineered for modern towers.",
        "description" => "High-performance curtainwall systems including Unitized, Structural Glazing, and Capped.",
        "images" => [
            "/assets/our-products/Aluminium Curtainwall Glazing/Capped Curtainwall System.jpg",
        ],
        "advantages" => [
            ["icon" => "fas fa-thermometer-half", "text" => "High-performance thermal insulation"],
            ["icon" => "fas fa-building", "text" => "Architectural modern aesthetic"],
            ["icon" => "fas fa-shield-alt", "text" => "Weather-resistant & durable"]
        ]
    ];
}

$productName = $category['title'] ?? 'Product Category';
$this->title = $productName . ' - Bestway Facade Co.';

$siteUrl = 'https://www.bestwayfc.com';
$pageUrl = $siteUrl . '/our-products/' . (!empty($product) ? $product->slug : ($categoryKey ?? ''));
$pageDescription = $category['description'] ?? 'Premium facade solution from Bestway Facade Co.';
$pageImage = $siteUrl . (!empty($category['images'][0]) ? $category['images'][0] : '/assets/og/bestway-facade-dubai-no1.jpg');

$this->registerMetaTag(['name' => 'description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => strtolower($productName) . ', facade products UAE, architectural solutions']);
$this->registerMetaTag(['property' => 'og:type', 'content' => 'product']);
$this->registerMetaTag(['property' => 'og:url', 'content' => $pageUrl]);
$this->registerMetaTag(['property' => 'og:title', 'content' => $this->title]);
$this->registerMetaTag(['property' => 'og:description', 'content' => $pageDescription]);
$this->registerMetaTag(['property' => 'og:image', 'content' => $pageImage]);
$this->registerLinkTag(['rel' => 'canonical', 'href' => $pageUrl]);

$this->registerCssFile('https://unpkg.com/aos@2.3.4/dist/aos.css');
$this->registerJsFile('https://unpkg.com/aos@2.3.4/dist/aos.js', ['depends' => [yii\web\JqueryAsset::class]]);
?>

<main class="nova-page">
    <!-- 1. ARCHITECTURAL MIST HERO -->
    <section class="nova-page-hero">
        <?= Html::img($root . (!empty($category['images'][0]) ? $category['images'][0] : '/assets/slide/homepage-slide-01.webp'), [
            'alt' => $category['title'],
            'class' => 'nova-page-hero-bg nova-ken-burns'
        ]) ?>
        <div class="nova-page-hero-mist"></div>
        <div class="nova-container">
            <div class="nova-page-hero-content">
                <h1 class="nova-page-title"><?= Html::encode($category['title']) ?></h1>
                <?php if (!empty($category['short_description'])): ?>
                    <p class="nova-page-lead"><?= Html::encode($category['short_description']) ?></p>
                <?php endif; ?>
                <div class="nova-hero-cta-row">
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-pill-btn">
                        Request Quote <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="<?= Url::to(['/our-products/index']) ?>" class="nova-pill-btn-outline">
                        <i class="fas fa-arrow-left me-1"></i> All Products
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. VISUAL SHOWCASE -->
    <?php if (!empty($category['images'])): ?>
        <section class="nova-section" style="padding-bottom: 40px;">
            <div class="nova-container">
                <div class="nova-section-header text-center" data-aos="fade-up">
                    <h2 class="nova-heading">Precision In <span>Every Detail</span></h2>
                </div>

                <div data-aos="fade-up" data-aos-delay="80">
                    <div class="nova-detail-main-img">
                        <img src="<?= Html::encode($root . $category['images'][0]) ?>" alt="<?= Html::encode($category['title']) ?>" id="mainImage">
                    </div>

                    <?php if (count($category['images']) > 1): ?>
                        <div class="nova-detail-thumbs">
                            <?php foreach ($category['images'] as $index => $image): ?>
                                <div class="nova-detail-thumb <?= $index === 0 ? 'active' : '' ?>" onclick="changeMainImage('<?= Html::encode($root . $image) ?>', this)">
                                    <img src="<?= Html::encode($root . $image) ?>" alt="<?= Html::encode($category['title']) ?> Thumbnail <?= $index + 1 ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- 3. OVERVIEW & KEY FEATURES -->
    <section class="nova-section" style="padding-top: 32px;">
        <div class="nova-container">
            <?php if (!empty($category['description'])): ?>
                <div class="nova-quote-card mb-5" data-aos="fade-up">
                    <p><?= nl2br(Html::encode($category['description'])) ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($category['advantages'])): ?>
                <div class="nova-section-header text-center" data-aos="fade-up">
                    <h2 class="nova-heading">Key <span>Features</span></h2>
                </div>

                <div class="nova-mvp-grid">
                    <?php foreach ($category['advantages'] as $index => $advantage): ?>
                        <div class="nova-mvp-card <?= ($index % 2 === 1) ? 'is-blue' : 'is-soft' ?>" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 80 ?>">
                            <div class="nova-mvp-icon">
                                <i class="<?= Html::encode($advantage['icon']) ?>"></i>
                            </div>
                            <h3 style="font-size: 1.12rem; margin-bottom: 0;"><?= Html::encode($advantage['text']) ?></h3>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 4. CTA BANNER -->
    <section class="nova-section nova-cta-section">
        <div class="nova-container">
            <div class="nova-cta-banner" data-aos="fade-up">
                <?= Html::img($root . '/assets/slide/homepage-slide-01.webp', [
                    'alt' => 'Consult with Bestway Facade',
                    'class' => 'nova-cta-bg nova-ken-burns-alt'
                ]) ?>
                <div class="nova-cta-gradient"></div>
                <div class="nova-cta-content">
                    <h2>Let's Build Something<br>Remarkable Together</h2>
                    <p>Planning a new development or need technical consultation? Our facade specialists are ready to bring your vision to life.</p>
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-cta-btn">
                        Get Free Consultation <i class="fas fa-arrow-right"></i>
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

window.changeMainImage = function(imageSrc, element) {
    var mainImage = document.getElementById('mainImage');
    if (mainImage) {
        mainImage.style.opacity = '0';
        setTimeout(function() {
            mainImage.src = imageSrc;
            mainImage.style.opacity = '1';
        }, 200);
    }
    document.querySelectorAll('.nova-detail-thumb').forEach(function(item) {
        item.classList.remove('active');
    });
    if (element) {
        element.classList.add('active');
    }
};
JS
);
?>
