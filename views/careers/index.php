<?php

/** @var yii\web\View $this */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Careers - Join Our Team | Bestway Facade Co.';

$root = Yii::$app->request->baseUrl;
$primaryColor = "#2A6C96";
$email = "bestwayfacadecompany@gmail.com";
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

$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css');
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

$this->registerCss(<<<CSS
body {
    font-family: 'Open Sans', sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 0;
}

.hero-banner {
    background: linear-gradient(rgba(0,0,0,0.5), rgba(42, 108, 150, 0.5)), 
                url('{$root}/assets/banners/human-resources-hr-management-recruitment-employment-headhunting-concept (1).jpg') center/cover no-repeat;
    color: #fff;
    text-align: center;
    padding: 120px 20px 80px;
    margin-top: 110px;
    position: relative;
    z-index: 1;
    min-height: 60vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.hero-banner h1 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #fff;
}

.hero-banner p {
    font-size: 18px;
    opacity: 0.9;
    color: #fff;
}

.hero-banner strong {
    color: #fff;
}

.careers-container {
    padding: 60px 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.careers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.career-card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    border-top: 4px solid {$primaryColor};
}

.career-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.career-icon {
    font-size: 2.5rem;
    color: {$primaryColor};
    margin-bottom: 15px;
}

.career-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 15px;
}

.career-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
    font-size: 0.95rem;
    color: #666;
}

.career-meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
}

.career-meta-item i {
    color: {$primaryColor};
}

.career-description {
    color: #555;
    line-height: 1.6;
    margin-bottom: 20px;
    flex-grow: 1;
}

.apply-button {
    background: transparent;
    border: 2px solid {$primaryColor};
    color: {$primaryColor};
    padding: 12px 30px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s ease;
    width: 100%;
    margin-top: auto;
    position: relative;
    overflow: hidden;
}

.apply-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, {$primaryColor}, #4a9bd8);
    transition: left 0.3s ease;
    z-index: 0;
}

.apply-button span {
    position: relative;
    z-index: 1;
}

.apply-button:hover {
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(42, 108, 150, 0.3);
}

.apply-button:hover::before {
    left: 0;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.empty-state i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #666;
    margin-bottom: 10px;
}

.email-footer {
    text-align: center;
    padding: 40px 20px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    margin-top: 40px;
}

.email-footer p {
    font-size: 1.1rem;
    color: #666;
    margin-bottom: 10px;
}

.email-footer a {
    color: {$primaryColor};
    font-weight: 600;
    font-size: 1.2rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.email-footer a:hover {
    color: #244d6e;
    text-decoration: underline;
}

@media (max-width: 768px) {
    .hero-banner h1 {
        font-size: 32px;
    }
    
    .hero-banner p {
        font-size: 16px;
    }
    
    .careers-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .career-card {
        padding: 20px;
    }
}
CSS
);
?>

<!-- Hero Banner -->
<section class="hero-banner">
    <h1 class="animate__animated animate__fadeInDown">Join Our Team</h1>
    <p class="animate__animated animate__fadeInUp animate__delay-1s">Build Your Career with Bestway Facade Co. L.L.C</p>
</section>

<div class="careers-container">
    <?php if (empty($careers)): ?>
        <div class="empty-state">
            <i class="fas fa-briefcase"></i>
            <h3>No Open Positions</h3>
            <p>We're always looking for talented individuals. Please check back later or send us your resume.</p>
        </div>
    <?php else: ?>
        <div class="careers-grid">
            <?php foreach ($careers as $index => $career): ?>
                <div class="career-card animate__animated animate__fadeInUp" style="animation-delay: <?= ($index % 3) * 0.1 ?>s;">
                    <div class="career-icon">
                        <i class="<?= Html::encode($career->icon ?: 'fas fa-briefcase') ?>"></i>
                    </div>
                    <h3 class="career-title"><?= Html::encode($career->title) ?></h3>
                    
                    <div class="career-meta">
                        <?php if ($career->location): ?>
                            <div class="career-meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= Html::encode($career->location) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($career->experience_required): ?>
                            <div class="career-meta-item">
                                <i class="fas fa-user-tie"></i>
                                <span><?= Html::encode($career->experience_required) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($career->description): ?>
                        <div class="career-description">
                            <?= nl2br(Html::encode($career->description)) ?>
                        </div>
                    <?php endif; ?>
                    
                    <a href="mailto:<?= Html::encode($email) ?>?subject=Application for <?= urlencode($career->title) ?>&body=Dear Hiring Manager,%0D%0A%0D%0AI am interested in applying for the position of <?= urlencode($career->title) ?> at Bestway Facade Co. L.L.C.%0D%0A%0D%0APlease find my resume attached.%0D%0A%0D%0AThank you for your consideration.%0D%0A%0D%0ABest regards," class="apply-button">
                        <span><i class="fas fa-paper-plane"></i> Apply Now</span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <div class="email-footer">
        <p><strong>General Inquiries</strong></p>
        <a href="mailto:<?= Html::encode($email) ?>">
            <i class="fas fa-envelope"></i> <?= Html::encode($email) ?>
        </a>
    </div>
</div>
