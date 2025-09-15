<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
/** @var yii\web\View $this */
/** @var frontend\models\ProjectedSales $model */
/** @var yii\widgets\ActiveForm $form */

$this->title = 'Gasoline Import Entry';

/* $this->params['breadcrumbs'][] = ['label' => 'Gasoline Imports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title; */
?>

<div class="gasoline-import-create">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-plus-circle mr-2"></i>
                        <?= Html::encode($this->title) ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-gas-pump mr-2"></i>
                        Import Information
                    </h4>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'options' => ['enctype' => 'multipart/form-data']
                    ]); ?>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <?= $form->field($model, 'year', [
                                'labelOptions' => ['class' => 'font-weight-semibold']
                            ])->textInput([
                                'maxlength' => 4,
                                'class' => 'form-control text-center',
                                'placeholder' => 'YYYY'
                            ])->label('Reporting Year') ?>
                        </div>
                        
                        <div class="col-md-3">
                            <?= $form->field($model, 'quarter', [
                                'labelOptions' => ['class' => 'font-weight-semibold']
                            ])->dropDownList(
                                [1 => 'Q1 (Jan-Mar)', 2 => 'Q2 (Apr-Jun)', 3 => 'Q3 (Jul-Sep)', 4 => 'Q4 (Oct-Dec)'],
                                [
                                    'prompt' => 'Select Quarter',
                                    'class' => 'form-control' . ($model->hasErrors('quarter') ? ' is-invalid' : ''),
                                ]
                            )->label('Quarter Period') ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'gasoline_volume', [
                                'labelOptions' => ['class' => 'font-weight-semibold']
                            ])->textInput([
                                'data-type' => 'number',
                                'maxlength' => 10,
                                'class' => 'form-control text-right',
                                'placeholder' => '0.00',
                                'style' => 'font-family: monospace;'
                            ])->label('Import Volume (in kL)') ?>
                        </div>
                    </div>
                    
                   
                    
                    <hr class="my-4">
                    
                    <div class="row">
                        <div class="col-12 text-right">
                            <?= Html::a(
                                '<i class="fas fa-times mr-1"></i>Cancel', 
                                ['index'], 
                                ['class' => 'btn btn-secondary mr-2']
                            ) ?>
                            <?= Html::resetButton(
                                '<i class="fas fa-undo mr-1"></i>Reset Form', 
                                ['class' => 'btn btn-outline-secondary mr-2', 'id' => 'btnReset']
                            ) ?>
                            <?= Html::submitButton(
                                '<i class="fas fa-save mr-1"></i>Save Import Record', 
                                ['class' => 'btn btn-success']
                            ) ?>
                        </div>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom styles matching bioethanol pattern */
.gasoline-import-create .card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border: none;
    margin-bottom: 1rem;
}

.gasoline-import-create .card-header {
    border-bottom: 1px solid rgba(0,0,0,.125);
}

.gasoline-import-create .form-control:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.gasoline-import-create .font-weight-semibold {
    font-weight: 600;
}

.gasoline-import-create .alert {
    border: none;
    border-radius: 0.375rem;
}

.gasoline-import-create .btn {
    font-weight: 500;
    padding: 0.5rem 1rem;
}

.gasoline-import-create .btn-success {
    background-color: #28a745;
    border-color: #28a745;
}

.gasoline-import-create .btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .gasoline-import-create .text-right {
        text-align: left !important;
        margin-top: 1rem;
    }
    
    .gasoline-import-create .btn {
        width: 100%;
        margin: 0.25rem 0 !important;
    }
}
</style>