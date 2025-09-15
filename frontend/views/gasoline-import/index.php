<?php
use frontend\models\GasolineImport;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
/** @var yii\web\View $this */
/** @var frontend\models\GasolineImportSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = 'Gasoline Imports';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="gasoline-import-index">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-gas-pump mr-2"></i>
                        <?= Html::encode($this->title) ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Grid Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                    
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'tableOptions' => [
                            'class' => 'table table-bordered table-striped table-hover display nowrap',
                            'id' => 'gasoline-imports-table',
                            'style' => 'width: 100%;'
                        ],
                        'pager' => [
                            'options' => ['class' => 'pagination justify-content-center mb-0'],
                            'linkOptions' => ['class' => 'page-link'],
                            'linkContainerOptions' => ['class' => 'page-item'],
                            'activePageCssClass' => 'active',
                            'disabledPageCssClass' => 'disabled',
                        ],
                        'layout' => "<div class='table-responsive'>{items}</div>\n<div class='row mt-3'><div class='col-sm-12 col-md-5'><div class='dataTables_info'>{summary}</div></div><div class='col-sm-12 col-md-7'><div class='dataTables_paginate'>{pager}</div></div></div>",
                        'columns' => [
                            [
                                'class' => 'yii\grid\SerialColumn',
                                'header' => '#',
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; width: 50px;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center; width: 50px;'
                                ],
                            ],
                            [
                                'attribute' => 'ref_num',
                                'label' => 'Reference Number',
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; font-weight: 500;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center;'
                                ],
                            ],
                            [
                                'attribute' => 'year',
                                'label' => 'Year',
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; width: 80px;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center; width: 80px;'
                                ],
                            ],
                            [
                                'attribute' => 'quarter',
                                'label' => 'Quarter',
                                'value' => function($model) {
                                    return 'Q' . $model->quarter;
                                },
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; width: 80px;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center; width: 80px;'
                                ],
                            ],
                            [
                                'attribute' => 'gasoline_volume',
                                'label' => 'Gasoline Volume',
                                'value' => function($model) {
                                    return number_format($model->gasoline_volume, 2) . ' kL';
                                },
                                'contentOptions' => [
                                    'style' => 'text-align: right; vertical-align: middle; font-family: monospace;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center;'
                                ],
                            ],
                            [
                                'attribute' => 'date_received',
                                'label' => 'Date Received',
                                'value' => function($model) {
                                    return $model->date_received ? 
                                        Yii::$app->formatter->asDate($model->date_received, 'php:M d, Y') : 
                                        '-';
                                },
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center;'
                                ],
                            ],
                            [
                                'attribute' => 'is_approve',
                                'label' => 'Status',
                                'format' => 'html',
                                'value' => function ($model) {
                                    if ($model->is_approve == 1) {
                                        return '<span class="badge badge-success"><i class="fas fa-check mr-1"></i>Approved</span>';
                                    } else {
                                        return '<span class="badge badge-warning"><i class="fas fa-clock mr-1"></i>Pending</span>';
                                    }
                                },
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; width: 120px;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center; width: 120px;'
                                ],
                            ],
                            [
                                'class' => 'yii\grid\ActionColumn',
                                'header' => 'Actions',
                                'template' => '<div class="btn-group btn-group-sm" role="group">{view} {update} {delete}</div>',
                                'buttons' => [
                                    'view' => function ($url, $model, $key) {
                                        return Html::a(
                                            '<i class="fas fa-eye"></i>',
                                            $url,
                                            [
                                                'class' => 'btn btn-info btn-sm',
                                                'title' => 'View Details',
                                                'data-toggle' => 'tooltip',
                                                'data-placement' => 'top'
                                            ]
                                        );
                                    },
                                    'update' => function ($url, $model, $key) {
                                        return Html::a(
                                            '<i class="fas fa-edit"></i>',
                                            $url,
                                            [
                                                'class' => 'btn btn-warning btn-sm',
                                                'title' => 'Edit Record',
                                                'data-toggle' => 'tooltip',
                                                'data-placement' => 'top'
                                            ]
                                        );
                                    },
                                    'delete' => function ($url, $model, $key) {
                                        return Html::a(
                                            '<i class="fas fa-trash"></i>',
                                            $url,
                                            [
                                                'class' => 'btn btn-danger btn-sm',
                                                'title' => 'Delete Record',
                                                'data-toggle' => 'tooltip',
                                                'data-placement' => 'top',
                                                'data-confirm' => 'Are you sure you want to delete this item?',
                                                'data-method' => 'post'
                                            ]
                                        );
                                    },
                                ],
                                'visibleButtons' => [
                                    'update' => function ($model) {
                                        return $model->is_approve == 0; // Only show for pending records
                                    },
                                    'delete' => function ($model) {
                                        return $model->is_approve == 0; // Only show for pending records
                                    },
                                ],
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; width: 120px;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center; width: 120px;'
                                ],
                            ],
                        ],
                    ]); ?>
                    
                    <p align="right" class="mt-3">
                        <?= Html::a('Add Gasoline Import', ['create'], ['class' => 'btn btn-success']) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom styles for enhanced appearance */
.gasoline-import-index .card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border: none;
}

.gasoline-import-index .table thead th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
}

.gasoline-import-index .table tbody tr:hover {
    background-color: rgba(0,123,255,.075);
}

.gasoline-import-index .btn-group .btn {
    margin: 0 1px;
}

.gasoline-import-index .badge {
    font-size: 0.875em;
    padding: 0.375em 0.75em;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .gasoline-import-index .btn-group {
        display: flex;
        flex-direction: column;
    }
    
    .gasoline-import-index .btn-group .btn {
        margin: 1px 0;
        border-radius: 0.25rem !important;
    }
}
</style>