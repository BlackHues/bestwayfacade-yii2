<?php

/** @var yii\web\View $this */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Our Products - Premium Facade Solutions | Bestway Facade Co.';

$root = Yii::$app->request->baseUrl;
$siteUrl = 'https://www.bestwayfc.com';
$pageUrl = $siteUrl . '/our-products';
$pageDescription = 'Explore our premium facade products including aluminium curtainwall systems, glass facades, cladding works, doors & windows, skylights, and specialized architectural solutions in the UAE.';
$pageImage = $siteUrl . '/assets/og/bestway-facade-dubai-no1.jpg';

// SEO Meta Tags
$this->registerMetaTag(['name' => 'description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'facade products UAE, aluminium curtainwall, glass facades, cladding systems, facade solutions Dubai']);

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

// Collect all unique categories
$allCategories = [];
$allProducts = [];

if (!empty($productsByCategory)) {
    foreach ($productsByCategory as $categoryName => $categoryProducts) {
        if (!in_array($categoryName, $allCategories)) {
            $allCategories[] = $categoryName;
        }
        foreach ($categoryProducts as $product) {
            $allProducts[] = $product;
        }
    }
}

$fallbackCategories = [
    "Aluminium Glazed Curtainwall Systems" => ["slug" => "curtainwall"],
    "Aluminium Glazed Doors & Windows" => ["slug" => "doors-windows"],
    "Aluminium Decorative Box & Louvers" => ["slug" => "louvers"],
    "Aluminium Skylights & Canopies" => ["slug" => "skylights"],
    "Glass Handrails & Balustrades" => ["slug" => "handrails"],
    "Frameless Glass Partitions" => ["slug" => "glass-partitions"],
    "Aluminium Kitchen Cabinets" => ["slug" => "kitchen-cabinets"],
    "Fire-rated & Soundproof Windows" => ["slug" => "fire-rated"],
    "Spider Glazing System" => ["slug" => "spider-glazing"],
    "Wooden Decorative Panels" => ["slug" => "wood-panels"],
    "Aluminium Composite Panel Cladding" => ["slug" => "aluminium-composite"],
];

if (empty($allCategories) && !empty($fallbackCategories)) {
    $allCategories = array_keys($fallbackCategories);
}

$categoryImages = [
    "Aluminium Glazed Curtainwall Systems" => $root . "/assets/our-products/Aluminium Curtainwall Glazing/Capped Curtainwall System.jpg",
    "Aluminium Glazed Doors & Windows" => $root . "/assets/our-products/Aluminium GLazed Doors & Windows/Aluminium Glazed Doors & Windows - Cover Page.jpg",
    "Aluminium Decorative Box & Louvers" => $root . "/assets/our-products/Aluminium Louvers/Aluminium Decorative Louver.jpg",
    "Aluminium Skylights & Canopies" => $root . "/assets/our-products/Aluminium Glass Skylight/Aluminium Glass Skylights.jpg",
    "Glass Handrails & Balustrades" => $root . "/assets/our-products/Glass Handrails & Balustrades/SS Stud Type Glass Handrails.jpg",
    "Frameless Glass Partitions" => $root . "/assets/our-products/Frameless Glass Partitions/Cover Page.jpg",
    "Aluminium Kitchen Cabinets" => $root . "/assets/our-products/Kitchen Cabinet Works/Cover Page.jpg",
    "Fire-rated & Soundproof Windows" => $root . "/assets/our-products/Fire-rated & Bullet Proof Windows & Doors/Cover Page.jpg",
    "Spider Glazing System" => $root . "/assets/our-products/Spider Glass System/Spider Glazing - Cover Page.jpg",
    "Wooden Decorative Panels" => $root . "/assets/our-products/Specialized Aluminium Decoration Work/Cover Page.jpg",
    "Aluminium Composite Panel Cladding" => $root . "/assets/our-products/ACP - Aluminium Composite Panel Cladding Works/ACP Canopy Cladding.jpg"
];

$selectedCategory = Yii::$app->request->get('category', '');

$displayProducts = $allProducts;
if (!empty($selectedCategory) && !empty($productsByCategory)) {
    if (isset($productsByCategory[$selectedCategory])) {
        $displayProducts = $productsByCategory[$selectedCategory];
    }
}
?>

<main class="nova-page">
    <!-- 1. LIVE ARCHITECTURAL VIDEO MIST HERO -->
    <section class="nova-page-hero">
        <video class="nova-page-hero-video" autoplay muted loop playsinline preload="auto" poster="<?= Html::encode($root . '/assets/slide/homepage-slide-04.webp') ?>">
            <source src="<?= Html::encode($root . '/assets/video/glass-facade-1.mp4') ?>" type="video/mp4">
        </video>
        <div class="nova-page-hero-mist"></div>
        <div class="nova-container">
            <div class="nova-page-hero-content">
                <h1 class="nova-page-title">Our <span>Products</span></h1>
                <p class="nova-page-lead">
                    Engineered aluminium curtainwalls, glazing systems, cladding, skylights, and bespoke architectural solutions crafted for modern spaces.
                </p>
            </div>
        </div>
    </section>

    <!-- 2. PRODUCTS CATALOG -->
    <section class="nova-section">
        <div class="nova-container">
            <div class="nova-products-layout">
                <!-- Left Sticky Filter Panel -->
                <aside class="nova-filter-panel" data-aos="fade-up">
                    <h3><i class="fas fa-sliders-h"></i> Categories</h3>
                    <div class="nova-filter-list">
                        <label class="nova-filter-option <?= empty($selectedCategory) ? 'is-active' : '' ?>">
                            <input type="radio" name="category" value="" <?= empty($selectedCategory) ? 'checked' : '' ?> onchange="filterProducts()">
                            <span>All Products</span>
                        </label>
                        <?php foreach ($allCategories as $category): ?>
                            <label class="nova-filter-option <?= $selectedCategory === $category ? 'is-active' : '' ?>">
                                <input type="radio" name="category" value="<?= Html::encode($category) ?>" <?= $selectedCategory === $category ? 'checked' : '' ?> onchange="filterProducts()">
                                <span><?= Html::encode($category) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </aside>

                <!-- Right Product Cards Grid -->
                <div>
                    <div class="nova-products-topbar" data-aos="fade-up">
                        <h2><?= !empty($selectedCategory) ? Html::encode($selectedCategory) : 'All Architectural Systems' ?></h2>
                        <span class="nova-chip">
                            <i class="fas fa-cubes"></i>
                            <?= count($displayProducts) ?: count($fallbackCategories) ?> System<?= (count($displayProducts) ?: count($fallbackCategories)) !== 1 ? 's' : '' ?>
                        </span>
                    </div>

                    <div class="nova-products-grid">
                        <?php if (!empty($displayProducts)): ?>
                            <?php foreach ($displayProducts as $index => $product): ?>
                                <article class="nova-product-card" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 70 ?>">
                                    <div class="nova-product-media">
                                        <?php if ($product->cover_image): ?>
                                            <?= Html::img($root . $product->cover_image, ['alt' => $product->name]) ?>
                                        <?php elseif (isset($categoryImages[$product->category])): ?>
                                            <?= Html::img($categoryImages[$product->category], ['alt' => $product->name]) ?>
                                        <?php else: ?>
                                            <?= Html::img($root . '/assets/slide/homepage-slide-01.webp', ['alt' => $product->name]) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="nova-product-body">
                                        <?php if ($product->category): ?>
                                            <div class="nova-product-cat"><?= Html::encode($product->category) ?></div>
                                        <?php endif; ?>
                                        <h3><?= Html::encode($product->name) ?></h3>
                                        <div class="nova-product-footer">
                                            <a href="<?= Url::to(['category', 'category' => $product->slug]) ?>" class="nova-pill-btn">
                                                Know More <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php elseif (!empty($fallbackCategories)): ?>
                            <?php $fallbackIndex = 0; ?>
                            <?php foreach ($fallbackCategories as $category => $details): ?>
                                <article class="nova-product-card" data-aos="fade-up" data-aos-delay="<?= ($fallbackIndex % 3) * 70 ?>">
                                    <div class="nova-product-media">
                                        <?= Html::img($categoryImages[$category] ?? ($root . '/assets/slide/homepage-slide-01.webp'), ['alt' => $category]) ?>
                                    </div>
                                    <div class="nova-product-body">
                                        <div class="nova-product-cat">Product Category</div>
                                        <h3><?= Html::encode($category) ?></h3>
                                        <div class="nova-product-footer">
                                            <a href="<?= Url::to(['category', 'category' => $details['slug']]) ?>" class="nova-pill-btn">
                                                Know More <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                                <?php $fallbackIndex++; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="nova-soft-surface text-center">
                                <p class="text-muted mb-0">No products available at the moment.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. CTA BANNER -->
    <section class="nova-section nova-cta-section">
        <div class="nova-container">
            <div class="nova-cta-banner" data-aos="fade-up">
                <?= Html::img($root . '/assets/slide/homepage-slide-05.webp', [
                    'alt' => 'Custom Facade Systems',
                    'class' => 'nova-cta-bg nova-ken-burns-alt'
                ]) ?>
                <div class="nova-cta-gradient"></div>
                <div class="nova-cta-content">
                    <h2>Need Custom<br>Specifications?</h2>
                    <p>Our engineers can customize thermal profiles, glass specs, and cladding finishes to meet your exact project standards.</p>
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="nova-cta-btn">
                        Talk To An Engineer <i class="fas fa-arrow-right"></i>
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

window.filterProducts = function() {
    var radio = document.querySelector('input[name="category"]:checked');
    var selectedCategory = radio ? radio.value : '';
    var url = new URL(window.location.href);
    if (selectedCategory) {
        url.searchParams.set('category', selectedCategory);
    } else {
        url.searchParams.delete('category');
    }
    window.location.href = url.toString();
};
JS
);
?>
