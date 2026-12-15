<?php

/** @var yii\web\View $this */
/** @var app\models\ContactForm $model */
/** @var string $humanQuestion */

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\ContactForm;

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

$this->registerCssFile('https://unpkg.com/aos@2.3.4/dist/aos.css');
$this->registerJsFile('https://unpkg.com/aos@2.3.4/dist/aos.js', ['depends' => [yii\web\JqueryAsset::class]]);

$this->registerJs(<<<JS
if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 750, easing: 'ease-out-cubic', once: true, offset: 50 });
}
JS
);

$humanQuestion = $humanQuestion ?? ContactForm::generateHumanChallenge();
?>

<main class="nova-page">
    <!-- 1. ARCHITECTURAL MIST HERO -->
    <section class="nova-page-hero">
        <?= Html::img($root . '/assets/slide/homepage-slide-01.webp', [
            'alt' => 'Contact Bestway Facade Co. LLC',
            'class' => 'nova-page-hero-bg nova-ken-burns'
        ]) ?>
        <div class="nova-page-hero-mist"></div>
        <div class="nova-container">
            <div class="nova-page-hero-content">
                <h1 class="nova-page-title">Contact <span>Us</span></h1>
                <p class="nova-page-lead">
                    Have a project in mind? Select your requirements below and our UAE facade specialists will prepare a tailored engineering consultation.
                </p>
            </div>
        </div>
    </section>

    <!-- 2. TWO-COLUMN ARCHITECTURAL CONTACT CARD -->
    <section class="nova-section">
        <div class="nova-container">
            <div class="nova-contact-shell" data-aos="fade-up">
                <!-- Left: Solid Royal Blue Information Panel -->
                <div class="nova-contact-panel">
                    <div>
                        <h2>Let's Start Your<br>Project</h2>
                        <p>Reach out to our Dubai office or Sharjah headquarters for architectural facade proposals and site consultations.</p>

                        <div class="nova-contact-list">
                            <div class="nova-contact-item">
                                <i class="fa-solid fa-envelope"></i>
                                <div>
                                    <small>Email</small>
                                    <a href="mailto:sales@bestwayfc.com">sales@bestwayfc.com</a>
                                </div>
                            </div>

                            <div class="nova-contact-item">
                                <i class="fa-solid fa-phone"></i>
                                <div>
                                    <small>Phone (UAE)</small>
                                    <a href="tel:+97165300340">+971 6530 0340</a>
                                </div>
                            </div>

                            <div class="nova-contact-item">
                                <i class="fa-solid fa-location-dot"></i>
                                <div>
                                    <small>Dubai Office</small>
                                    <span>Za'abeel Street, Al Karama, Dubai, UAE</span>
                                </div>
                            </div>

                            <div class="nova-contact-item">
                                <i class="fa-solid fa-industry"></i>
                                <div>
                                    <small>Sharjah HQ &amp; Factory</small>
                                    <span>Industrial Area 7, Sharjah, UAE</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3">
                        <a href="https://wa.me/971562077453" target="_blank" rel="noopener noreferrer" class="nova-cta-btn">
                            <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                        </a>
                    </div>
                </div>

                <!-- Right: Structured Anti-Spam Inquiry Form -->
                <div class="nova-contact-form-wrap">
                    <h3>Request A Consultation</h3>
                    <p class="nova-form-sub">Choose your project details from the dropdowns below so we can route your request to the right engineer.</p>

                    <?php if (Yii::$app->session->hasFlash('success')): ?>
                        <div class="alert alert-success rounded-4 mb-4">
                            <i class="fas fa-check-circle me-2"></i><?= Yii::$app->session->getFlash('success') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (Yii::$app->session->hasFlash('error')): ?>
                        <div class="alert alert-danger rounded-4 mb-4">
                            <i class="fas fa-exclamation-circle me-2"></i><?= Yii::$app->session->getFlash('error') ?>
                        </div>
                    <?php endif; ?>

                    <?php $form = ActiveForm::begin([
                        'action' => Url::to(['contact']),
                        'method' => 'post',
                    ]); ?>

                    <!-- Invisible Honeypot (Traps Spam Bots) -->
                    <div class="nova-hp-field" aria-hidden="true">
                        <?= $form->field($model, 'website')->textInput([
                            'tabindex' => '-1',
                            'autocomplete' => 'off',
                            'placeholder' => 'Leave blank'
                        ])->label(false) ?>
                    </div>

                    <!-- Signed Timing Token -->
                    <?= Html::activeHiddenInput($model, 'form_token') ?>

                    <div class="nova-form-row-2">
                        <?= $form->field($model, 'name')->textInput([
                            'placeholder' => 'Your Full Name *',
                            'class' => 'form-control',
                            'required' => true,
                        ])->label(false) ?>

                        <?= $form->field($model, 'phone')->textInput([
                            'placeholder' => 'UAE Phone (+971 50 123 4567) *',
                            'class' => 'form-control',
                            'type' => 'tel',
                            'required' => true,
                            'title' => 'Enter a valid UAE mobile (e.g. +971 50 123 4567 or 050 123 4567) or UAE landline',
                        ])->label(false) ?>
                    </div>

                    <?= $form->field($model, 'email')->textInput([
                        'placeholder' => 'Business or Personal Email *',
                        'type' => 'email',
                        'class' => 'form-control',
                        'required' => true,
                    ])->label(false) ?>

                    <div class="nova-form-row-2">
                        <?= $form->field($model, 'service_type')->dropDownList(
                            ContactForm::getServiceOptions(),
                            ['prompt' => 'Select Required Service *', 'class' => 'form-select', 'required' => true]
                        )->label(false) ?>

                        <?= $form->field($model, 'project_type')->dropDownList(
                            ContactForm::getProjectTypeOptions(),
                            ['prompt' => 'Select Project Type *', 'class' => 'form-select', 'required' => true]
                        )->label(false) ?>
                    </div>

                    <div class="nova-form-row-2">
                        <?= $form->field($model, 'project_location')->dropDownList(
                            ContactForm::getLocationOptions(),
                            ['prompt' => 'Select Project Location *', 'class' => 'form-select', 'required' => true]
                        )->label(false) ?>

                        <?= $form->field($model, 'timeline')->dropDownList(
                            ContactForm::getTimelineOptions(),
                            ['prompt' => 'Estimated Timeline *', 'class' => 'form-select', 'required' => true]
                        )->label(false) ?>
                    </div>

                    <?= $form->field($model, 'message')->textarea([
                        'rows' => 2,
                        'maxlength' => 300,
                        'placeholder' => 'Optional: Brief project size or spec notes (no links allowed)',
                        'class' => 'form-control',
                    ])->label(false) ?>

                    <!-- Quick Human Verification Box -->
                    <div class="nova-human-check">
                        <div class="nova-human-label">
                            <i class="fas fa-shield-alt"></i>
                            <span>Human Check: What is <strong><?= Html::encode($humanQuestion) ?></strong> ?</span>
                        </div>
                        <div class="nova-human-input">
                            <?= $form->field($model, 'human_answer', ['options' => ['class' => 'mb-0']])->textInput([
                                'placeholder' => 'Answer',
                                'class' => 'form-control',
                                'inputmode' => 'numeric',
                                'autocomplete' => 'off',
                                'required' => true,
                            ])->label(false) ?>
                        </div>
                    </div>

                    <div class="form-group mt-3 mb-0">
                        <?= Html::submitButton('Send Verified Inquiry <i class="fas fa-paper-plane ms-2"></i>', [
                            'class' => 'nova-pill-btn w-100',
                            'style' => 'border: none; cursor: pointer;'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </section>
</main>
