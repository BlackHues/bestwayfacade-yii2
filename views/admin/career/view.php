<?php

/** @var yii\web\View $this */
/** @var app\models\Career $model */

use yii\helpers\Html;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Careers', 'url' => ['index']];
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

.detail-item {
    margin-bottom: 20px;
}

.detail-label {
    font-weight: 600;
    color: #666;
    margin-bottom: 8px;
    font-size: 14px;
}

.detail-value {
    color: #333;
    font-size: 16px;
}

.icon-preview {
    font-size: 48px;
    color: #2A6C96;
    margin-bottom: 10px;
}
CSS
);

?>

<div class="view-container">
    <div class="view-header">
        <h1><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('<i class="fas fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('<i class="fas fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data-confirm' => 'Are you sure you want to delete this career?',
                'data-method' => 'post',
            ]) ?>
            <?= Html::a('<i class="fas fa-list"></i> Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    </div>

    <div class="view-details">
        <?php if ($model->icon): ?>
        <div class="detail-item">
            <div class="icon-preview">
                <i class="<?= Html::encode($model->icon) ?>"></i>
            </div>
        </div>
        <?php endif; ?>

        <div class="detail-item">
            <div class="detail-label">Title</div>
            <div class="detail-value"><?= Html::encode($model->title) ?></div>
        </div>

        <?php if ($model->location): ?>
        <div class="detail-item">
            <div class="detail-label">Location</div>
            <div class="detail-value"><?= Html::encode($model->location) ?></div>
        </div>
        <?php endif; ?>

        <?php if ($model->experience_required): ?>
        <div class="detail-item">
            <div class="detail-label">Experience Required</div>
            <div class="detail-value"><?= Html::encode($model->experience_required) ?></div>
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

        <?php if ($model->description): ?>
        <div class="detail-item">
            <div class="detail-label">Description</div>
            <div class="detail-value"><?= nl2br(Html::encode($model->description)) ?></div>
        </div>
        <?php endif; ?>

        <?php if ($model->requirements): ?>
        <div class="detail-item">
            <div class="detail-label">Requirements</div>
            <div class="detail-value"><?= nl2br(Html::encode($model->requirements)) ?></div>
        </div>
        <?php endif; ?>

        <div class="detail-item">
            <div class="detail-label">Created At</div>
            <div class="detail-value"><?= $model->created_at ? date('Y-m-d H:i:s', $model->created_at) : '-' ?></div>
        </div>
    </div>
</div>

