<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var yii\db\ActiveRecord $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="record-form">
    <?php $form = ActiveForm::begin(); ?>

    <?php foreach ($model->attributes as $attribute => $value): ?>
        <?php if (!in_array($attribute, ['id','reference','original_id','amended_by','status'])): ?>
            <?= $form->field($model, $attribute)->textInput() ?>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>