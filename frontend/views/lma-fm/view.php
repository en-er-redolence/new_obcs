<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var frontend\models\LmaFm $model */

$this->title = 'LMA FM #' . $model->ref_num;
$this->params['breadcrumbs'][] = ['label' => 'LMA FM', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="lma-fm-view">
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
                                                'confirm' => 'Are you sure you want to delete this LMA FM record?',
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

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-info-circle mr-2"></i>
                        LMA FM Details
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered detail-view">
                        <tbody>
                            <tr>
                                <th width="25%">Reference Number</th>
                                <td class="font-weight-bold text-primary"><?= Html::encode($model->ref_num ?: 'Not Set') ?></td>
                            </tr>
                            <tr>
                                <th>Reporting Year</th>
                                <td class="font-weight-semibold"><?= Html::encode($model->year) ?></td>
                            </tr>
                            <tr>
                                <th>Quarter</th>
                                <td class="font-weight-semibold">Q<?= Html::encode($model->quarter) ?> (<?= Html::encode($model->year) ?>)</td>
                            </tr>
                            <tr>
                                <th>Company ID</th>
                                <td><?= Html::encode($model->company_fkid ?: 'Not specified') ?></td>
                            </tr>
                            <tr>
                                <th>LMA FM Volume</th>
                                <td class="font-weight-bold text-success">
                                    <?= $model->lma_fm_volume ? Html::encode($model->lma_fm_volume) : 'Not specified' ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Authorization File</th>
                                <td>
                                    <?php
                                    $filename = basename($model->upload_lma_fm);
                                    $fullFilePath = Yii::getAlias('@common/uploads/lma-fm/' . $filename);

                                    if (!empty($filename) && file_exists($fullFilePath)) {
                                        $downloadUrl = Url::to(['lma-fm/download-fm', 'filename' => $filename]);
                                        echo Html::a(
                                            '<i class="fas fa-download mr-1"></i> Download File',
                                            $downloadUrl,
                                            ['class' => 'btn btn-outline-primary btn-sm', 'target' => '_blank', 'data-pjax' => 0]
                                        );
                                    } else {
                                        echo '<span class="text-muted">No file uploaded</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Date of Filing</th>
                                <td class="text-info">
                                    <?= $model->date_of_filing ? Yii::$app->formatter->asDateTime($model->date_of_filing, 'php:F j, Y g:i A') : 'Not filed' ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Date Received</th>
                                <td class="text-info">
                                    <?= $model->date_received ? Yii::$app->formatter->asDateTime($model->date_received, 'php:F j, Y g:i A') : 'Not received' ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Last Modified</th>
                                <td class="text-muted small">
                                    <?= $model->date_edited ? 
                                        Yii::$app->formatter->asRelativeTime($model->date_edited) . ' (' . Yii::$app->formatter->asDateTime($model->date_edited, 'php:F j, Y g:i A') . ')' : 
                                        'Never modified' ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Approval Status</th>
                                <td>
                                    <?php if ($model->is_approve == 1): ?>
                                        <span class="badge badge-success badge-lg">
                                            <i class="fas fa-check-circle mr-1"></i>Approved
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-warning badge-lg">
                                            <i class="fas fa-hourglass-half mr-1"></i>Pending Review
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Date of Approval</th>
                                <td class="<?= $model->date_of_approval ? 'text-success' : 'text-muted' ?>">
                                    <?= $model->date_of_approval ? Yii::$app->formatter->asDateTime($model->date_of_approval, 'php:F j, Y g:i A') : 'Not approved yet' ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Date of Rejection</th>
                                <td class="<?= $model->date_of_rejection ? 'text-danger' : 'text-muted' ?>">
                                    <?= $model->date_of_rejection ? Yii::$app->formatter->asDateTime($model->date_of_rejection, 'php:F j, Y g:i A') : 'Not rejected' ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom styles for enhanced detail view, matching the new design */
.lma-fm-view .card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border: none;
    margin-bottom: 1rem;
}

.lma-fm-view .detail-view th {
    background-color: #f8f9fa;
    width: 25%;
    font-weight: 600;
    vertical-align: middle;
    border-right: 2px solid #dee2e6;
}

.lma-fm-view .detail-view td {
    vertical-align: middle;
    padding: 12px 15px;
}

.lma-fm-view .badge-lg {
    font-size: 0.9em;
    padding: 0.5em 1em;
}

.lma-fm-view .opacity-75 {
    opacity: 0.75;
}

.lma-fm-view .font-weight-semibold {
    font-weight: 600;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .lma-fm-view .btn-group {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    
    .lma-fm-view .btn-group .btn {
        margin: 2px 0;
        border-radius: 0.25rem !important;
    }
    
    .lma-fm-view .detail-view th {
        width: 35%;
    }
}

/* Print styles */
@media print {
    .lma-fm-view .btn,
    .lma-fm-view .card-header .btn-group {
        display: none !important;
    }
}
</style>