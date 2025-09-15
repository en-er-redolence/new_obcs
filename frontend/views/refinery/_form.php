<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
/** @var yii\web\View $this */
/** @var frontend\models\BioethanolImports $model */
/** @var yii\widgets\ActiveForm $form */

$this->title = 'Refinery Product Entry';
?>

<div class="refinery-create">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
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
                        <i class="fas fa-file-contract mr-2"></i>
                        Refinery Product Information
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
                            ])->label('Year') ?>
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
                            )->label('Quarter') ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'refinery_volume', [
                                'labelOptions' => ['class' => 'font-weight-semibold']
                            ])->textInput([
                                'data-type' => 'number',
                                'maxlength' => 10,
                                'class' => 'form-control text-right',
                                'placeholder' => '0.00',
                                'style' => 'font-family: monospace;'
                            ])->label('Purchased Volume (in kiloLiters)') ?>
                        </div>
                    </div>
                    
                    <!-- File Upload Section -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="font-weight-semibold">
                                    <i class="fas fa-upload mr-2"></i>
                                    Proof of Purchase Document
                                </label>
                                <?= $form->field($model, 'upload_refinery', [
                                    'template' => '{input}{error}'
                                ])->fileInput([
                                    'class' => 'form-control-file',
                                    'accept' => '.pdf,.doc,.docx'
                                ]) ?>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Please upload only the letter of application. You must still submit a hard copy 
                                    of the complete application with all attachments.
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="row">
                        <div class="col-12 text-right">
                            <?= Html::resetButton(
                                '<i class="fas fa-undo mr-1"></i>Reset Form', 
                                ['class' => 'btn btn-outline-secondary mr-2', 'id' => 'btnReset']
                            ) ?>
                            <?= Html::submitButton(
                                '<i class="fas fa-save mr-1"></i>Save Application', 
                                ['class' => 'btn btn-primary']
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
/* Custom styles matching gasoline pattern */
.refinery-create .card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border: none;
    margin-bottom: 1rem;
}

.refinery-create .card-header {
    border-bottom: 1px solid rgba(0,0,0,.125);
}

.refinery-create .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.refinery-create .font-weight-semibold {
    font-weight: 600;
}

.refinery-create .alert {
    border: none;
    border-radius: 0.375rem;
}

.refinery-create .btn {
    font-weight: 500;
    padding: 0.5rem 1rem;
}

.refinery-create .btn-primary {
    background-color: #007bff;
    border-color: #007bff;
}

.refinery-create .btn-primary:hover {
    background-color: #0069d9;
    border-color: #0062cc;
}

.refinery-create .form-control-file {
    padding: 0.375rem 0;
}

.refinery-create .form-control-file:focus {
    outline: none;
    box-shadow: none;
}

/* File upload styling */
.refinery-create .form-control-file {
    border: 2px dashed #dee2e6;
    border-radius: 0.375rem;
    padding: 1rem;
    background-color: #f8f9fa;
    transition: all 0.15s ease-in-out;
}

.refinery-create .form-control-file:hover {
    border-color: #007bff;
    background-color: #e7f1ff;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .refinery-create .text-right {
        text-align: left !important;
        margin-top: 1rem;
    }
    
    .refinery-create .btn {
        width: 100%;
        margin: 0.25rem 0 !important;
    }
}
</style>

<?php
// Load AutoNumeric
$this->registerJsFile(
    'https://cdn.jsdelivr.net/npm/autonumeric@4.10.10/dist/autoNumeric.min.js',
    ['depends' => [\yii\web\JqueryAsset::class]]
);

// Initialize AutoNumeric for all number inputs dynamically
$this->registerJs("
AutoNumeric.multiple('input[data-type=number]', {
    digitGroupSeparator: ',',
    decimalCharacter: '.',
    maximumValue: '99999999.99',
    minimumValue: '0',
    maximumFractionDigits: 2,
    unformatOnSubmit: true
});
");
?>