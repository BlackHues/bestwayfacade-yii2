<?php

/** @var yii\web\View $this */
/** @var app\models\Product $model */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss(<<<CSS
.view-container {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.view-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.view-content {
    margin-bottom: 30px;
}

.view-image {
    width: 100%;
    max-width: 500px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.detail-item {
    margin-bottom: 15px;
}

.detail-label {
    font-weight: 600;
    color: #666;
    margin-bottom: 5px;
    font-size: 14px;
}

.detail-value {
    color: #333;
    font-size: 16px;
}

.images-section, .features-section {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 1px solid #eee;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.image-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
}

.image-item {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.image-item img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.feature-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 15px;
}

.feature-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 3px solid #2A6C96;
}

.feature-item i {
    color: #2A6C96;
    margin-right: 10px;
}
CSS
);

?>

<div class="view-container">
    <div class="view-header">
        <h1><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('<i class="fas fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('<i class="fas fa-images"></i> Manage Images', ['manage-images', 'id' => $model->id], ['class' => 'btn btn-info']) ?>
            <?= Html::a('<i class="fas fa-star"></i> Manage Features', ['manage-features', 'id' => $model->id], ['class' => 'btn btn-warning']) ?>
            <?= Html::a('<i class="fas fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data-confirm' => 'Are you sure you want to delete this product?',
                'data-method' => 'post',
            ]) ?>
            <?= Html::a('<i class="fas fa-list"></i> Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    </div>

    <div class="view-content">
        <div class="row">
            <div class="col-md-6">
                <?php if ($model->cover_image): ?>
                    <?= Html::img(Yii::$app->request->baseUrl . $model->cover_image, ['class' => 'view-image', 'alt' => $model->name]) ?>
                <?php else: ?>
                    <div class="view-image" style="background: #f0f0f0; height: 300px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-6 view-details">
                <div class="detail-item">
                    <div class="detail-label">Name</div>
                    <div class="detail-value"><?= Html::encode($model->name) ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Slug</div>
                    <div class="detail-value"><?= Html::encode($model->slug) ?></div>
                </div>

                <?php if ($model->category): ?>
                <div class="detail-item">
                    <div class="detail-label">Category</div>
                    <div class="detail-value"><?= Html::encode($model->category) ?></div>
                </div>
                <?php endif; ?>

                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="badge bg-<?= $model->status === 'published' ? 'success' : 'secondary' ?>">
                            <?= ucfirst($model->status) ?>
                        </span>
                    </div>
                </div>

                <?php if ($model->short_description): ?>
                <div class="detail-item">
                    <div class="detail-label">Short Description</div>
                    <div class="detail-value"><?= nl2br(Html::encode($model->short_description)) ?></div>
                </div>
                <?php endif; ?>

                <?php if ($model->description): ?>
                <div class="detail-item">
                    <div class="detail-label">Description</div>
                    <div class="detail-value"><?= nl2br(Html::encode($model->description)) ?></div>
                </div>
                <?php endif; ?>

                <div class="detail-item">
                    <div class="detail-label">Created At</div>
                    <div class="detail-value"><?= $model->created_at ? date('Y-m-d H:i:s', $model->created_at) : '-' ?></div>
                </div>
            </div>
        </div>

        <!-- Gallery Images Section -->
        <div class="images-section">
            <div class="section-header">
                <h3><i class="fas fa-images"></i> Gallery Images (<?= count($model->productImages) ?>)</h3>
                <?= Html::a('<i class="fas fa-plus"></i> Add Images', ['manage-images', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
            </div>
            <?php if (!empty($model->productImages)): ?>
                <div class="image-grid">
                    <?php foreach ($model->productImages as $image): ?>
                        <div class="image-item">
                            <?= Html::img(Yii::$app->request->baseUrl . $image->image_path, ['alt' => $image->alt_text ?: $model->name]) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">No gallery images added yet.</p>
            <?php endif; ?>
        </div>

        <!-- Features Section -->
        <div class="features-section">
            <div class="section-header">
                <h3><i class="fas fa-star"></i> Product Features (<?= count($model->productFeatures) ?>)</h3>
                <?= Html::a('<i class="fas fa-plus"></i> Add Feature', ['manage-features', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
            </div>
            <?php if (!empty($model->productFeatures)): ?>
                <div class="feature-list">
                    <?php foreach ($model->productFeatures as $feature): ?>
                        <div class="feature-item">
                            <?php if ($feature->icon): ?>
                                <i class="<?= Html::encode($feature->icon) ?>"></i>
                            <?php endif; ?>
                            <strong><?= Html::encode($feature->title) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">No features added yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
