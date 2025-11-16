<?php

/** @var yii\web\View $this */
/** @var app\models\Product $product */
/** @var string $categoryKey */

use yii\helpers\Url;
use yii\helpers\Html;

$root = Yii::$app->request->baseUrl;

$productName = $product ? $product->name : ($category['title'] ?? 'Product Category');
$this->title = $productName . ' - Bestway Facade Co.';

$siteUrl = 'https://www.bestwayfc.com';
$pageUrl = $siteUrl . '/our-products/' . ($product ? $product->slug : ($categoryKey ?? ''));
$pageDescription = $product ? ($product->description ?: $product->short_description) : ($category['description'] ?? 'Premium facade solution from Bestway Facade Co.');
$pageImage = $siteUrl . ($product && $product->cover_image ? $product->cover_image : '/assets/og/bestway-facade-dubai-no1.jpg');

// SEO Meta Tags
$this->registerMetaTag(['name' => 'description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => strtolower($productName) . ', facade products UAE, architectural solutions']);

// Open Graph
$this->registerMetaTag(['property' => 'og:type', 'content' => 'product']);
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

$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

$this->registerCss(<<<CSS
.product-detail-page {
    margin-top: 110px;
    padding: 0;
}

.product-hero {
    background: linear-gradient(135deg, #2A6C96 0%, #244d6e 50%, #4a9bd8 100%);
    color: #fff;
    text-align: center;
    padding: 80px 20px 60px;
    position: relative;
    z-index: 1;
    min-height: 50vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.product-hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 15px;
    color: #fff;
}

.product-hero p {
    font-size: 1.2rem;
    opacity: 0.95;
    max-width: 800px;
    margin: 0 auto;
    color: #fff;
}

.product-hero strong {
    color: #fff;
}

.product-content {
    padding: 60px 0;
    background: #f8f9fa;
}

.gallery-section {
    background: white;
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    margin-bottom: 40px;
}

.main-image-container {
    margin-bottom: 40px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    position: relative;
    transition: all 0.3s ease;
}

.main-image-container:hover {
    box-shadow: 0 16px 50px rgba(42, 108, 150, 0.2);
    transform: translateY(-5px);
}

.main-gallery-image {
    width: 100%;
    height: 550px;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
}

.main-image-container:hover .main-gallery-image {
    transform: scale(1.05);
}

.thumbnail-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.thumbnail-item {
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    position: relative;
}

.thumbnail-item:hover {
    transform: translateY(-8px) scale(1.05);
    box-shadow: 0 8px 25px rgba(42, 108, 150, 0.3);
}

.thumbnail-item.active {
    box-shadow: 0 8px 25px rgba(42, 108, 150, 0.5);
    transform: translateY(-5px);
}

.thumbnail-image {
    width: 100%;
    height: 160px;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}

.thumbnail-item:hover .thumbnail-image {
    transform: scale(1.1);
}

.product-details-section {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    margin-bottom: 40px;
    position: relative;
}

.product-details-section h2 {
    color: #2A6C96;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 25px;
    padding-bottom: 15px;
    position: relative;
}


.product-description {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
    margin-bottom: 30px;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 30px;
}

.feature-item-modern {
    background: white;
    padding: 30px 25px;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.feature-item-modern:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 35px rgba(42, 108, 150, 0.2);
}

.feature-icon {
    font-size: 3rem;
    color: #2A6C96;
    margin-bottom: 20px;
    text-align: center;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(42, 108, 150, 0.1), rgba(74, 155, 216, 0.1));
    border-radius: 50%;
    transition: all 0.4s ease;
}

.feature-item-modern:hover .feature-icon {
    background: linear-gradient(135deg, #2A6C96, #4a9bd8);
    color: white;
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 6px 20px rgba(42, 108, 150, 0.3);
}

.feature-item-modern p {
    color: #495057;
    margin: 0;
    font-size: 1rem;
    line-height: 1.6;
    text-align: center;
}


.section-title-modern {
    position: relative;
    display: inline-block;
    margin-bottom: 15px;
}


.description-box {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.1);
    transition: all 0.4s ease;
    position: relative;
}

.description-box:hover {
    box-shadow: 0 10px 40px rgba(42, 108, 150, 0.15);
    transform: translateY(-3px);
}

.cta-section {
    background: linear-gradient(135deg, #2A6C96 0%, #244d6e 100%);
    color: white;
    padding: 60px 20px;
    text-align: center;
    border-radius: 16px;
    margin-top: 40px;
}

.cta-section h2 {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.cta-section p {
    font-size: 1.2rem;
    opacity: 0.95;
    margin-bottom: 30px;
}

.cta-button {
    display: inline-block;
    background: transparent;
    border: 2px solid white;
    color: white;
    padding: 15px 40px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.cta-button:hover {
    background: white;
    color: #2A6C96;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(255,255,255,0.3);
}

@media (max-width: 768px) {
    .product-hero h1 {
        font-size: 2rem;
    }
    
    .main-gallery-image {
        height: 350px;
    }
    
    .main-image-container {
        border-width: 2px;
    }
    
    .thumbnail-container {
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 15px;
    }
    
    .thumbnail-image {
        height: 100px;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .section-title-modern {
        font-size: 2rem !important;
    }
    
    .description-box {
        padding: 30px 20px;
    }
}
CSS
);

// If product from database
if ($product) {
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
} else {
    // Fallback to hardcoded categories
    $categories = [
        "curtainwall" => [
            "title" => "Aluminium Glazed Curtainwall Systems",
            "description" => "High-performance curtainwall systems including Unitized, Structural Glazing, and Capped.",
            "images" => [
                "/assets/our-products/Aluminium Curtainwall Glazing/Capped Curtainwall System.jpg",
                "/assets/our-products/Aluminium Curtainwall Glazing/Curtainwall Front Cover Page.jpg",
                "/assets/our-products/Aluminium Curtainwall Glazing/Curtainwall with Openables.jpg",
                "/assets/our-products/Aluminium Curtainwall Glazing/Structural Glazing.jpg",
                "/assets/our-products/Aluminium Curtainwall Glazing/Unitized Curtinwall System.jpg",
            ],
            "advantages" => [
                ["icon" => "fas fa-thermometer-half", "text" => "High-performance insulation"],
                ["icon" => "fas fa-building", "text" => "Aesthetic and modern look"],
                ["icon" => "fas fa-shield-alt", "text" => "Weather-resistant & durable"]
            ]
        ],
    ];
    
    $category = $categories[$categoryKey] ?? $categories['curtainwall'];
}

?>

<div class="product-detail-page">
    <!-- Product Hero Banner -->
    <section class="product-hero">
        <div class="container">
            <h1 class="animate__animated animate__fadeInDown"><?= Html::encode($category['title']) ?></h1>
            <?php if (!empty($category['short_description'])): ?>
                <p class="animate__animated animate__fadeInUp animate__delay-1s"><?= Html::encode($category['short_description']) ?></p>
            <?php endif; ?>
        </div>
    </section>

    <div class="product-content">
        <div class="container">
            <!-- Gallery Section -->
            <?php if (!empty($category['images'])): ?>
                <div class="gallery-section animate__animated animate__fadeInUp">
                    <div class="gallery-header-modern text-center mb-5">
                        <h2 class="section-title-modern mb-3" style="color: #2A6C96; font-weight: 700; font-size: 2.5rem; position: relative; display: inline-block;">
                            <span style="position: relative; z-index: 2;">Visual Showcase</span>
                        </h2>
                        <p class="section-subtitle" style="color: #6c757d; font-size: 1.1rem; font-style: italic;">Explore the beauty and precision of our solutions</p>
                    </div>
                    <div class="main-image-container">
                        <img src="<?= $root . $category['images'][0] ?>" alt="<?= Html::encode($category['title']) ?>" class="main-gallery-image animate__animated animate__fadeIn" id="mainImage">
                    </div>
                    <div class="thumbnail-container">
                        <?php foreach ($category['images'] as $index => $image): ?>
                            <div class="thumbnail-item animate__animated animate__fadeInUp <?= $index === 0 ? 'active' : '' ?>" onclick="changeMainImage('<?= $root . $image ?>', this)" style="animation-delay: <?= ($index * 0.1) ?>s;">
                                <img src="<?= $root . $image ?>" alt="Thumbnail <?= $index + 1 ?>" class="thumbnail-image">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Product Details Section -->
                    <div class="product-details-section animate__animated animate__fadeInUp">
                        <div class="details-header-modern text-center mb-5">
                            <h2 class="section-title-modern mb-3 animate__animated animate__fadeInDown" style="color: #2A6C96; font-weight: 700; font-size: 2.5rem; position: relative; display: inline-block;">
                                <span style="position: relative; z-index: 2;">Product Details</span>
                            </h2>
                        </div>
                <?php if (!empty($category['description'])): ?>
                    <div class="product-description-modern animate__animated animate__fadeIn">
                        <div class="description-box" style="background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); padding: 40px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                            <p style="font-size: 1.1rem; line-height: 1.8; color: #495057; margin: 0;"><?= nl2br(Html::encode($category['description'])) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                        <?php if (!empty($category['advantages'])): ?>
                            <div class="features-header-modern text-center mt-5 mb-4">
                                <h3 class="section-title-modern animate__animated animate__fadeInDown" style="color: #2A6C96; font-weight: 700; font-size: 2rem; position: relative; display: inline-block;">
                                    <span style="position: relative; z-index: 2;">Key Features</span>
                                </h3>
                            </div>
                    <div class="features-grid">
                        <?php foreach ($category['advantages'] as $index => $advantage): ?>
                            <div class="feature-item-modern animate__animated animate__fadeInLeft" style="animation-delay: <?= ($index * 0.1) ?>s;">
                                <div class="feature-icon" style="font-size: 2.5rem; color: #2A6C96; margin-bottom: 15px; text-align: center;">
                                    <i class="<?= Html::encode($advantage['icon']) ?>"></i>
                                </div>
                                <p style="font-size: 1rem; line-height: 1.6; color: #495057; text-align: center; margin: 0;"><?= Html::encode($advantage['text']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- CTA Section -->
                    <div class="cta-section-modern animate__animated animate__fadeInUp" style="background: linear-gradient(135deg, #2A6C96 0%, #244d6e 100%); padding: 60px 40px; border-radius: 20px; text-align: center; margin-top: 60px; box-shadow: 0 10px 40px rgba(42, 108, 150, 0.3); position: relative; overflow: hidden;">
                        <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                        <div style="position: absolute; bottom: -80px; left: -80px; width: 250px; height: 250px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                        <div style="position: relative; z-index: 1;">
                            <h2 class="animate__animated animate__fadeInDown" style="color: white; font-size: 2.5rem; font-weight: 700; margin-bottom: 20px;">
                                Let's Build Something Amazing Together
                            </h2>
                    <p class="animate__animated animate__fadeInUp" style="color: rgba(255,255,255,0.9); font-size: 1.2rem; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">Whether you're planning a new project or need expert consultation, we're here to help transform your vision into reality.</p>
                    <a href="<?= Url::to(['/contactus/index']) ?>" class="cta-button-modern animate__animated animate__pulse animate__infinite" style="display: inline-block; background: white; color: #2A6C96; padding: 15px 40px; border-radius: 50px; text-decoration: none; font-weight: 700; font-size: 1.1rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                        <i class="fas fa-envelope me-2"></i>Get a Free Consultation
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($category['images'])): ?>
<?php
$this->registerJs(<<<JS
function changeMainImage(imageSrc, element) {
    const mainImage = document.getElementById('mainImage');
    if (mainImage) {
        mainImage.style.opacity = 0;
        setTimeout(() => {
            mainImage.src = imageSrc;
            mainImage.style.opacity = 1;
        }, 200);
    }
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail-item').forEach(item => {
        item.classList.remove('active');
    });
    if (element) {
        element.classList.add('active');
    }
}
JS
);
?>
<?php endif; ?>
