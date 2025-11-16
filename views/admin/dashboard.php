<?php

/** @var yii\web\View $this */

$this->title = 'Dashboard';

$this->registerCss(<<<CSS
.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.stat-card .icon {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: white;
    margin-bottom: 15px;
}

.stat-card.projects .icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.stat-card.products .icon {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stat-card.careers .icon {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.stat-card h3 {
    font-size: 32px;
    font-weight: 700;
    margin: 10px 0;
    color: #333;
}

.stat-card p {
    color: #666;
    margin: 0;
    font-size: 14px;
}

.quick-actions {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.quick-actions h3 {
    margin-bottom: 20px;
    color: #333;
}

.action-buttons {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.action-btn {
    padding: 15px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 10px;
}

.action-btn:hover {
    background: #2A6C96;
    color: white;
    border-color: #2A6C96;
    transform: translateY(-2px);
}

.action-btn i {
    font-size: 20px;
}
CSS
);

?>

<div class="dashboard-stats">
    <div class="stat-card projects">
        <div class="icon">
            <i class="fas fa-project-diagram"></i>
        </div>
        <p>Total Projects</p>
        <h3><?= $projectsCount ?></h3>
        <a href="<?= \yii\helpers\Url::to(['/admin/project/index']) ?>" style="color: #667eea; text-decoration: none; font-size: 14px; margin-top: 10px; display: inline-block;">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="stat-card products">
        <div class="icon">
            <i class="fas fa-box"></i>
        </div>
        <p>Total Products</p>
        <h3><?= $productsCount ?></h3>
        <a href="<?= \yii\helpers\Url::to(['/admin/product/index']) ?>" style="color: #f5576c; text-decoration: none; font-size: 14px; margin-top: 10px; display: inline-block;">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="stat-card careers">
        <div class="icon">
            <i class="fas fa-briefcase"></i>
        </div>
        <p>Total Careers</p>
        <h3><?= $careersCount ?></h3>
        <a href="<?= \yii\helpers\Url::to(['/admin/career/index']) ?>" style="color: #00f2fe; text-decoration: none; font-size: 14px; margin-top: 10px; display: inline-block;">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<div class="quick-actions">
    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
    <div class="action-buttons">
        <a href="<?= \yii\helpers\Url::to(['/admin/project/create']) ?>" class="action-btn">
            <i class="fas fa-plus-circle"></i>
            <span>Add New Project</span>
        </a>
        <a href="<?= \yii\helpers\Url::to(['/admin/product/create']) ?>" class="action-btn">
            <i class="fas fa-plus-circle"></i>
            <span>Add New Product</span>
        </a>
        <a href="<?= \yii\helpers\Url::to(['/admin/career/create']) ?>" class="action-btn">
            <i class="fas fa-plus-circle"></i>
            <span>Add New Career</span>
        </a>
        <a href="<?= \yii\helpers\Url::to(['/site/index']) ?>" target="_blank" class="action-btn">
            <i class="fas fa-external-link-alt"></i>
            <span>View Website</span>
        </a>
    </div>
</div>

