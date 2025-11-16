<?php

/** @var yii\web\View $this */
/** @var app\models\Product $model */
/** @var yii\widgets\ActiveForm $form */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\bootstrap5\Alert;

$this->title = 'Create Product';
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss(<<<CSS
.form-container {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 0.5rem;
}

.form-control {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 10px 15px;
    font-size: 14px;
}

.form-control:focus {
    border-color: #2A6C96;
    box-shadow: 0 0 0 0.2rem rgba(42, 108, 150, 0.25);
    outline: none;
}

.btn-primary {
    background: #2A6C96;
    border-color: #2A6C96;
    padding: 10px 25px;
    font-weight: 600;
}

.btn-primary:hover {
    background: #244d6e;
    border-color: #244d6e;
}

.btn-secondary {
    padding: 10px 25px;
}

.image-preview {
    max-width: 300px;
    max-height: 200px;
    margin-top: 10px;
    border-radius: 8px;
    display: none;
    border: 2px solid #ddd;
}

.image-preview.show {
    display: block;
}

.invalid-feedback {
    display: block;
    color: #dc3545;
    font-size: 13px;
    margin-top: 5px;
}

.is-invalid {
    border-color: #dc3545;
}

.help-block {
    font-size: 12px;
    color: #6c757d;
    margin-top: 5px;
}

.alert {
    margin-bottom: 20px;
}
CSS
);

?>

<div class="form-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= Html::a('<i class="fas fa-arrow-left"></i> Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>
    
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <h5><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h5>
            <ul class="mb-0">
                <?php foreach ($model->getErrors() as $attribute => $errors): ?>
                    <?php foreach ($errors as $error): ?>
                        <li><?= Html::encode($error) ?></li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php $form = ActiveForm::begin([
        'options' => [
            'enctype' => 'multipart/form-data',
            'id' => 'product-form',
        ],
        'enableClientValidation' => true,
        'enableAjaxValidation' => false,
        'fieldConfig' => [
            'template' => "<div class=\"form-group\">{label}\n{input}\n{error}\n{hint}</div>",
            'labelOptions' => ['class' => 'form-label'],
            'inputOptions' => ['class' => 'form-control'],
            'errorOptions' => ['class' => 'invalid-feedback', 'tag' => 'div'],
            'hintOptions' => ['class' => 'help-block'],
        ],
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'autofocus' => true])->label('Product Name <span class="text-danger">*</span>') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'slug')->textInput(['maxlength' => true])->hint('Leave empty to auto-generate from name') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'category')->textInput(['maxlength' => true])->hint('e.g., Curtainwall, Doors & Windows, etc.') ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'status')->dropDownList([
                'published' => 'Published',
                'draft' => 'Draft',
            ], ['class' => 'form-select']) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number', 'value' => 0]) ?>
        </div>
    </div>

    <?= $form->field($model, 'short_description')->textarea(['rows' => 3, 'class' => 'form-control'])->hint('Brief description (max 500 characters)') ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 8, 'class' => 'form-control']) ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'cover_image')->fileInput(['accept' => 'image/*', 'id' => 'image-upload', 'class' => 'form-control'])->hint('Upload product cover image (optional)') ?>
            <?= Html::img('', ['id' => 'image-preview', 'class' => 'image-preview', 'alt' => 'Preview']) ?>
        </div>
    </div>

    <div class="form-group mt-4">
        <?= Html::submitButton('<i class="fas fa-save"></i> Create Product', ['class' => 'btn btn-primary btn-lg']) ?>
        <?= Html::a('<i class="fas fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-secondary btn-lg']) ?>
    </div>
    
    <div class="alert alert-info mt-3">
        <i class="fas fa-info-circle"></i> <strong>After creating:</strong> You can add gallery images and features from the product view page.
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$this->registerJs(<<<JS
// Image preview
const imageUpload = document.getElementById('image-upload');
if (imageUpload) {
    imageUpload.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('image-preview');
                if (preview) {
                    preview.src = e.target.result;
                    preview.classList.add('show');
                }
            };
            reader.readAsDataURL(file);
        }
    });
}

// Auto-generate slug from name
const nameInput = document.querySelector('[name="Product[name]"]');
const slugInput = document.querySelector('[name="Product[slug]"]');
if (nameInput && slugInput) {
    nameInput.addEventListener('blur', function() {
        if (!slugInput.value) {
            const name = this.value.toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = name;
        }
    });
}

// Form validation feedback
const form = document.getElementById('product-form');
if (form) {
    form.addEventListener('submit', function(e) {
        const nameValue = nameInput ? nameInput.value.trim() : '';
        if (!nameValue) {
            e.preventDefault();
            alert('Product name is required!');
            if (nameInput) {
                nameInput.focus();
                nameInput.classList.add('is-invalid');
            }
            return false;
        }
    });
}
JS
);
?>
