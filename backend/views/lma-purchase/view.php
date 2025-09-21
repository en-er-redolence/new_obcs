<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
/** @var yii\web\View $this */
/** @var backend\models\LmaPurchase $model */
$this->title = $model->ref_num;
$this->params['breadcrumbs'][] = ['label' => 'Lma Purchases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

// Prepare download button logic
$filename = basename($model->upload_lma_purchase ?? '');
$downloadUrl = Url::to(['lma-purchase/download-authorization', 'filename' => $filename]);
$fullFilePath = Yii::getAlias('@common/uploads/lma/' . $filename);
$downloadButton = (!empty($filename) && file_exists($fullFilePath))
    ? Html::a('<i class="fa fa-download me-2"></i>Download Authorization', $downloadUrl, [
        'class' => 'btn btn-success btn-sm',
        'target' => '_blank',
        'data-pjax' => 0,
      ])
    : '<span class="badge bg-light text-muted">No file available</span>';
?>

<div class="lma-purchase-view">
    <!-- Header Section with Gradient -->
    <div class="bg-gradient-primary text-white rounded-lg p-4 mb-4 shadow">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="h3 mb-2 fw-bold">
                    <i class="fas fa-file-invoice-dollar me-2"></i>
                    LMA Purchase Record
                </h1>
                <p class="mb-0 opacity-75">
                    <i class="fas fa-hashtag me-1"></i>
                    ID: <?= Html::encode($this->title) ?>
                </p>
            </div>
            <div class="col-md-4 text-end">
                <?php 
                $approvalBadge = '';
                switch($model->is_approve) {
                    case 1:
                        $approvalBadge = '<span class="badge bg-success fs-6 px-3 py-2"><i class="fas fa-check-circle me-1"></i>Approved</span>';
                        break;
                    case 0:
                        $approvalBadge = '<span class="badge bg-warning text-dark fs-6 px-3 py-2"><i class="fas fa-clock me-1"></i>Pending</span>';
                        break;
                    default:
                        $approvalBadge = '<span class="badge bg-danger fs-6 px-3 py-2"><i class="fas fa-times-circle me-1"></i>Rejected</span>';
                }
                echo $approvalBadge;
                ?>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body bg-light">
            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('<i class="fas fa-edit me-2"></i>Amend Record', ['amend', 'id' => $model->id], [
                    'class' => 'btn btn-primary btn-lg shadow-sm'
                ]) ?>
                <?= Html::a('<i class="fas fa-list me-2"></i>View All Records', ['index'], [
                    'class' => 'btn btn-outline-secondary btn-lg shadow-sm'
                ]) ?>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="row g-4">
        <!-- Left Column - Primary Information -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="fas fa-info-circle me-2"></i>
                        Purchase Details
                    </h5>
                </div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-hover mb-0'],
                        'template' => '<tr class="border-bottom"><th class="bg-light text-secondary fw-semibold py-3 ps-3" style="width: 35%; border-right: 1px solid #dee2e6;">{label}</th><td class="py-3 px-3">{value}</td></tr>',
                        'attributes' => [
                            [
                                'attribute' => 'id',
                                'label' => 'Record ID',
                                'format' => 'raw',
                                'value' => '<span class="badge bg-secondary fs-6">#' . $model->id . '</span>'
                            ],
                            [
                                'attribute' => 'year',
                                'label' => 'Reporting Year',
                                'format' => 'raw',
                                'value' => '<span class="fw-bold text-primary fs-5">' . $model->year . '</span>'
                            ],
                            [
                                'attribute' => 'quarter',
                                'label' => 'Quarter Period',
                                'format' => 'raw',
                                'value' => '<span class="badge bg-info text-dark">Q' . $model->quarter . ' ' . $model->year . '</span>'
                            ],
                            [
                                'attribute' => 'company_fkid',
                                'label' => 'Company ID',
                                'format' => 'raw',
                                'value' => '<code class="bg-light px-2 py-1 rounded text-dark">' . $model->company_fkid . '</code>'
                            ],
                            [
                                'attribute' => 'lma_purchase_volume',
                                'label' => 'Purchase Volume',
                                'format' => 'raw',
                                'value' => '<span class="h4 text-success fw-bold mb-0">' . number_format($model->lma_purchase_volume, 2) . '</span> <small class="text-muted">units</small>'
                            ],
                            [
                                'label' => 'Authorization File',
                                'format' => 'raw',
                                'value' => $downloadButton,
                            ],
                            [
                                'attribute' => 'ref_num',
                                'label' => 'Reference Number',
                                'format' => 'raw',
                                'value' => $model->ref_num ? '<span class="font-monospace fw-bold text-dark">' . $model->ref_num . '</span>' : '<em class="text-muted">Not assigned</em>'
                            ],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>

        <!-- Right Column - Timeline & System Info -->
        <div class="col-xl-4">
            <!-- Timeline Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 text-success">
                        <i class="fas fa-timeline me-2"></i>
                        Process Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <?php if ($model->date_received): ?>
                        <div class="timeline-item d-flex mb-3">
                            <div class="timeline-marker bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; flex-shrink: 0;">
                                <i class="fas fa-inbox fa-xs"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-dark">Document Received</h6>
                                <small class="text-muted"><?= date('F j, Y', strtotime($model->date_received)) ?></small>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($model->date_of_filing): ?>
                        <div class="timeline-item d-flex mb-3">
                            <div class="timeline-marker bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; flex-shrink: 0;">
                                <i class="fas fa-file-upload fa-xs"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-dark">Filed for Review</h6>
                                <small class="text-muted"><?= date('F j, Y', strtotime($model->date_of_filing)) ?></small>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($model->date_of_approval): ?>
                        <div class="timeline-item d-flex mb-3">
                            <div class="timeline-marker bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; flex-shrink: 0;">
                                <i class="fas fa-check fa-xs"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-success">Approved</h6>
                                <small class="text-muted"><?= date('F j, Y', strtotime($model->date_of_approval)) ?></small>
                            </div>
                        </div>
                        <?php elseif ($model->date_of_rejection): ?>
                        <div class="timeline-item d-flex mb-3">
                            <div class="timeline-marker bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; flex-shrink: 0;">
                                <i class="fas fa-times fa-xs"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-danger">Rejected</h6>
                                <small class="text-muted"><?= date('F j, Y', strtotime($model->date_of_rejection)) ?></small>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!$model->date_of_approval && !$model->date_of_rejection): ?>
                        <div class="timeline-item d-flex mb-3">
                            <div class="timeline-marker bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; flex-shrink: 0;">
                                <i class="fas fa-hourglass-half fa-xs"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-warning">Awaiting Decision</h6>
                                <small class="text-muted">Review in progress</small>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- System Information Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 text-secondary">
                        <i class="fas fa-cog me-2"></i>
                        System Information
                    </h5>
                </div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-borderless mb-0'],
                        'template' => '<tr><td class="fw-semibold text-secondary ps-0 pb-3" style="width: 40%;">{label}</td><td class="text-dark pb-3">{value}</td></tr>',
                        'attributes' => [
                            [
                                'attribute' => 'input_by_fkid',
                                'label' => 'Entered By',
                                'format' => 'raw',
                                'value' => '<span class="badge bg-light text-dark border">User #' . $model->input_by_fkid . '</span>'
                            ],
                            [
                                'attribute' => 'date_edited',
                                'label' => 'Last Modified',
                                'format' => 'raw',
                                'value' => $model->date_edited ? 
                                    '<time class="text-muted" datetime="' . $model->date_edited . '">' . 
                                    date('M j, Y \a\t g:i A', strtotime($model->date_edited)) . 
                                    '</time>' : 
                                    '<em class="text-muted">Never modified</em>'
                            ],
                            [
                                'attribute' => 'is_approve',
                                'label' => 'Current Status',
                                'format' => 'raw',
                                'value' => $approvalBadge
                            ],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.rounded-lg {
    border-radius: 1rem;
}

.card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.btn {
    transition: all 0.2s ease-in-out;
    font-weight: 500;
}

.btn:hover {
    transform: translateY(-1px);
}

.timeline-item {
    position: relative;
}

.timeline-item:not(:last-child) .timeline-marker::after {
    content: '';
    position: absolute;
    top: 32px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 20px;
    background: linear-gradient(to bottom, #dee2e6, transparent);
}

.table-hover tbody tr:hover {
    background-color: rgba(0,123,255,0.05);
    transition: background-color 0.2s ease-in-out;
}

code {
    font-size: 0.875em;
}

.badge {
    font-weight: 500;
}

.shadow-sm {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
}

.font-monospace {
    font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
}
</style>