<?php

/** @var yii\web\View $this */
/** @var app\models\Product $model */
/** @var app\models\ProductFeature $feature */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Manage Features: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Manage Features';

$this->registerCss(<<<CSS
.manage-container {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.add-form {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
}

.feature-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 15px;
}

.feature-item {
    padding: 20px;
    background: white;
    border: 1px solid #e9ecef;
    border-left: 4px solid #2A6C96;
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.feature-content {
    flex: 1;
}

.feature-item i {
    color: #2A6C96;
    margin-right: 10px;
    font-size: 20px;
}

.feature-title {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.sort-order {
    font-size: 12px;
    color: #666;
}
CSS
);

?>

<div class="manage-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= Html::a('<i class="fas fa-arrow-left"></i> Back to Product', ['view', 'id' => $model->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <!-- Add Feature Form -->
    <div class="add-form">
        <h3><i class="fas fa-plus-circle"></i> Add New Feature</h3>
        <?php $form = ActiveForm::begin(); ?>
        
        <div class="row">
            <div class="col-md-2">
                <?= $form->field($feature, 'icon')->textInput(['maxlength' => true])->hint('e.g., fas fa-check') ?>
            </div>
            <div class="col-md-8">
                <?= $form->field($feature, 'title')->textInput(['maxlength' => true, 'required' => true])->hint('Feature title/description') ?>
            </div>
            <div class="col-md-2">
                <?= $form->field($feature, 'sort_order')->textInput(['type' => 'number', 'value' => count($model->productFeatures)]) ?>
            </div>
        </div>
        
        <div class="form-group">
            <?= Html::submitButton('<i class="fas fa-plus"></i> Add Feature', ['class' => 'btn btn-primary']) ?>
        </div>
        
        <?php ActiveForm::end(); ?>
    </div>

    <!-- Existing Features -->
    <h3>Product Features (<?= count($model->productFeatures) ?>)</h3>
    
    <?php if (!empty($model->productFeatures)): ?>
        <div class="feature-list">
            <?php foreach ($model->productFeatures as $feat): ?>
                <div class="feature-item">
                    <div class="feature-content">
                        <?php if ($feat->icon): ?>
                            <i class="<?= Html::encode($feat->icon) ?>"></i>
                        <?php endif; ?>
                        <div class="feature-title"><?= Html::encode($feat->title) ?></div>
                        <div class="sort-order">Sort Order: <?= $feat->sort_order ?></div>
                    </div>
                    <div>
                        <?= Html::a('<i class="fas fa-trash"></i>', ['manage-features', 'id' => $model->id, 'delete' => $feat->id], [
                            'class' => 'btn btn-sm btn-danger',
                            'data-confirm' => 'Are you sure you want to delete this feature?',
                        ]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No features added yet. Add features using the form above.
        </div>
    <?php endif; ?>
</div>

