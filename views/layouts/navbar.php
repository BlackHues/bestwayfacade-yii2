<?php
/** @var yii\web\View $this */
use yii\helpers\Url;
use yii\helpers\Html;

$root = Yii::$app->request->baseUrl;
$isHomepage = Yii::$app->request->pathInfo === '' || Yii::$app->request->pathInfo === 'site/index';
?>
<nav class="navbar <?= $isHomepage ? 'homepage-navbar' : '' ?>">
    <div class="container">
        <div class="navbar-logo">
            <a href="<?= Url::to(['/site/index']) ?>">
                <?= Html::img($root . '/assets/logo/bestway-facade-co-logo.png', ['alt' => 'Bestway Facade Co. LLC', 'id' => 'navbarLogo']) ?>
            </a>
        </div>

        <div class="navbar-menu">
            <a href="<?= Url::to(['/site/index']) ?>">Home</a>
            <a href="<?= Url::to(['/aboutus/index']) ?>">About Us</a>
            <a href="<?= Url::to(['/our-products/index']) ?>">Our Products</a>
            <a href="<?= Url::to(['/projects/index']) ?>">Projects</a>
            <a href="<?= Url::to(['/our-division/index']) ?>">Divisions</a>
            <a href="<?= Url::to(['/careers/index']) ?>">Careers</a>
            <a href="<?= Url::to(['/contactus/index']) ?>" class="enquire-btn">Enquire Now</a>
        </div>

        <div class="menu-toggle" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>

<div class="mobile-menu" id="mobileMenu">
    <i class="fa-solid fa-xmark close-btn" id="closeBtn"></i>
    <ul>
        <li><a href="<?= Url::to(['/site/index']) ?>">Home</a></li>
        <li><a href="<?= Url::to(['/aboutus/index']) ?>">About Us</a></li>
        <li><a href="<?= Url::to(['/our-products/index']) ?>">Our Products</a></li>
        <li><a href="<?= Url::to(['/projects/index']) ?>">Projects</a></li>
        <li><a href="<?= Url::to(['/our-division/index']) ?>">Divisions</a></li>
        <li><a href="<?= Url::to(['/careers/index']) ?>">Careers</a></li>
        <li><a href="<?= Url::to(['/contactus/index']) ?>">Contact Us</a></li>
    </ul>
</div>


