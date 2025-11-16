<?php

/** @var yii\web\View $this */
/** @var app\models\Project[] $projects */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Our Projects - Facade Projects Portfolio | Bestway Facade Co.';

$root = Yii::$app->request->baseUrl;
$siteUrl = 'https://www.bestwayfc.com';
$pageUrl = $siteUrl . '/projects';
$pageDescription = 'View our portfolio of completed facade projects across the UAE. Engineering iconic façades with precision and modern aesthetics for commercial and residential buildings.';
$pageImage = $siteUrl . '/assets/og/bestway-facade-dubai-no1.jpg';

// SEO Meta Tags
$this->registerMetaTag(['name' => 'description', 'content' => $pageDescription]);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'facade projects UAE, completed projects, facade portfolio, architectural projects Dubai']);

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

$this->registerCssFile('styles/projects.css', ['depends' => [app\assets\AppAsset::class]]);
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', ['depends' => [yii\web\JqueryAsset::class]]);
?>

<section class="hero-intro-section d-flex align-items-center">
  <div class="container text-center text-white">
    <h1 class="display-5 fw-bold mb-3 animate__animated animate__fadeInDown" style="color: #fff;">Engineering Iconic Façades</h1>
    <p class="lead animate__animated animate__fadeInUp animate__delay-1s" style="color: #fff;">Bestway Facade Co. delivers design-driven cladding and glazing excellence across the Gulf — blending architecture with precision and modern aesthetics.</p>
    <a href="#projects" class="btn btn-outline-light mt-4 px-4 py-2 animate__animated animate__fadeInUp animate__delay-2s">Explore Our Projects</a>
  </div>
</section>

<section class="our-projects py-5" id="projects">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-uppercase animate__animated animate__fadeInDown">Our Projects</h2>
      <p class="text-muted animate__animated animate__fadeInUp">Explore some of our remarkable façade and cladding works across the UAE.</p>
    </div>

    <?php if (empty($projects)): ?>
      <div class="text-center py-5">
        <p class="text-muted">No projects available at the moment. Please check back later.</p>
      </div>
    <?php else: ?>
      <?php 
      $index = 0;
      foreach ($projects as $project): 
        $index++;
        $isEven = $index % 2 == 0;
      ?>
        <div class="project-card mb-5 animate__animated animate__fadeInUp <?= $isEven ? 'project-card-right' : 'project-card-left' ?>" style="animation-delay: <?= ($index - 1) * 0.15 ?>s;">
          <div class="row g-0 align-items-center <?= $isEven ? 'flex-row-reverse' : '' ?>">
            <div class="col-lg-6">
              <div class="main-image position-relative project-toggle" data-target="#project<?= $project->id ?>">
                <?php if ($project->main_image): ?>
                  <?= Html::img($root . $project->main_image, ['class' => 'img-fluid w-100', 'alt' => $project->title]) ?>
                <?php else: ?>
                  <div class="img-fluid w-100 bg-secondary d-flex align-items-center justify-content-center" style="height: 400px;">
                    <i class="fas fa-image fa-3x text-white"></i>
                  </div>
                <?php endif; ?>
                <div class="project-title-main">
                  <h4><?= Html::encode($project->title) ?></h4>
                </div>
                <div class="overlay d-flex align-items-center justify-content-center">
                  <h4 class="text-white fw-semibold mb-0"><?= Html::encode($project->title) ?></h4>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="project-info">
                <div class="project-meta">
                  <?php if ($project->location): ?>
                    <span class="project-location"><i class="fas fa-map-marker-alt"></i> <?= Html::encode($project->location) ?></span>
                  <?php endif; ?>
                  <?php if ($project->project_type): ?>
                    <span class="project-type"><?= Html::encode($project->project_type) ?></span>
                  <?php endif; ?>
                </div>
                <?php if ($project->subtitle): ?>
                  <h3 class="project-subtitle"><?= Html::encode($project->subtitle) ?></h3>
                <?php endif; ?>
                <?php if ($project->description): ?>
                  <p class="project-description"><?= nl2br(Html::encode($project->description)) ?></p>
                <?php endif; ?>
                <button class="btn btn-view-details project-toggle" data-target="#project<?= $project->id ?>">
                  View Gallery <i class="fas fa-arrow-right ms-2"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="project-details" id="project<?= $project->id ?>">
            <div class="content">
              <div class="gallery-header">
                <h5>Project Gallery</h5>
                <p class="gallery-subtitle"><?= Html::encode($project->title) ?></p>
              </div>
              <div class="project-gallery">
                <?php if (!empty($project->projectImages)): ?>
                  <?php foreach ($project->projectImages as $image): ?>
                    <div class="gallery-item">
                      <?= Html::img($root . $image->image_path, ['class' => 'img-fluid', 'alt' => $image->alt_text ?: $project->title]) ?>
                    </div>
                  <?php endforeach; ?>
                <?php elseif ($project->main_image): ?>
                  <div class="gallery-item">
                    <?= Html::img($root . $project->main_image, ['class' => 'img-fluid', 'alt' => $project->title]) ?>
                  </div>
                <?php else: ?>
                  <p class="text-muted text-center">No gallery images available.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<?php
$this->registerJs(<<<JS
document.querySelectorAll('.project-toggle').forEach(item => {
  item.addEventListener('click', () => {
    const target = document.querySelector(item.getAttribute('data-target'));
    const allDetails = document.querySelectorAll('.project-details');

    // Close all open sections first
    allDetails.forEach(section => {
      if (section !== target) section.classList.remove('active');
    });

    // Toggle current
    target.classList.toggle('active');

    if (target.classList.contains('active')) {
      setTimeout(() => {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 400);
    }
  });
});
JS
);
?>
