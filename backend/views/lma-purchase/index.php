<?php

use backend\models\LmaPurchase;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use backend\models\Company;
use backend\assets\DataTablesAsset;
DataTablesAsset::register($this);

/** @var yii\web\View $this */
/** @var backend\models\LmaPurchaseSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'LMA Purchases';
$this->params['breadcrumbs'][] = $this->title;

$statusLabels = [
    0 => 'Rejected',
    9 => 'Pending',
    10 => 'Approved',
    20 => 'Amended',
    21 => 'Cancelled',
];
?>
<div class="lma-purchase-index">
   <div class="card card-primary shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title"> <?= Html::encode($this->title) ?> </h3>
        </div>
    
		 <div class="card-body">
            <!-- Optional Search Form -->
            <!-- <?= $this->render('_search', ['model' => $searchModel]) ?> -->

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => [
                    'class' => 'table table-bordered table-striped table-hover display dtr-inline',
                    'id' => 'amend-table'
                ],
                'pager' => [
                    'options' => ['class' => 'pagination justify-content-center'],
                    'linkOptions' => ['class' => 'page-link'],
                    'linkContainerOptions' => ['class' => 'page-item'],
                ],
                'layout' => "{items}\n{summary}\n{pager}",
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'ref_num',
                        'format' => 'raw',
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
                   /*  [
                        'attribute' => 'year',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:center;'],
                        'headerOptions' => ['style' => 'text-align:center;'],
                    ], */
                    [
                        'attribute' => 'date_received',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->date_received !== null
                                ? Yii::$app->formatter->asDatetime($model->date_received, 'php:Y-m-d H:i:s')
                                : Html::button('Docs Receive', [
                                    'class' => 'btn btn-success btn-sm volume-btn',
                                    'data-id' => $model->id,
                                ]);
                        },
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'headerOptions' => ['style' => 'text-align:center;'],
                    ],
                    [
							'attribute' => 'status',
							'format' => 'raw', // Allows rendering HTML like icons
							'value' => function ($model) {
								switch ($model->status) {
									case 0:
										return '<span class="badge" style="background-color:red; color:white;">
													<i class="fas fa-times-circle me-1"></i> Rejected
												</span>';
									case 9:
										return '<span class="badge" style="background-color:orange; color:white;">
													<i class="fas fa-hourglass-half me-1"></i> Pending
												</span>';
									case 10:
										return '<span class="badge" style="background-color:green; color:white;">
													<i class="fas fa-check-circle me-1"></i> Approved
												</span>';
									case 20:
										return '<span class="badge" style="background-color:#ffc107; color:black;">
													<i class="fas fa-edit me-1"></i> Amended
												</span>';
									case 21:
										return '<span class="badge" style="background-color:#6c757d; color:white;">
													<i class="fas fa-ban me-1"></i> Cancelled
												</span>';
									default:
										return '<span class="badge bg-secondary">Unknown</span>';
								}
							},
							'filter' => [
								0 => 'Rejected',
								9 => 'Pending',
								10 => 'Approved',
								20 => 'Amended',
								21 => 'Cancelled',
							],
							'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
							'headerOptions' => ['style' => 'text-align:center;'],
						],
                    /* [
                        'class' => \yii\grid\ActionColumn::class,
                        'template' => '{view} {amend}',
                        'urlCreator' => function ($action, \backend\models\LmaPurchase $model) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        },
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'headerOptions' => ['style' => 'text-align:center;'],
                    ], */
					
					[
						'class' => \yii\grid\ActionColumn::class,
						'template' => '{view} {update} {amend}',
						'buttons' => [
							'view' => function ($url, $model, $key) {
								return \yii\helpers\Html::a(
									'<i class="fas fa-eye"></i> View',
									['view', 'id' => $model->id],
									[
										'class' => 'btn btn-sm btn-primary',
										'title' => 'View Details',
										'data-toggle' => 'tooltip',
									]
								);
							},
							'update' => function ($url, $model, $key) {
								return \yii\helpers\Html::a(
									'<i class="fas fa-edit"></i> Update',
									['update', 'id' => $model->id],
									[
										'class' => 'btn btn-sm btn-success ms-1',
										'title' => 'Update Record',
										'data-toggle' => 'tooltip',
									]
								);
							},
							/* 'amend' => function ($url, $model, $key) {
								return \yii\helpers\Html::a(
									'<i class="fas fa-pencil-alt"></i> Amend',
									['amend', 'id' => $model->id],
									[
										'class' => 'btn btn-sm btn-warning ms-1',
										'title' => 'Amend Record',
										'data-toggle' => 'tooltip',
									]
								);
							}, */
						],
						'visibleButtons' => [
							'view' => fn($model) => true,
							'update' => fn($model) => $model->status == 9,
							'amend' => fn($model) => $model->status == 10,
						],
						'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
						'headerOptions'  => ['style' => 'text-align:center;'],
					],
                ],
            ]); ?>
        </div>
    </div>
</div>

<?php
$ajaxUrl = Url::to(['lma-purchase/receive-application']);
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
                button.replaceWith('<span>' + response.date_received + '</span>');
            },
            error: function() {
                alert('Error occurred while processing your request.');
            }
        });
    }
});
JS;
$this->registerJs($script);
?>

    </div>
</div>