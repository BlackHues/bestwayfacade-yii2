<?php

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Admin Login';

$this->registerCss(<<<CSS
body {
    background: linear-gradient(135deg, #2A6C96 0%, #244d6e 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    margin: 0;
}

.login-container {
    max-width: 400px;
    width: 100%;
    padding: 20px;
}

.login-box {
    background: white;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
}

.login-box h2 {
    color: #2A6C96;
    text-align: center;
    margin-bottom: 30px;
    font-weight: 600;
}

.login-box .form-control:focus {
    border-color: #2A6C96;
    box-shadow: 0 0 0 0.2rem rgba(42, 108, 150, 0.25);
}

.btn-primary {
    background: #2A6C96;
    border-color: #2A6C96;
    width: 100%;
    padding: 12px;
    font-weight: 600;
}

.btn-primary:hover {
    background: #244d6e;
    border-color: #244d6e;
}

.alert {
    margin-bottom: 20px;
}
CSS
);

?>

<div class="login-container">
    <div class="login-box">
        <h2><i class="fas fa-lock"></i> Admin Login</h2>
        
        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
        <?php endif; ?>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label'],
                'inputOptions' => ['class' => 'form-control'],
                'errorOptions' => ['class' => 'invalid-feedback'],
            ],
        ]); ?>

        <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Enter username']) ?>

        <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Enter password']) ?>

        <?= $form->field($model, 'rememberMe')->checkbox() ?>

        <div class="form-group">
            <?= Html::submitButton('Login', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="text-center mt-3" style="color: #666; font-size: 14px;">
            <small>Default: admin / admin123</small>
        </div>
    </div>
</div>

