<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
/** @var app\models\LoginForm $model */

$this->title = 'Sign In';
?>

<div class="rf-auth-form-wrap">
    <h2 class="rf-auth-form-title">Sign in</h2>
    <p class="rf-auth-form-subtitle">Enter your credentials below to continue.</p>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'options' => ['class' => 'rf-auth-form'],
        'fieldConfig' => [
            'template' => "{label}\n<div class=\"rf-auth-input-wrap\">{input}</div>\n{error}",
            'labelOptions' => ['class' => 'rf-auth-label'],
            'inputOptions' => ['class' => 'form-control rf-auth-input'],
            'errorOptions' => ['class' => 'rf-auth-error'],
        ],
    ]); ?>

    <?= $form->field($model, 'phone', [
        'template' => "{label}\n<div class=\"rf-auth-input-wrap\"><i class=\"typcn typcn-phone rf-auth-input-icon\" aria-hidden=\"true\"></i>{input}</div>\n{error}",
    ])->textInput([
        'autofocus' => true,
        'placeholder' => 'e.g. 0771234567',
        'autocomplete' => 'tel',
    ])->label('Phone Number') ?>

    <?= $form->field($model, 'password', [
        'template' => "{label}\n<div class=\"rf-auth-input-wrap\"><i class=\"typcn typcn-lock-closed rf-auth-input-icon\" aria-hidden=\"true\"></i>{input}<button type=\"button\" class=\"rf-auth-password-toggle\" aria-label=\"Show password\" data-target=\"loginform-password\"><i class=\"typcn typcn-eye\"></i></button></div>\n{error}",
    ])->passwordInput([
        'placeholder' => 'Your password',
        'id' => 'loginform-password',
        'autocomplete' => 'current-password',
    ])->label('Password') ?>

    <?= $form->field($model, 'rememberMe', [
        'options' => ['class' => 'mb-3 field-loginform-rememberme'],
        'template' => "<div class=\"rf-auth-remember\">{input}{label}</div>\n{error}",
        'labelOptions' => ['class' => 'rf-auth-remember-label'],
    ])->checkbox(['class' => 'form-check-input'], false) ?>

    <div class="d-grid">
        <?= Html::submitButton('Sign In <i class="typcn typcn-arrow-right"></i>', [
            'class' => 'btn rf-auth-submit',
            'encode' => false,
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <div class="rf-auth-footer-links">
        <?= Html::a('<i class="typcn typcn-arrow-left"></i> Back', ['/site/index'], ['class' => 'rf-auth-footer-link']) ?>
        <span class="rf-auth-footer-link muted">Contact admin for password reset</span>
        <?= Html::a('Tenant info', ['/portal'], ['class' => 'rf-auth-footer-link']) ?>
    </div>
</div>
