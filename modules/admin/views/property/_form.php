<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\Property $model */
?>

<?php $form = ActiveForm::begin(); ?>

<div class="row g-3">
    <div class="col-md-6">
        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    </div>
    <div class="col-md-6">
        <?= $form->field($model, 'city')->textInput(['maxlength' => true]) ?>
    </div>
</div>

<?= $form->field($model, 'address')->textarea(['rows' => 3]) ?>
<?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

<?php if (Yii::$app->user->identity->isSuperAdmin()): ?>
    <?= $form->field($model, 'owner_id')->textInput(['type' => 'number']) ?>
<?php endif; ?>

<div class="d-flex gap-2 mt-4">
    <?= Html::submitButton($model->isNewRecord ? 'Create Property' : 'Save Changes', ['class' => 'btn btn-rf-primary']) ?>
    <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-rf-outline']) ?>
</div>

<?php ActiveForm::end(); ?>
