<?php

/** @var yii\web\View $this */
/** @var app\models\Career $model */
/** @var yii\widgets\ActiveForm $form */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Update Career: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Careers', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';

$this->registerCss(<<<CSS
.form-container {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-control:focus {
    border-color: #2A6C96;
    box-shadow: 0 0 0 0.2rem rgba(42, 108, 150, 0.25);
}

.btn-primary {
    background: #2A6C96;
    border-color: #2A6C96;
}
CSS
);

?>

<div class="form-container">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'required' => true]) ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'experience_required')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'status')->dropDownList([
                'published' => 'Published',
                'draft' => 'Draft',
            ]) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number']) ?>
        </div>
    </div>

    <?= $form->field($model, 'icon')->textInput(['maxlength' => true])->hint('FontAwesome icon class') ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>

    <?= $form->field($model, 'requirements')->textarea(['rows' => 8]) ?>

    <div class="form-group">
        <?= Html::submitButton('<i class="fas fa-save"></i> Update Career', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('<i class="fas fa-times"></i> Cancel', ['view', 'id' => $model->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

