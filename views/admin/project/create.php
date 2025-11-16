<?php

/** @var yii\web\View $this */
/** @var app\models\Project $model */
/** @var yii\widgets\ActiveForm $form */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Create Project';
$this->params['breadcrumbs'][] = ['label' => 'Projects', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss(<<<CSS
.form-container {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-control:focus {
    border-color: #2A6C96;
    box-shadow: 0 0 0 0.2rem rgba(42, 108, 150, 0.25);
}

.btn-primary {
    background: #2A6C96;
    border-color: #2A6C96;
}

.btn-primary:hover {
    background: #244d6e;
    border-color: #244d6e;
}

.image-preview {
    max-width: 300px;
    max-height: 200px;
    margin-top: 10px;
    border-radius: 8px;
    display: none;
}

.image-preview.show {
    display: block;
}
CSS
);

?>

<div class="form-container">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data']
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'required' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'slug')->textInput(['maxlength' => true])->hint('Leave empty to auto-generate') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'subtitle')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <?= $form->field($model, 'project_type')->textInput(['maxlength' => true])->hint('e.g., Residential Development, Commercial, etc.') ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'main_image')->fileInput(['accept' => 'image/*', 'id' => 'image-upload'])->hint('Upload main project image') ?>
            <?= Html::img('', ['id' => 'image-preview', 'class' => 'image-preview', 'alt' => 'Preview']) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'status')->dropDownList([
                'published' => 'Published',
                'draft' => 'Draft',
            ]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number', 'value' => 0]) ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('<i class="fas fa-save"></i> Create Project', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('<i class="fas fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$this->registerJs(<<<JS
document.getElementById('image-upload').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('image-preview');
            preview.src = e.target.result;
            preview.classList.add('show');
        };
        reader.readAsDataURL(file);
    }
});
JS
);
?>

