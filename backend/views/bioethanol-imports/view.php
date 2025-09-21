<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var backend\models\BioethanolImport $model */

$this->title = 'Bioethanol Import Details';
$this->params['breadcrumbs'][] = ['label' => 'Bioethanol Imports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

// Status mapping
$statusLabels = [
    0 => ['label' => 'Pending', 'class' => 'status-pending'],
    1 => ['label' => 'Approved', 'class' => 'status-approved'],
    2 => ['label' => 'Rejected', 'class' => 'status-rejected'],
];

$currentStatus = $statusLabels[$model->is_approve] ?? ['label' => 'Unknown', 'class' => 'status-unknown'];

// Register clean CSS
$this->registerCss("
    .bioethanol-import-view {
        padding: 1.5rem;
        background-color: #f8f9fa;
        min-height: 100vh;
    }
    
    .view-container {
        max-width: 900px;
        margin: 0 auto;
    }
    
    .view-header {
        background: white;
        border-radius: 12px 12px 0 0;
        padding: 2rem;
        border: 1px solid #e9ecef;
        border-bottom: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
    }
    
    .view-title {
        font-size: 1.75rem;
        font-weight: 600;
        color: #495057;
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .ref-number {
        font-family: 'Consolas', 'Monaco', monospace;
        background-color: #e9ecef;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-size: 0.9rem;
        color: #495057;
    }
    
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.875rem;
        margin-left: auto;
    }
    
    .status-pending {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }
    
    .status-approved {
        background-color: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }
    
    .status-rejected {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .status-unknown {
        background-color: #e2e3e5;
        color: #383d41;
        border: 1px solid #d6d8db;
    }
    
    .action-buttons {
        margin-top: 1.5rem;
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .btn {
        padding: 0.625rem 1.25rem;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        text-decoration: none;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-primary {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
    }
    
    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004085;
        transform: translateY(-1px);
        color: white;
    }
    
    .btn-danger {
        background-color: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
        transform: translateY(-1px);
        color: white;
    }
    
    .btn-secondary {
        background-color: #6c757d;
        color: white;
        border-color: #6c757d;
    }
    
    .btn-secondary:hover {
        background-color: #545b62;
        border-color: #4e555b;
        transform: translateY(-1px);
        color: white;
    }
    
    .detail-card {
        background: white;
        border-radius: 0 0 12px 12px;
        border: 1px solid #e9ecef;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    }
    
    .detail-view table {
        width: 100%;
        margin: 0;
        font-size: 0.95rem;
    }
    
    .detail-view th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #dee2e6;
        width: 30%;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .detail-view td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f8f9fa;
        color: #495057;
        font-weight: 500;
    }
    
    .detail-view tr:last-child td,
    .detail-view tr:last-child th {
        border-bottom: none;
    }
    
    .detail-view tr:hover {
        background-color: #f8f9fa;
    }
    
    .file-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #007bff;
        text-decoration: none;
        padding: 0.375rem 0.75rem;
        background-color: #f8f9ff;
        border: 1px solid #007bff20;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .file-link:hover {
        background-color: #007bff;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }
    
    .date-value {
        font-family: 'Consolas', 'Monaco', monospace;
        background-color: #f8f9fa;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
    }
    
    .empty-value {
        color: #6c757d;
        font-style: italic;
        font-size: 0.875rem;
    }
    
    .company-name {
        font-weight: 600;
        color: #495057;
    }
    
    .volume-value {
        font-weight: 600;
        color: #28a745;
        font-size: 1.1rem;
    }
    
    @media (max-width: 768px) {
        .bioethanol-import-view {
            padding: 1rem;
        }
        
        .view-header {
            padding: 1.5rem;
        }
        
        .view-title {
            font-size: 1.5rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .status-badge {
            margin-left: 0;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn {
            justify-content: center;
        }
        
        .detail-view th,
        .detail-view td {
            padding: 0.75rem 1rem;
            display: block;
            width: 100%;
        }
        
        .detail-view th {
            border-bottom: none;
            background-color: #495057;
            color: white;
        }
        
        .detail-view td {
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 1rem;
        }
    }
");
?>

<div class="bioethanol-import-view">
    <div class="view-container">
        <div class="view-header">
            <h1 class="view-title">
                📋 Bioethanol Import Application
                <span class="ref-number"><?= Html::encode($model->ref_num ?: 'ID: ' . $model->id) ?></span>
                <span class="status-badge <?= $currentStatus['class'] ?>">
                    <?= $currentStatus['label'] ?>
                </span>
            </h1>
            
            <div class="action-buttons">
                <?= Html::a('← Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
                <?= Html::a('✏️ Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('🗑️ Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>

        <div class="detail-card">
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'detail-view'],
                'attributes' => [
                    [
                        'attribute' => 'id',
                        'label' => '🆔 Application ID',
                    ],
                    [
                        'attribute' => 'ref_num',
                        'label' => '📄 Reference Number',
                        'value' => function ($model) {
                            return $model->ref_num ?: '<span class="empty-value">Not assigned</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'company_fkid',
                        'label' => '🏢 Company',
                        'value' => function ($model) {
                            if ($model->company) {
                                return '<span class="company-name">' . Html::encode($model->company->company_name) . '</span>';
                            }
                            return '<span class="empty-value">Not assigned</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'year',
                        'label' => '🗓️ Year',
                        'value' => function ($model) {
                            return '<span style="font-weight: 600;">' . $model->year . '</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'quarter',
                        'label' => '📅 Quarter',
                        'value' => function ($model) {
                            return '<span style="font-weight: 600;">Q' . $model->quarter . '</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'import_volume',
                        'label' => '⛽ Bioethanol Import Volume',
                        'value' => function ($model) {
                            if ($model->import_volume) {
                                return '<span class="volume-value">' . number_format($model->import_volume, 2) . ' kL</span>';
                            }
                            return '<span class="empty-value">Not specified</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'upload_import',
                        'label' => '📎 Uploaded File',
                        'value' => function ($model) {
                            if ($model->upload_import) {
                                $filename = basename($model->upload_import);
                                $downloadUrl = Url::to(['download-file', 'id' => $model->id]);
                                return Html::a('📥 ' . $filename, $downloadUrl, [
                                    'class' => 'file-link',
                                    'target' => '_blank',
                                    'title' => 'Download file'
                                ]);
                            }
                            return '<span class="empty-value">No file uploaded</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'input_by_fkid',
                        'label' => '👤 Input By',
                        'value' => function ($model) {
                            if ($model->input_by_fkid) {
                                return Html::encode($model->user->fullname ?: $model->user->username);
                            }
                            return '<span class="empty-value">Unknown</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'date_of_filing',
                        'label' => '📝 Date of Filing',
                        'value' => function ($model) {
                            if ($model->date_of_filing) {
                                return '<span class="date-value">' . Yii::$app->formatter->asDatetime($model->date_of_filing, 'php:M d, Y H:i:s') . '</span>';
                            }
                            return '<span class="empty-value">Not filed</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'date_received',
                        'label' => '📥 Date Received',
                        'value' => function ($model) {
                            if ($model->date_received) {
                                return '<span class="date-value">' . Yii::$app->formatter->asDatetime($model->date_received, 'php:M d, Y H:i:s') . '</span>';
                            }
                            return '<span class="empty-value">Not received yet</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'date_edited',
                        'label' => '✏️ Last Edited',
                        'value' => function ($model) {
                            if ($model->date_edited) {
                                return '<span class="date-value">' . Yii::$app->formatter->asDatetime($model->date_edited, 'php:M d, Y H:i:s') . '</span>';
                            }
                            return '<span class="empty-value">Never edited</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'is_approve',
                        'label' => '✅ Approval Status',
                        'value' => function ($model) use ($currentStatus) {
                            return '<span class="status-badge ' . $currentStatus['class'] . '">' . $currentStatus['label'] . '</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'date_of_approval',
                        'label' => '✅ Date of Approval',
                        'value' => function ($model) {
                            if ($model->date_of_approval) {
                                return '<span class="date-value">' . Yii::$app->formatter->asDatetime($model->date_of_approval, 'php:M d, Y H:i:s') . '</span>';
                            }
                            return '<span class="empty-value">Not approved yet</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'date_of_rejection',
                        'label' => '❌ Date of Rejection',
                        'value' => function ($model) {
                            if ($model->date_of_rejection) {
                                return '<span class="date-value">' . Yii::$app->formatter->asDatetime($model->date_of_rejection, 'php:M d, Y H:i:s') . '</span>';
                            }
                            return '<span class="empty-value">Not rejected</span>';
                        },
                        'format' => 'raw',
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>