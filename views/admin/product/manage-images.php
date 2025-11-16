<?php

/** @var yii\web\View $this */
/** @var app\models\Product $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Manage Images: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Manage Images';

$this->registerCss(<<<CSS
.manage-container {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.upload-form {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
}

#file-list {
    background: white;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ddd;
}

#file-names li {
    padding: 5px 0;
    color: #666;
    font-size: 13px;
}

#file-names li:before {
    content: "📷 ";
    margin-right: 5px;
}

.progress {
    height: 25px;
    margin-bottom: 10px;
}

.image-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
}

.image-item {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    background: white;
}

.image-item img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
}

.image-actions {
    padding: 10px;
    background: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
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

    <!-- Upload Form -->
    <div class="upload-form">
        <h3><i class="fas fa-upload"></i> Upload Images (Bulk Upload Supported)</h3>
        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data', 'id' => 'bulk-upload-form']
        ]); ?>
        
        <div class="row">
            <div class="col-md-10">
                <input type="file" name="images[]" accept="image/*" class="form-control" id="image-upload-input" multiple>
                <small class="form-text text-muted">
                    <i class="fas fa-info-circle"></i> You can select multiple images at once (Hold Ctrl/Cmd to select multiple files). Max 10MB per file.
                </small>
                <div id="file-list" class="mt-2" style="display: none;">
                    <strong>Selected files:</strong>
                    <ul id="file-names" class="mb-0" style="list-style: none; padding-left: 0;"></ul>
                </div>
            </div>
            <div class="col-md-2">
                <?= Html::submitButton('<i class="fas fa-upload"></i> Upload All', ['class' => 'btn btn-primary w-100', 'id' => 'upload-btn']) ?>
            </div>
        </div>
        
        <div id="upload-progress" style="display: none; margin-top: 15px;">
            <div class="progress">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
            </div>
            <small class="text-muted" id="upload-status">Uploading...</small>
        </div>
        
        <?php ActiveForm::end(); ?>
    </div>

    <!-- Existing Images -->
    <h3>Gallery Images (<?= count($model->productImages) ?>)</h3>
    
    <?php if (!empty($model->productImages)): ?>
        <div class="image-grid">
            <?php foreach ($model->productImages as $image): ?>
                <div class="image-item">
                    <?= Html::img(Yii::$app->request->baseUrl . $image->image_path, [
                        'alt' => $image->alt_text ?: $model->name,
                        'style' => 'width: 100%; height: 200px; object-fit: cover;'
                    ]) ?>
                    <div class="image-actions">
                        <span class="sort-order">Order: <?= $image->sort_order ?></span>
                        <?php $form = \yii\widgets\ActiveForm::begin([
                            'action' => ['manage-images', 'id' => $model->id],
                            'method' => 'post',
                            'options' => ['style' => 'display: inline;']
                        ]); ?>
                        <?= Html::hiddenInput('delete_id', $image->id) ?>
                        <?= Html::submitButton('<i class="fas fa-trash"></i>', [
                            'class' => 'btn btn-sm btn-danger',
                            'data-confirm' => 'Are you sure you want to delete this image?',
                        ]) ?>
                        <?php \yii\widgets\ActiveForm::end(); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No images uploaded yet. Upload images using the form above.
        </div>
    <?php endif; ?>
</div>

<?php
$this->registerJs(<<<JS
// Show selected files
const fileInput = document.getElementById('image-upload-input');
const fileList = document.getElementById('file-list');
const fileNames = document.getElementById('file-names');
const uploadBtn = document.getElementById('upload-btn');

if (fileInput) {
    fileInput.addEventListener('change', function(e) {
        const files = e.target.files;
        if (files.length > 0) {
            fileList.style.display = 'block';
            fileNames.innerHTML = '';
            
            Array.from(files).forEach(function(file, index) {
                const li = document.createElement('li');
                li.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
                fileNames.appendChild(li);
            });
            
            uploadBtn.innerHTML = '<i class="fas fa-upload"></i> Upload ' + files.length + ' Image' + (files.length > 1 ? 's' : '');
        } else {
            fileList.style.display = 'none';
            uploadBtn.innerHTML = '<i class="fas fa-upload"></i> Upload All';
        }
    });
}

// Form submission with progress
const uploadForm = document.getElementById('bulk-upload-form');
const uploadProgress = document.getElementById('upload-progress');
const progressBar = uploadProgress.querySelector('.progress-bar');
const uploadStatus = document.getElementById('upload-status');

if (uploadForm) {
    uploadForm.addEventListener('submit', function(e) {
        const files = fileInput.files;
        if (files.length === 0) {
            e.preventDefault();
            alert('Please select at least one image to upload.');
            fileInput.focus();
            return false;
        }
        
        // Validate file sizes (max 10MB per file)
        let hasLargeFile = false;
        Array.from(files).forEach(function(file) {
            if (file.size > 10 * 1024 * 1024) {
                hasLargeFile = true;
            }
        });
        
        if (hasLargeFile) {
            e.preventDefault();
            alert('One or more files exceed 10MB limit. Please select smaller images.');
            return false;
        }
        
        // Show progress
        uploadProgress.style.display = 'block';
        progressBar.style.width = '50%';
        uploadStatus.textContent = 'Uploading ' + files.length + ' image(s)... Please wait.';
        uploadBtn.disabled = true;
        uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
        
        // Simulate progress (actual progress handled by server)
        let progress = 50;
        const progressInterval = setInterval(function() {
            progress += 5;
            if (progress < 95) {
                progressBar.style.width = progress + '%';
            }
        }, 200);
        
        // Clear interval after form submission completes
        setTimeout(function() {
            clearInterval(progressInterval);
        }, 10000);
    });
}
JS
);
?>

