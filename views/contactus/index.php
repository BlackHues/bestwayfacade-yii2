<?php

/** @var yii\web\View $this */
/** @var app\models\ContactForm $model */

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Contact Us - Get in Touch | Bestway Facade Co.';

$root = Yii::$app->request->baseUrl;
$siteUrl = 'https://www.bestwayfc.com';
$pageUrl = $siteUrl . '/contactus';
$pageDescription = 'Contact Bestway Facade Co. for premium facade solutions in the UAE. Get expert consultation for your aluminium, glass, and cladding projects. Call +971 6530 0340 or email us.';
$pageImage = $siteUrl . '/assets/og/bestway-facade-dubai-no1.jpg';

// SEO Meta Tags
$this->registerMetaTag(['name' => 'description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'contact facade company UAE, facade consultation Dubai, facade contractors contact']);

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

$this->registerCssFile('styles/contactus.css', ['depends' => [app\assets\AppAsset::class]]);
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

$this->registerCss(<<<CSS
body {
    font-family: 'Open Sans', sans-serif;
    background-color: #f7f9fc;
    margin: 0;
    padding: 0;
}

.hero-banner {
    background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                url('{$root}/assets/background-images/male-hand-holding-smart-mobile-phone-with-phone-icon-call-now-business-communication-support-center-customer-service-technology-concept-neon-red-blue-light-background.jpg') center/cover no-repeat;
    color: #fff;
    text-align: center;
    padding: 120px 20px 80px;
    margin-top: 110px;
    position: relative;
    z-index: 1;
    min-height: 50vh;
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

.contact-section {
    display: flex;
    flex-wrap: wrap;
    max-width: 1100px;
    margin: 80px auto;
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.contact-image {
    flex: 1;
    min-width: 300px;
    background: url('{$root}/assets/background-images/front-view-young-beautiful-lady-white-shirt-black-jacket-using-her-laptop-front-table-smiling-talking-phone-working-with-documents.jpg') center/cover no-repeat;
}

.contact-form-container {
    flex: 1;
    padding: 60px 40px;
}

.contact-form-container h2 {
    color: #2A6C96;
    font-weight: 700;
    margin-bottom: 20px;
    text-align: left;
}

.contact-form-container p {
    color: #666;
    margin-bottom: 25px;
    text-align: left;
}

form input,
form textarea {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
    transition: 0.3s ease;
}

form input:focus,
form textarea:focus {
    border-color: #2A6C96;
    outline: none;
    box-shadow: 0 0 4px rgba(42,108,150,0.3);
}

button {
    width: 100%;
    padding: 12px;
    background: #2A6C96;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 17px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover {
    background: #1e5579;
}

.contact-details {
    margin-top: 30px;
    color: #333;
    text-align: left;
}

.contact-details p {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.contact-details a {
    color: #2A6C96;
    text-decoration: none;
}

.contact-details a:hover {
    text-decoration: underline;
}

@media (max-width: 992px) {
    .contact-section {
        flex-direction: column;
    }
    .contact-image {
        height: 300px;
    }
    .contact-form-container {
        padding: 40px 25px;
    }
}
CSS
);
?>

<!-- Hero Banner -->
<section class="hero-banner">
    <h1 class="animate__animated animate__fadeInDown">Contact Us</h1>
    <p class="animate__animated animate__fadeInUp animate__delay-1s">We'd love to hear from you — let's create something remarkable together.</p>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="contact-image animate__animated animate__fadeInLeft"></div>
    <div class="contact-form-container animate__animated animate__fadeInRight">
        <h2 class="animate__animated animate__fadeInDown">Get in Touch</h2>
        <p class="animate__animated animate__fadeInUp">Have a project in mind? Our experts are ready to assist you in designing the perfect facade solution.</p>

        <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success">
                <?= Yii::$app->session->getFlash('success') ?>
            </div>
        <?php endif; ?>

        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
        <?php endif; ?>

        <?php $form = ActiveForm::begin([
            'action' => Url::to(['contact']),
            'method' => 'post',
        ]); ?>

        <?= $form->field($model, 'name')->textInput(['placeholder' => 'Your Name'])->label(false) ?>

        <?= $form->field($model, 'email')->textInput(['placeholder' => 'Your Email', 'type' => 'email'])->label(false) ?>

        <?= $form->field($model, 'phone')->textInput(['placeholder' => 'Your Phone Number'])->label(false) ?>

        <?= $form->field($model, 'message')->textarea(['rows' => 5, 'placeholder' => 'Your Message'])->label(false) ?>

        <div class="form-group">
            <?= Html::submitButton('Send Message', ['class' => 'btn btn-primary']) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="contact-details">
            <p><i class="fa-solid fa-envelope"></i> <strong>Email:</strong> <a href="mailto:sales@bestwayfc.com">sales@bestwayfc.com</a></p>
            <p><i class="fa-solid fa-phone"></i> <strong>Phone:</strong> <a href="tel:+97165300340">+971 6530 0340</a></p>
            <p><i class="fa-solid fa-location-dot"></i> <strong>Address:</strong> Za'abeel Street, Al Karama</p>
        </div>
    </div>
</section>

