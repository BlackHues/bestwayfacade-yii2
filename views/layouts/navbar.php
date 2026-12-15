<?php
/** @var yii\web\View $this */
use yii\helpers\Url;
use yii\helpers\Html;

$root = Yii::$app->request->baseUrl;
$isHomepage = Yii::$app->request->pathInfo === '' || Yii::$app->request->pathInfo === 'site/index';
?>
<nav class="navbar <?= $isHomepage ? 'homepage-navbar' : 'inner-navbar' ?>" aria-label="Primary Navigation">
    <div class="nav-shell">
        <!-- Left: Neat Floating Pill Nav Links -->
        <div class="navbar-menu">
            <a href="<?= Url::to(['/site/index']) ?>">Home</a>
            <a href="<?= Url::to(['/aboutus/index']) ?>">About</a>
            <a href="<?= Url::to(['/our-products/index']) ?>">Products</a>
            <a href="<?= Url::to(['/projects/index']) ?>">Projects</a>
            <a href="<?= Url::to(['/our-division/index']) ?>">Divisions</a>
            <a href="<?= Url::to(['/careers/index']) ?>">Careers</a>
        </div>

        <!-- Center: Clean Brand Logo -->
        <div class="navbar-logo">
            <a href="<?= Url::to(['/site/index']) ?>" aria-label="Bestway Facade Co. LLC Home">
                <?= Html::img($root . '/assets/logo/bestway-facade-co-logo.png', ['alt' => 'Bestway Facade Co. LLC', 'id' => 'navbarLogo']) ?>
            </a>
        </div>

        <!-- Right: Social Icons + Compact Pill CTA -->
        <div class="navbar-actions">
            <div class="navbar-socials" aria-label="Social Media">
                <a href="https://www.facebook.com/bestwayfacade" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.instagram.com/bestway_facade/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://www.linkedin.com/company/106608399/admin/dashboard/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
            <a href="<?= Url::to(['/contactus/index']) ?>" class="enquire-btn">Contact</a>
        </div>

        <!-- Mobile Menu Toggle -->
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Toggle Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>

<div class="mobile-menu-backdrop" id="mobileMenuBackdrop"></div>
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <?= Html::img($root . '/assets/logo/bestway-facade-co-logo.png', ['alt' => 'Bestway Facade Co. LLC', 'class' => 'mobile-menu-logo']) ?>
        <button type="button" class="close-btn" id="closeBtn" aria-label="Close Menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <ul>
        <li><a href="<?= Url::to(['/site/index']) ?>">Home</a></li>
        <li><a href="<?= Url::to(['/aboutus/index']) ?>">About Us</a></li>
        <li><a href="<?= Url::to(['/our-products/index']) ?>">Our Products</a></li>
        <li><a href="<?= Url::to(['/projects/index']) ?>">Projects</a></li>
        <li><a href="<?= Url::to(['/our-division/index']) ?>">Divisions</a></li>
        <li><a href="<?= Url::to(['/careers/index']) ?>">Careers</a></li>
        <li><a href="<?= Url::to(['/contactus/index']) ?>" class="mobile-cta-link">Contact Us</a></li>
    </ul>
    <div class="mobile-socials">
        <a href="https://www.facebook.com/bestwayfacade" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="https://www.instagram.com/bestway_facade/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://www.linkedin.com/company/106608399/admin/dashboard/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
    </div>
</div>
