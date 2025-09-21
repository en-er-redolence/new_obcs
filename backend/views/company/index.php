<?php

use backend\models\Company;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use backend\models\ClientType;
use yii\web\JsExpression;
/** @var yii\web\View $this */
/** @var backend\models\CompanySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Companies';
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
/* Modernized Design from User Management Page */
.companies-container {
    padding: 2.5rem 2rem;
    background-color: #f4f6f9;
}

.dashboard-card {
    background-color: #fff;
    border: none;
    border-radius: 1rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.dashboard-header {
    padding: 1.5rem 2rem;
    background-color: #fff;
    border-bottom: 1px solid #e9ecef;
    border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dashboard-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #343a40;
}

.table-modern {
    width: 100%;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0 10px;
}

.table-modern thead th {
    background-color: #f8f9fa;
    color: #6c757d;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    border-top: none;
    padding: 1rem 1.5rem;
    border-bottom: 2px solid #e9ecef;
}

.table-modern tbody tr {
    background-color: #fff;
    border: none;
    transition: box-shadow 0.2s ease-in-out;
}

.table-modern tbody tr:hover {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.table-modern tbody td {
    border-top: 1px solid #e9ecef;
    padding: 1rem 1.5rem;
    vertical-align: middle;
}

.btn-modern {
    border-radius: 0.5rem;
    font-weight: 600;
}
.btn-group a {
	display: inline-block;   /* Make buttons display in a row */
	margin-right: 5px;       /* Add space between buttons */
}
</style>

<div class="companies-container">
    <div class="dashboard-card">
        <div class="dashboard-header">
            <h3 class="dashboard-title">
                <i class="fas fa-building me-2"></i>
                <?= Html::encode($this->title) ?> List
            </h3>
            <p>
                <?= Html::a('<i class="fas fa-plus-circle me-1"></i> Add Company', ['create'], ['class' => 'btn btn-primary btn-modern']) ?>
            </p>
        </div>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-hover table-modern'],
            'pager' => [
                'options' => ['class' => 'pagination justify-content-center'],
                'linkOptions' => ['class' => 'page-link'],
                'linkContainerOptions' => ['class' => 'page-item'],
            ],
            'layout' => "<div class='table-responsive'>{items}</div>\n<div class='d-flex justify-content-between align-items-center mt-3'><div class='dataTables_info'>{summary}</div><div class='dataTables_paginate'>{pager}</div></div>",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn',
                    'header' => '#',
                    'headerOptions' => ['class' => 'text-center'],
                    'contentOptions' => ['class' => 'text-center align-middle', 'style' => 'width: 50px;'],
                ],
                'company_code',
                'company_name',
				[
					'attribute' => 'client_type_fkid',
					'label' => 'Client Type',
					'format' => 'html',
					'value' => function ($model) {
						if (is_object($model->assignedClientType)) {
							return '<span class="badge badge-info badge-lg">' .
								   '<i class="fas fa-building mr-1"></i>' .
								   Html::encode($model->assignedClientType->client_type_name) .
								   '</span>';
						}
						return '<span class="badge badge-secondary">Not Assigned</span>';
					},
					'filter' => Html::activeDropDownList(
						$searchModel,
						'client_type_fkid',
						ArrayHelper::map(ClientType::find()->orderBy('client_type_name')->all(), 'id', 'client_type_name'),
						[
							'class' => 'form-control',
							'prompt' => 'All Type'
						]
					),
					'contentOptions' => [
						'style' => 'vertical-align: middle; text-align: center; width: 25%;'
					],
					'headerOptions' => [
						'style' => 'text-align: center; width: 25%;'
					],
				],
				[
					'attribute' => 'expiration_date',
					'label' => 'Expiration Date',
					'value' => function ($model) {
						return Yii::$app->formatter->asDate($model->expiration_date);
					},
				],
				[
					'class' => 'yii\grid\ActionColumn',
					'template' => '{update-expiration}', // Custom button for updating expiration
					'buttons' => [
						'update-expiration' => function ($url, $model, $key) {
							// Add +1 year button and subtract button
							return Html::tag('div', 
								Html::a('+', '#', [
									'class' => 'btn btn-success add-expiration',
									'data-id' => $model->id,
									'data-action' => 'add',
									'style' => 'margin-right: 5px;', // Add space between buttons
								]) . ' ' .
								Html::a('-', '#', [
									'class' => 'btn btn-danger subtract-expiration',
									'data-id' => $model->id,
									'data-action' => 'subtract',
								]),
								['class' => 'btn-group'] // Wrap in a container
							);
						},
					],
				],
                /* [
                    'attribute' => 'client_type_fkid',
                    'label' => 'Client Type',
                    'value' => function ($model) {
                        if ($model->client_type_fkid === 1) {
                            return 'Importer';
                        } elseif ($model->client_type_fkid === 2) {
                            return 'Refiner';
                        } else {
                            return 'Not set';
                        }
                    },
                    'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                    'headerOptions' => ['style' => 'text-align:center;'],
                ], */
                [
                    'class' => ActionColumn::className(),
                    'header' => 'Actions',
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => function ($url, $model, $key) {
                            return Html::a('<i class="fas fa-eye"></i>', $url, [
                                'title' => 'View',
                                'class' => 'btn btn-outline-info btn-sm',
                            ]);
                        },
                        'update' => function ($url, $model, $key) {
                            return Html::a('<i class="fas fa-edit"></i>', $url, [
                                'title' => 'Update',
                                'class' => 'btn btn-outline-primary btn-sm',
                            ]);
                        },
                        'delete' => function ($url, $model, $key) {
                            return Html::a('<i class="fas fa-trash-alt"></i>', $url, [
                                'title' => 'Delete',
                                'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                                'data-method' => 'post',
                                'class' => 'btn btn-outline-danger btn-sm',
                            ]);
                        },
                    ],
                    'contentOptions' => ['style' => 'text-align:center; vertical-align:middle; width: 120px;'],
                    'headerOptions' => ['style' => 'text-align:center; width: 120px;'],
                ],
            ],
        ]); ?>
    </div>
</div>

<?php
// Register AJAX script for the Expiration Date adjustment
$this->registerJs(new JsExpression('
    $(".add-expiration, .subtract-expiration").click(function (e) {
        e.preventDefault();
        
        var action = $(this).data("action");
        var companyId = $(this).data("id");

        $.ajax({
            url: "' . Url::to(["company/update-expiration"]) . '",
            method: "POST",
            data: {
                id: companyId,
                action: action
            },
            success: function(response) {
                if (response.status === "success") {
                    // Update the expiration date for this company in the table
                    var newExpirationDate = response.newExpirationDate;
                    $("#expiration-date-" + companyId).text(newExpirationDate); // Update specific row
                } else {
                    // Display the error message from server
                    alert("Error: " + response.message); 
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                // Display error details when AJAX request fails
                alert("AJAX request failed: " + textStatus + " - " + errorThrown);
            }
        });
    });
'));
?>