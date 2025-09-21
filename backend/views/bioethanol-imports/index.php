<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use backend\models\Company;
use backend\assets\DataTablesAsset;

DataTablesAsset::register($this);

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Bioethanol Import Application';
$this->params['breadcrumbs'][] = $this->title;

$statusLabels = [
    0 => 'Pending',
    1 => 'Approved',
    2 => 'Rejected',
];

// Register clean CSS
$this->registerCss("
    .bioethanol-import-index {
        padding: 1.5rem;
        background-color: #f8f9fa;
        min-height: 100vh;
    }
    
    .main-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }
    
    .card-header {
        background: linear-gradient(135deg, #495057, #343a40);
        color: white;
        padding: 1.5rem 2rem;
    }
    
    .card-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
    }
    
    .card-body {
        padding: 2rem;
    }
    
    .table-container {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #dee2e6;
    }
    
    .table {
        margin-bottom: 0;
        font-size: 0.9rem;
    }
    
    .table th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        padding: 0.875rem 0.75rem;
        border-bottom: 2px solid #dee2e6;
        font-size: 0.85rem;
    }
    
    .table td {
        padding: 0.875rem 0.75rem;
        vertical-align: middle;
        border-top: 1px solid #dee2e6;
    }
    
    .table tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    .status-pending {
        background-color: #fff3cd !important;
        color: #856404 !important;
        font-weight: 500;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
    }
    
    .status-approved {
        background-color: #d1ecf1 !important;
        color: #0c5460 !important;
        font-weight: 500;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
    }
    
    .status-rejected {
        background-color: #f8d7da !important;
        color: #721c24 !important;
        font-weight: 500;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
    }
    
    .btn {
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s ease;
        font-size: 0.875rem;
    }
    
    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }
    
    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
        transform: translateY(-1px);
    }
    
    .btn-sm {
        padding: 0.375rem 0.75rem;
        font-size: 0.8rem;
    }
    
    .form-control {
        border-radius: 6px;
        border: 1px solid #ced4da;
        font-size: 0.9rem;
    }
    
    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .pagination {
        justify-content: center;
        margin-top: 1.5rem;
    }
    
    .page-link {
        border-radius: 6px;
        margin: 0 2px;
        color: #495057;
        border: 1px solid #dee2e6;
    }
    
    .page-link:hover {
        color: #495057;
        background-color: #e9ecef;
        border-color: #dee2e6;
    }
    
    .page-item.active .page-link {
        background-color: #495057;
        border-color: #495057;
    }
    
    .summary {
        text-align: center;
        margin: 1rem 0;
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    .action-buttons {
        white-space: nowrap;
    }
    
    .action-buttons .btn {
        margin: 0 2px;
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .alert {
        border-radius: 8px;
        border: none;
        font-weight: 500;
    }
    
    .ref-number {
        font-family: 'Consolas', 'Monaco', monospace;
        background-color: #e9ecef;
        padding: 0.2rem 0.4rem;
        border-radius: 4px;
        font-size: 0.85rem;
    }
    
    .received-date {
        color: #28a745;
        font-weight: 500;
        font-size: 0.85rem;
    }
");
?>

<div class="bioethanol-import-index">
    <div class="main-card">
        <div class="card-header">
            <h3 class="card-title"><?= Html::encode($this->title) ?></h3>
        </div>

        <div class="card-body">
            <!-- Optional Search Form -->
            <!-- <?= $this->render('_search', ['model' => $searchModel]) ?> -->

            <div class="table-container">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'tableOptions' => [
                        'class' => 'table table-hover display dtr-inline',
                        'id' => 'bioethanol-import-table'
                    ],
                    'pager' => [
                        'options' => ['class' => 'pagination justify-content-center'],
                        'linkOptions' => ['class' => 'page-link'],
                        'linkContainerOptions' => ['class' => 'page-item'],
                    ],
                    'layout' => "{items}\n<div class='summary'>{summary}</div>\n{pager}",
                    'columns' => [
                        ['class' => 'yii\grid\SerialColumn'],

                        [
                            'attribute' => 'ref_num',
                            'format' => 'raw',
                            'value' => function ($model) {
                                return '<span class="ref-number">' . Html::encode($model->ref_num) . '</span>';
                            },
                            'contentOptions' => ['style' => 'text-align:left;'],
                            'headerOptions' => ['style' => 'text-align:center;'],
                        ],
                        
                        [
                            'attribute' => 'company_fkid',
                            'label' => 'Company Name',
                            'value' => function ($model) {
                                return $model->company ? $model->company->company_name : '(not set)';
                            },
                            'filter' => Html::activeDropDownList(
                                $searchModel,
                                'company_fkid',
                                ArrayHelper::map(Company::find()->all(), 'id', 'company_name'),
                                ['class' => 'form-control', 'prompt' => 'Select Company']
                            ),
                            'contentOptions' => ['style' => 'width:30%;'],
                            'headerOptions' => ['style' => 'width:30%; text-align:center;'],
                        ],
                        
                        [
                            'attribute' => 'quarter',
                            'format' => 'raw',
                            'contentOptions' => ['style' => 'text-align:center;'],
                            'headerOptions' => ['style' => 'text-align:center;'],
                        ],
                        
                        [
                            'attribute' => 'year',
                            'format' => 'raw',
                            'contentOptions' => ['style' => 'text-align:center;'],
                            'headerOptions' => ['style' => 'text-align:center;'],
                        ],
                        
                        [
                            'attribute' => 'date_received',
                            'format' => 'raw',
                            'value' => function ($model) {
                                return $model->date_received !== null
                                    ? '<span class="received-date">' . Yii::$app->formatter->asDatetime($model->date_received, 'php:Y-m-d H:i:s') . '</span>'
                                    : Html::button('Mark as Receive', [
                                        'class' => 'btn btn-success btn-sm volume-btn',
                                        'data-id' => $model->id,
                                    ]);
                            },
                            'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                            'headerOptions' => ['style' => 'text-align:center;'],
                        ],
                        
                        [
                            'attribute' => 'is_approve',
                            'value' => function ($model) use ($statusLabels) {
                                return $statusLabels[$model->is_approve] ?? 'Unknown';
                            },
                            'filter' => $statusLabels,
                            'contentOptions' => function ($model) {
                                $classes = [
                                    0 => 'status-pending',
                                    1 => 'status-approved',
                                    2 => 'status-rejected'
                                ];
                                $class = $classes[$model->is_approve] ?? '';
                                return ['class' => $class, 'style' => 'text-align:center; vertical-align:middle;'];
                            },
                            'headerOptions' => ['style' => 'text-align:center;'],
                        ],
                        
                        [
                            'class' => \yii\grid\ActionColumn::class,
                            'template' => '<div class="action-buttons">{view} {update}</div>',
                            'urlCreator' => function ($action, \backend\models\BioethanolImports $model) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            },
                            'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                            'headerOptions' => ['style' => 'text-align:center;'],
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>

<?php
$ajaxUrl = Url::to(['bioethanol-imports/receive-application']);
$script = <<<JS
$('.volume-btn').on('click', function() {
    var id = $(this).data('id');
    var button = $(this);
    if (confirm('Did you really receive the documents?')) {
        $.ajax({
            url: '{$ajaxUrl}',
            type: 'POST',
            data: {id: id},
            success: function(response) {
                button.replaceWith('<span class="received-date">' + response.date_received + '</span>');
            },
            error: function(jqXHR, textStatus, errorThrown) {
				console.error('AJAX Error:');
				console.error('Status:', textStatus);
				console.error('Error Thrown:', errorThrown);
				console.error('Response Text:', jqXHR.responseText);
				alert('Error occurred while processing your request. Check console for details.');
			}
        });
    }
});
JS;
$this->registerJs($script);
?>