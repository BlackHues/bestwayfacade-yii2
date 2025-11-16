<?php
/** @var yii\web\View $this */
use yii\helpers\Url;
use yii\helpers\Html;

$root = Yii::$app->request->baseUrl;
?>
<!-- Footer Section -->
<footer class="modern-footer">
    <!-- Top Contact Bar -->
    <div class="footer-contact-bar">
        <div class="container">
            <div class="contact-bar-content">
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <span class="contact-label">Write to us</span>
                        <a href="mailto:bestwayfacadecompany@gmail.com" class="contact-value">bestwayfacadecompany@gmail.com</a>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-text">
                        <span class="contact-label">Call Us (UAE)</span>
                        <a href="tel:+97165300340" class="contact-value">+971 6530 0340</a>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-text">
                        <span class="contact-label">Our Office</span>
                        <span class="contact-value">Za'abeel Street, Al Karama, Dubai, UAE</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer Content -->
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- Newsletter Column -->
                <div class="footer-column newsletter-column">
                    <h3>Newsletter</h3>
                    <p>Sign up to Bestway Facade weekly newsletter to get the latest updates on our projects and innovations.</p>
                    <?php if (Yii::$app->session->hasFlash('newsletter_success')): ?>
                        <div class="alert alert-success" style="background: rgba(40, 167, 69, 0.2); color: #28a745; padding: 10px; border-radius: 6px; margin-bottom: 15px; border: 1px solid rgba(40, 167, 69, 0.3);">
                            <i class="fas fa-check-circle me-2"></i><?= Yii::$app->session->getFlash('newsletter_success') ?>
                        </div>
                    <?php endif; ?>
                    <?php if (Yii::$app->session->hasFlash('newsletter_error')): ?>
                        <div class="alert alert-danger" style="background: rgba(220, 53, 69, 0.2); color: #dc3545; padding: 10px; border-radius: 6px; margin-bottom: 15px; border: 1px solid rgba(220, 53, 69, 0.3);">
                            <i class="fas fa-exclamation-circle me-2"></i><?= Yii::$app->session->getFlash('newsletter_error') ?>
                        </div>
                    <?php endif; ?>
                    <form class="newsletter-form" action="<?= Url::to(['/site/newsletter']) ?>" method="post">
                        <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
                        <div class="newsletter-input-wrapper">
                            <i class="fas fa-envelope newsletter-icon"></i>
                            <input type="email" name="email" placeholder="Enter your email" required>
                            <button type="submit" class="newsletter-submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    <div class="social-links-text">
                        <a href="https://www.facebook.com/bestwayfacade" target="_blank" rel="noopener noreferrer">FACEBOOK</a>
                        <a href="https://www.instagram.com/bestway_facade/" target="_blank" rel="noopener noreferrer">INSTAGRAM</a>
                        <a href="https://www.linkedin.com/company/106608399/admin/dashboard/" target="_blank" rel="noopener noreferrer">LINKEDIN</a>
                    </div>
                </div>

                <!-- Services Column -->
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Aluminium Curtainwall</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Glass Facades</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Cladding Systems</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Doors & Windows</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Skylights & Canopies</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Glass Partitions</a></li>
                    </ul>
                </div>

                <!-- Information Column -->
                <div class="footer-column">
                    <h3>Information</h3>
                    <ul>
                        <li><a href="<?= Url::to(['/aboutus/index']) ?>">About Us</a></li>
                        <li><a href="<?= Url::to(['/projects/index']) ?>">Our Projects</a></li>
                        <li><a href="<?= Url::to(['/contactus/index']) ?>">Contact</a></li>
                        <li><a href="<?= Url::to(['/our-division/index']) ?>">Our Divisions</a></li>
                        <li><a href="<?= Url::to(['/careers/index']) ?>">Career</a></li>
                        <li><a href="<?= Url::to(['/site/index']) ?>">Home</a></li>
                    </ul>
                </div>

                <!-- Product Column -->
                <div class="footer-column">
                    <h3>Products</h3>
                    <ul>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">All Products</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Curtainwall Systems</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Glass Solutions</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Aluminium Systems</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Cladding Works</a></li>
                        <li><a href="<?= Url::to(['/our-products/index']) ?>">Specialized Works</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="footer-map-section">
        <div class="container">
            <h3>Our Location</h3>
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d231158.9414059966!2d55.07800944783174!3d25.1404756618111!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f5c044db013ef%3A0x10f9043dfcccd1f9!2sBestway%20Oilfields%20%26%20Gas%20Equip%20LLC!5e0!3m2!1sen!2sin!4v1743132066809!5m2!1sen!2sin"
                    width="100%"
                    height="400"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Bestway Facade Co. Location">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Bestway Facade Co. L.L.C. All Rights Reserved.</p>
        </div>
    </div>
</footer>
