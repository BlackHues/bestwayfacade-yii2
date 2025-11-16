<?php

/** @var yii\web\View $this */
/** @var app\models\Project $model */

use yii\helpers\Html;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Projects', 'url' => ['index']];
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
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.view-image {
    width: 100%;
    max-width: 500px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.view-details h3 {
    color: #2A6C96;
    margin-bottom: 15px;
}

.detail-item {
    margin-bottom: 15px;
}

.detail-label {
    font-weight: 600;
    color: #666;
    margin-bottom: 5px;
}

.detail-value {
    color: #333;
}

.status-badge {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
}

.status-published {
    background: #d4edda;
    color: #155724;
}

.status-draft {
    background: #f8d7da;
    color: #721c24;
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
            <?= Html::a('<i class="fas fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data-confirm' => 'Are you sure you want to delete this project?',
                'data-method' => 'post',
            ]) ?>
            <?= Html::a('<i class="fas fa-list"></i> Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    </div>

    <div class="view-content">
        <div>
            <?php if ($model->main_image): ?>
                <?= Html::img(Yii::$app->request->baseUrl . $model->main_image, ['class' => 'view-image', 'alt' => $model->title]) ?>
            <?php else: ?>
                <div class="view-image" style="background: #f0f0f0; height: 300px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-image fa-3x text-muted"></i>
                </div>
            <?php endif; ?>
        </div>

        <div class="view-details">
            <div class="detail-item">
                <div class="detail-label">Title</div>
                <div class="detail-value"><?= Html::encode($model->title) ?></div>
            </div>

            <?php if ($model->subtitle): ?>
            <div class="detail-item">
                <div class="detail-label">Subtitle</div>
                <div class="detail-value"><?= Html::encode($model->subtitle) ?></div>
            </div>
            <?php endif; ?>

            <div class="detail-item">
                <div class="detail-label">Slug</div>
                <div class="detail-value"><?= Html::encode($model->slug) ?></div>
            </div>

            <?php if ($model->location): ?>
            <div class="detail-item">
                <div class="detail-label">Location</div>
                <div class="detail-value"><?= Html::encode($model->location) ?></div>
            </div>
            <?php endif; ?>

            <?php if ($model->project_type): ?>
            <div class="detail-item">
                <div class="detail-label">Project Type</div>
                <div class="detail-value"><?= Html::encode($model->project_type) ?></div>
            </div>
            <?php endif; ?>

            <div class="detail-item">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <span class="status-badge <?= $model->status === 'published' ? 'status-published' : 'status-draft' ?>">
                        <?= ucfirst($model->status) ?>
                    </span>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Sort Order</div>
                <div class="detail-value"><?= $model->sort_order ?></div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Created At</div>
                <div class="detail-value"><?= $model->created_at ? date('Y-m-d H:i:s', $model->created_at) : '-' ?></div>
            </div>

            <?php if ($model->description): ?>
            <div class="detail-item">
                <div class="detail-label">Description</div>
                <div class="detail-value"><?= nl2br(Html::encode($model->description)) ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

