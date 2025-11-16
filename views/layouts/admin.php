<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\widgets\Breadcrumbs;
use yii\bootstrap5\Alert;
use app\assets\AppAsset;

AppAsset::register($this);

$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', ['depends' => [yii\web\JqueryAsset::class]]);

$this->registerCss(<<<CSS
:root {
    --primary-color: #2A6C96;
    --sidebar-width: 250px;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f5f5;
}

.admin-wrapper {
    display: flex;
    min-height: 100vh;
}

.admin-sidebar {
    width: var(--sidebar-width);
    background: linear-gradient(180deg, #1a1a1a 0%, #2d2d2d 100%);
    color: white;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    left: 0;
    top: 0;
    z-index: 1000;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.admin-sidebar .logo {
    padding: 20px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.admin-sidebar .logo h3 {
    color: white;
    margin: 0;
    font-size: 20px;
    font-weight: 600;
}

.admin-sidebar .nav-menu {
    padding: 20px 0;
}

.admin-sidebar .nav-menu a {
    display: block;
    padding: 12px 20px;
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.admin-sidebar .nav-menu a:hover,
.admin-sidebar .nav-menu a.active {
    background: rgba(42, 108, 150, 0.2);
    color: white;
    border-left-color: var(--primary-color);
}

.admin-sidebar .nav-menu a i {
    width: 20px;
    margin-right: 10px;
}

.admin-main {
    flex: 1;
    margin-left: var(--sidebar-width);
}

.admin-header {
    background: white;
    padding: 15px 30px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.admin-header h1 {
    font-size: 24px;
    margin: 0;
    color: #333;
}

.admin-content {
    padding: 30px;
}

@media (max-width: 768px) {
    .admin-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .admin-sidebar.active {
        transform: translateX(0);
    }
    
    .admin-main {
        margin-left: 0;
    }
}
CSS
);

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> - Admin Panel</title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<div class="admin-wrapper">
    <?php if (!Yii::$app->user->isGuest): ?>
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="logo">
            <h3><i class="fas fa-building"></i> Admin Panel</h3>
            <small style="color: rgba(255,255,255,0.6);">Bestway Facade</small>
        </div>
        <nav class="nav-menu">
            <a href="<?= \yii\helpers\Url::to(['/admin/dashboard']) ?>" class="<?= Yii::$app->controller->id == 'admin' && Yii::$app->controller->action->id == 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="<?= \yii\helpers\Url::to(['/admin/project/index']) ?>" class="<?= Yii::$app->controller->id == 'project' ? 'active' : '' ?>">
                <i class="fas fa-project-diagram"></i> Projects
            </a>
            <a href="<?= \yii\helpers\Url::to(['/admin/product/index']) ?>" class="<?= Yii::$app->controller->id == 'product' ? 'active' : '' ?>">
                <i class="fas fa-box"></i> Products
            </a>
            <a href="<?= \yii\helpers\Url::to(['/admin/career/index']) ?>" class="<?= Yii::$app->controller->id == 'career' ? 'active' : '' ?>">
                <i class="fas fa-briefcase"></i> Careers
            </a>
            <a href="<?= \yii\helpers\Url::to(['/site/index']) ?>" target="_blank">
                <i class="fas fa-external-link-alt"></i> View Site
            </a>
            <a href="<?= \yii\helpers\Url::to(['/admin/logout']) ?>" style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 20px;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-header">
            <h1><?= Html::encode($this->title) ?></h1>
            <div>
                <span style="color: #666; margin-right: 15px;">
                    <i class="fas fa-user"></i> <?= Html::encode(Yii::$app->user->identity->username) ?>
                </span>
                <a href="<?= \yii\helpers\Url::to(['/admin/logout']) ?>" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        <div class="admin-content">
            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <?= Alert::widget([
                    'options' => ['class' => 'alert-success alert-dismissible fade show'],
                    'body' => '<i class="fas fa-check-circle"></i> ' . Yii::$app->session->getFlash('success'),
                ]) ?>
            <?php endif; ?>
            
            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <?= Alert::widget([
                    'options' => ['class' => 'alert-danger alert-dismissible fade show'],
                    'body' => '<i class="fas fa-exclamation-circle"></i> ' . Yii::$app->session->getFlash('error'),
                ]) ?>
            <?php endif; ?>
            
            <?= $content ?>
        </div>
    </div>
    <?php else: ?>
    <div class="admin-main" style="margin-left: 0;">
        <?= $content ?>
    </div>
    <?php endif; ?>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>

