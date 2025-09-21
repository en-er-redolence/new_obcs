<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use backend\models\Company;

$companyName = $model->company_fkid 
    ? Company::findOne($model->company_fkid)->company_name 
    : '';
?>

<div class="card card-primary lma-purchase-form">
    <div class="card-header">
        <h3 class="card-title"><?= $model->isNewRecord ? 'Create' : 'Amend' ?></h3>
    </div>

    <?php 
    $form = ActiveForm::begin([
        'options' => ['class' => 'table-form'],
        'fieldConfig' => [
            'template' => "<tr><th style='width: 200px'>{label}</th><td>{input}{error}</td></tr>",
            'labelOptions' => ['style' => 'font-weight: normal;'],
        ],
    ]); ?>

    <?= $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>

    <div class="card-body">
        <table class="table table-bordered table-striped">

            <!-- Company: show as text, submit hidden value -->
            <tr>
                <th>Company</th>
                <td>
                    <p class="form-control-plaintext fw-bold"><?= Html::encode($companyName) ?></p>
                    <?= Html::hiddenInput('LmaPurchase[company_fkid]', $model->company_fkid) ?>
                </td>
            </tr>

            <!-- Quarter -->
            <tr>
                <th>Quarter</th>
                <td>
                    <p class="form-control-plaintext"><?= Html::encode($model->quarter) ?></p>
                    <?= Html::hiddenInput('LmaPurchase[quarter]', $model->quarter) ?>
                </td>
            </tr>

            <!-- Year -->
            <tr>
                <th>Year</th>
                <td>
                    <p class="form-control-plaintext"><?= Html::encode($model->year) ?></p>
                    <?= Html::hiddenInput('LmaPurchase[year]', $model->year) ?>
                </td>
            </tr>

            <!-- Reference Number -->
            <tr>
                <th>Reference Number</th>
                <td>
                    <p class="form-control-plaintext fw-bold"><?= Html::encode($model->ref_num) ?></p>
                    <?= Html::hiddenInput('LmaPurchase[ref_num]', $model->ref_num) ?>
                </td>
            </tr>

            <!-- ✅ Editable Volume -->
            <?= $form->field($model, 'lma_purchase_volume')->textInput([
                'class' => 'form-control' . ($model->hasErrors('lma_purchase_volume') ? ' is-invalid' : ''),
                'style' => 'width: 150px;',
            ]) ?>

            <!-- Approval Status -->
            <tr>
                <th>Approval Status</th>
                <td>
                    <p class="form-control-plaintext fw-bold">
                        <?= Html::encode($statusLabels[$model->is_approve] ?? 'Unknown') ?>
                    </p>
                    <?= Html::hiddenInput('LmaPurchase[is_approve]', $model->is_approve) ?>
                </td>
            </tr>

            <!-- Dates -->
            <tr>
                <th>Date of Approval</th>
                <td>
                    <p class="form-control-plaintext"><?= Html::encode($model->date_of_approval) ?></p>
                    <?= Html::hiddenInput('LmaPurchase[date_of_approval]', $model->date_of_approval) ?>
                </td>
            </tr>
            <tr>
                <th>Date of Rejection</th>
                <td>
                    <p class="form-control-plaintext"><?= Html::encode($model->date_of_rejection) ?></p>
                    <?= Html::hiddenInput('LmaPurchase[date_of_rejection]', $model->date_of_rejection) ?>
                </td>
            </tr>

        </table>
    </div>

    <div class="card-footer text-center">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>