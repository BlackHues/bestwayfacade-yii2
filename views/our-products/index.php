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

$this->registerCssFile('styles/our-products.css', ['depends' => [app\assets\AppAsset::class]]);
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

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

// Fallback categories
$fallbackCategories = [
    "Aluminium Glazed Curtainwall Systems" => ["slug" => "curtainwall", "subcategories" => []],
    "Aluminium Glazed Doors & Windows" => ["slug" => "doors-windows", "subcategories" => []],
    "Aluminium Decorative Box & Louvers" => ["slug" => "louvers", "subcategories" => []],
    "Aluminium Skylights & Canopies" => ["slug" => "skylights", "subcategories" => []],
    "Glass Handrails & Balustrades" => ["slug" => "handrails", "subcategories" => []],
    "Frameless Glass Partitions" => ["slug" => "glass-partitions", "subcategories" => []],
    "Aluminium Kitchen Cabinets" => ["slug" => "kitchen-cabinets", "subcategories" => []],
    "Fire-rated & Soundproof Windows" => ["slug" => "fire-rated", "subcategories" => []],
    "Spider Glazing System" => ["slug" => "spider-glazing", "subcategories" => []],
    "Wooden Decorative Panels" => ["slug" => "wood-panels", "subcategories" => []],
    "Aluminium Composite Panel Cladding" => ["slug" => "aluminium-composite", "subcategories" => []],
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

// Get selected category from URL
$selectedCategory = Yii::$app->request->get('category', '');

// Filter products by category if selected
$displayProducts = $allProducts;
if (!empty($selectedCategory) && !empty($productsByCategory)) {
    if (isset($productsByCategory[$selectedCategory])) {
        $displayProducts = $productsByCategory[$selectedCategory];
    }
}

$this->registerCss(<<<CSS
.products-page-wrapper {
    margin-top: 110px;
    padding: 40px 0;
    background: #f8f9fa;
    min-height: calc(100vh - 110px);
}

.filter-sidebar {
    background: white;
    border-radius: 12px;
    padding: 30px 25px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    margin-bottom: 30px;
    height: fit-content;
    position: sticky;
    top: 130px;
}

.filter-section {
    margin-bottom: 35px;
    padding-bottom: 25px;
    border-bottom: 1px solid #e9ecef;
}

.filter-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.filter-section h4 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2A6C96;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filter-item {
    margin-bottom: 12px;
    display: flex;
    align-items: center;
}

.filter-item input[type="radio"] {
    width: 18px;
    height: 18px;
    margin-right: 12px;
    cursor: pointer;
    accent-color: #2A6C96;
}

.filter-item input[type="radio"]:checked + label {
    color: #2A6C96;
    font-weight: 600;
}

.filter-item label {
    margin: 0;
    cursor: pointer;
    font-size: 0.95rem;
    color: #495057;
    font-weight: 400;
}

.filter-item label:hover {
    color: #2A6C96;
}

.price-range {
    margin-top: 15px;
}

.price-range input[type="range"] {
    width: 100%;
    height: 6px;
    border-radius: 3px;
    background: #e9ecef;
    outline: none;
    accent-color: #2A6C96;
}

.price-display {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
    font-size: 0.9rem;
    color: #2A6C96;
    font-weight: 600;
}

.products-grid-section {
    padding-left: 30px;
}

.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #e9ecef;
}

.products-header h2 {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2A6C96;
    margin: 0;
}

.products-count {
    color: #6c757d;
    font-size: 1rem;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
}

.product-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: none;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.product-image-wrapper {
    position: relative;
    width: 100%;
    height: 250px;
    overflow: hidden;
    background: #f8f9fa;
}

.product-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.product-card:hover .product-image-wrapper img {
    transform: scale(1.1);
}

.product-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #2A6C96;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    z-index: 2;
}

.product-card-body {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.product-category {
    font-size: 0.8rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
    font-weight: 600;
}

.product-name {
    font-size: 1.1rem;
    font-weight: 700;
    color: #222;
    margin-bottom: 12px;
    line-height: 1.4;
}

.product-rating {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.product-rating i {
    color: #ffc107;
    font-size: 0.9rem;
    margin-right: 2px;
}

.product-rating span {
    font-size: 0.85rem;
    color: #6c757d;
    margin-left: 8px;
}

.product-footer {
    margin-top: auto;
    padding-top: 15px;
}

.product-price {
    font-size: 1.3rem;
    font-weight: 700;
    color: #2A6C96;
    margin-bottom: 10px;
}

.product-original-price {
    font-size: 0.9rem;
    color: #6c757d;
    text-decoration: line-through;
    margin-left: 8px;
}

.btn-know-more {
    width: 100%;
    background: transparent;
    border: 2px solid #2A6C96;
    color: #2A6C96;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    margin-top: 10px;
}

.btn-know-more::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #2A6C96, #4a9bd8);
    transition: left 0.3s ease;
    z-index: 0;
}

.btn-know-more span {
    position: relative;
    z-index: 1;
}

.btn-know-more:hover {
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(42, 108, 150, 0.3);
}

.btn-know-more:hover::before {
    left: 0;
}

@media (max-width: 992px) {
    .products-grid-section {
        padding-left: 0;
        margin-top: 30px;
    }
    
    .filter-sidebar {
        position: static;
        margin-bottom: 30px;
    }
    
    .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }
}

@media (max-width: 768px) {
    .products-page-wrapper {
        padding: 20px 0;
    }
    
    .products-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .products-count {
        margin-top: 10px;
    }
    
    .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }
}
CSS
);

?>

<!-- Hero Banner -->
<section class="hero-banner" style="background: linear-gradient(135deg, #2A6C96 0%, #244d6e 50%, #4a9bd8 100%); color: #fff; text-align: center; padding: 120px 20px 80px; margin-top: 110px; position: relative; z-index: 1; min-height: 50vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
    <h1 class="animate__animated animate__fadeInDown" style="font-size: 48px; font-weight: 700; margin-bottom: 10px; color: #fff;">Our Products</h1>
    <p class="animate__animated animate__fadeInUp animate__delay-1s" style="font-size: 18px; opacity: 0.9; color: #fff;">Premium Aluminium & Glass Solutions for Modern Architecture</p>
</section>

<div class="products-page-wrapper">
    <div class="container">
        <div class="row">
            <!-- Filter Sidebar -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <h3 style="font-size: 1.3rem; font-weight: 700; color: #2A6C96; margin-bottom: 25px; text-transform: uppercase;">
                        <i class="fas fa-filter me-2"></i>Categories
                    </h3>
                    
                    <!-- Product Categories -->
                    <div class="filter-section">
                        <h4>Product Categories</h4>
                        <div class="filter-item">
                            <input type="radio" id="cat-all" name="category" value="" <?= empty($selectedCategory) ? 'checked' : '' ?> onchange="filterProducts()">
                            <label for="cat-all"><strong>All Products</strong></label>
                        </div>
                        <?php foreach ($allCategories as $category): ?>
                            <div class="filter-item">
                                <input type="radio" id="cat-<?= md5($category) ?>" name="category" value="<?= Html::encode($category) ?>" <?= $selectedCategory === $category ? 'checked' : '' ?> onchange="filterProducts()">
                                <label for="cat-<?= md5($category) ?>"><?= Html::encode($category) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="products-grid-section">
                    <div class="products-header">
                        <h2><?= !empty($selectedCategory) ? Html::encode($selectedCategory) : 'All Products' ?></h2>
                        <div class="products-count">
                            <i class="fas fa-box me-1"></i><?= count($displayProducts) ?> Product<?= count($displayProducts) !== 1 ? 's' : '' ?>
                        </div>
                    </div>
                    
                    <div class="product-grid">
                        <?php if (!empty($displayProducts)): ?>
                            <?php foreach ($displayProducts as $index => $product): ?>
                                <div class="product-card animate__animated animate__fadeInUp" style="animation-delay: <?= ($index % 3) * 0.1 ?>s;">
                                    <div class="product-image-wrapper">
                                        <?php if ($product->cover_image): ?>
                                            <?= Html::img(Yii::$app->request->baseUrl . $product->cover_image, ['alt' => $product->name]) ?>
                                        <?php elseif (isset($categoryImages[$product->category])): ?>
                                            <?= Html::img($categoryImages[$product->category], ['alt' => $product->name]) ?>
                                        <?php else: ?>
                                            <div class="d-flex align-items-center justify-content-center h-100 bg-secondary">
                                                <i class="fas fa-image fa-3x text-white"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="product-badge">Featured</div>
                                    </div>
                                    <div class="product-card-body">
                                        <?php if ($product->category): ?>
                                            <div class="product-category"><?= Html::encode($product->category) ?></div>
                                        <?php endif; ?>
                                        <h5 class="product-name"><?= Html::encode($product->name) ?></h5>
                                        <?php if ($product->short_description): ?>
                                            <div class="product-rating">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <span>(4.9)</span>
                                            </div>
                                        <?php endif; ?>
                                        <div class="product-footer">
                                            <div class="product-price">
                                                Premium
                                            </div>
                                            <a href="<?= Url::to(['category', 'category' => $product->slug]) ?>" class="btn btn-know-more">
                                                <span><i class="fas fa-arrow-right me-2"></i>Know More</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php elseif (!empty($fallbackCategories)): ?>
                            <?php $fallbackIndex = 0; ?>
                            <?php foreach ($fallbackCategories as $category => $details): ?>
                                <div class="product-card animate__animated animate__fadeInUp" style="animation-delay: <?= ($fallbackIndex % 3) * 0.1 ?>s;">
                                    <div class="product-image-wrapper">
                                        <?php if (isset($categoryImages[$category])): ?>
                                            <?= Html::img($categoryImages[$category], ['alt' => $category]) ?>
                                        <?php else: ?>
                                            <div class="d-flex align-items-center justify-content-center h-100 bg-secondary">
                                                <i class="fas fa-image fa-3x text-white"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="product-badge">Featured</div>
                                    </div>
                                    <div class="product-card-body">
                                        <div class="product-category">Product Category</div>
                                        <h5 class="product-name"><?= Html::encode($category) ?></h5>
                                        <div class="product-rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <span>(4.9)</span>
                                        </div>
                                        <div class="product-footer">
                                            <div class="product-price">
                                                Premium
                                            </div>
                                            <a href="<?= Url::to(['category', 'category' => $details['slug']]) ?>" class="btn btn-know-more">
                                                <span><i class="fas fa-arrow-right me-2"></i>Know More</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php $fallbackIndex++; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 text-center py-5">
                                <p class="text-muted">No products available at the moment.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
function filterProducts() {
    const radio = document.querySelector('input[name="category"]:checked');
    const selectedCategory = radio ? radio.value : '';
    
    const url = new URL(window.location);
    if (selectedCategory) {
        url.searchParams.set('category', selectedCategory);
    } else {
        url.searchParams.delete('category');
    }
    window.location.href = url.toString();
}
JS
);
?>
