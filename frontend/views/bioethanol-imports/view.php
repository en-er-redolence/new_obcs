<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var frontend\models\BioethanolImports $model */

$this->title = 'Bioethanol Import #' . $model->ref_num;
$this->params['breadcrumbs'][] = ['label' => 'Bioethanol Imports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="bioethanol-imports-view">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-eye mr-2"></i>
                                <?= Html::encode($this->title) ?>
                            </h3>
                            <small class="d-block mt-1 opacity-75">
                                ID: <?= $model->id ?> | 
                                Status: 
                                <?php if ($model->is_approve == 1): ?>
                                    <span class="badge badge-success ml-1">
                                        <i class="fas fa-check mr-1"></i>Approved
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-warning ml-1">
                                        <i class="fas fa-clock mr-1"></i>Pending
                                    </span>
                                <?php endif; ?>
                            </small>
                        </div>
                        <div class="col-md-4 text-right">
                            <div class="btn-group" role="group">
                                <?php if ($model->is_approve == 0): // Only show for pending records ?>
                                    <?= Html::a(
                                        '<i class="fas fa-edit mr-1"></i>Update', 
                                        ['update', 'id' => $model->id], 
                                        ['class' => 'btn btn-warning btn-sm']
                                    ) ?>
                                    <?= Html::a(
                                        '<i class="fas fa-trash mr-1"></i>Delete', 
                                        ['delete', 'id' => $model->id], 
                                        [
                                            'class' => 'btn btn-danger btn-sm',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this bioethanol import record?',
                                                'method' => 'post',
                                            ],
                                        ]
                                    ) ?>
                                <?php endif; ?>
                                <?= Html::a(
                                    '<i class="fas fa-list mr-1"></i>Back to List', 
                                    ['index'], 
                                    ['class' => 'btn btn-secondary btn-sm']
                                ) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Information Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-info-circle mr-2"></i>
                        Import Details
                    </h4>
                </div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-striped table-bordered detail-view'],
                        'attributes' => [
                            [
                                'attribute' => 'ref_num',
                                'label' => 'Reference Number',
                                'value' => $model->ref_num ?: 'Not Set',
                                'contentOptions' => ['class' => 'font-weight-bold text-primary'],
                            ],
                            [
                                'attribute' => 'year',
                                'label' => 'Reporting Year',
                                'value' => $model->year,
                                'contentOptions' => ['class' => 'font-weight-semibold'],
                            ],
                            [
                                'attribute' => 'quarter',
                                'label' => 'Quarter',
                                'value' => 'Q' . $model->quarter . ' (' . $model->year . ')',
                                'contentOptions' => ['class' => 'font-weight-semibold'],
                            ],
                            [
                                'attribute' => 'company_fkid',
                                'label' => 'Company ID',
                                'value' => $model->company_fkid ?: 'Not specified',
                            ],
                            [
                                'attribute' => 'import_volume',
                                'label' => 'Import Volume',
                                'value' => $model->import_volume ? 
                                    number_format($model->import_volume, 2) . ' Liters' : 
                                    'Not specified',
                                'contentOptions' => ['class' => 'font-weight-bold text-success'],
                            ],
                            [
                                'attribute' => 'upload_import',
                                'label' => 'Supporting Document',
                                'format' => 'html',
                                'value' => function($model) {
                                    if ($model->upload_import) {
                                        return Html::a(
                                            '<i class="fas fa-download mr-1"></i>Download File',
                                            ['download', 'id' => $model->id],
                                            ['class' => 'btn btn-outline-primary btn-sm']
                                        );
                                    }
                                    return '<span class="text-muted">No file uploaded</span>';
                                },
                            ],
                            [
                                'attribute' => 'input_by_fkid',
                                'label' => 'Submitted By (User ID)',
                                'value' => $model->input_by_fkid ?: 'System',
                            ],
                            [
                                'attribute' => 'date_of_filing',
                                'label' => 'Date of Filing',
                                'value' => $model->date_of_filing ? 
                                    Yii::$app->formatter->asDateTime($model->date_of_filing, 'php:F j, Y g:i A') : 
                                    'Not filed',
                                'contentOptions' => ['class' => 'text-info'],
                            ],
                            [
                                'attribute' => 'date_received',
                                'label' => 'Date Received',
                                'value' => $model->date_received ? 
                                    Yii::$app->formatter->asDateTime($model->date_received, 'php:F j, Y g:i A') : 
                                    'Not received',
                                'contentOptions' => ['class' => 'text-info'],
                            ],
                            [
                                'attribute' => 'date_edited',
                                'label' => 'Last Modified',
                                'value' => $model->date_edited ? 
                                    Yii::$app->formatter->asRelativeTime($model->date_edited) . 
                                    ' (' . Yii::$app->formatter->asDateTime($model->date_edited, 'php:F j, Y g:i A') . ')' : 
                                    'Never modified',
                                'contentOptions' => ['class' => 'text-muted small'],
                            ],
                            [
                                'attribute' => 'is_approve',
                                'label' => 'Approval Status',
                                'format' => 'html',
                                'value' => function($model) {
                                    if ($model->is_approve == 1) {
                                        return '<span class="badge badge-success badge-lg">
                                                    <i class="fas fa-check-circle mr-1"></i>Approved
                                                </span>';
                                    } else {
                                        return '<span class="badge badge-warning badge-lg">
                                                    <i class="fas fa-hourglass-half mr-1"></i>Pending Review
                                                </span>';
                                    }
                                },
                            ],
                            [
                                'attribute' => 'date_of_approval',
                                'label' => 'Date of Approval',
                                'value' => $model->date_of_approval ? 
                                    Yii::$app->formatter->asDateTime($model->date_of_approval, 'php:F j, Y g:i A') : 
                                    'Not approved yet',
                                'contentOptions' => ['class' => $model->date_of_approval ? 'text-success' : 'text-muted'],
                            ],
                            [
                                'attribute' => 'date_of_rejection',
                                'label' => 'Date of Rejection',
                                'value' => $model->date_of_rejection ? 
                                    Yii::$app->formatter->asDateTime($model->date_of_rejection, 'php:F j, Y g:i A') : 
                                    'Not rejected',
                                'contentOptions' => ['class' => $model->date_of_rejection ? 'text-danger' : 'text-muted'],
                            ],
                            [
                                'attribute' => 'id',
                                'label' => 'System ID',
                                'value' => $model->id,
                                'contentOptions' => ['class' => 'text-muted small'],
                            ],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Information Section -->
    <?php if ($model->date_of_rejection || $model->upload_import): ?>
    <div class="row mt-4">
        <?php if ($model->date_of_rejection): ?>
        <div class="col-md-6">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-times-circle mr-2"></i>
                        Rejection Information
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-danger mb-0">
                        This import record was rejected on 
                        <strong><?= Yii::$app->formatter->asDateTime($model->date_of_rejection, 'php:F j, Y g:i A') ?></strong>
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
       
    </div>
    <?php endif; ?>
</div>

<style>
/* Custom styles for enhanced detail view */
.bioethanol-imports-view .card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border: none;
    margin-bottom: 1rem;
}

.bioethanol-imports-view .detail-view th {
    background-color: #f8f9fa;
    width: 25%;
    font-weight: 600;
    vertical-align: middle;
    border-right: 2px solid #dee2e6;
}

.bioethanol-imports-view .detail-view td {
    vertical-align: middle;
    padding: 12px 15px;
}

.bioethanol-imports-view .badge-lg {
    font-size: 0.9em;
    padding: 0.5em 1em;
}

.bioethanol-imports-view .opacity-75 {
    opacity: 0.75;
}

.bioethanol-imports-view .font-weight-semibold {
    font-weight: 600;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .bioethanol-imports-view .btn-group {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    
    .bioethanol-imports-view .btn-group .btn {
        margin: 2px 0;
        border-radius: 0.25rem !important;
    }
    
    .bioethanol-imports-view .detail-view th {
        width: 35%;
    }
}

/* Print styles */
@media print {
    .bioethanol-imports-view .btn,
    .bioethanol-imports-view .card-header .btn-group {
        display: none !important;
    }
}
</style>