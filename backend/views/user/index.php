<?php

use backend\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use backend\models\Company;

/** @var yii\web\View $this */
/** @var backend\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'User Management';
$this->params['breadcrumbs'][] = $this->title;
$username = Yii::$app->user->identity->username;
$isAdmin = ($username === 'admin');

// Fetch all available roles from RBAC
$roles = Yii::$app->authManager->getRoles();
$roleItems = ArrayHelper::map($roles, 'name', 'name'); // Creates [ 'roleName' => 'roleName' ]
?>

<div class="user-index">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-users mr-2"></i>
                                <?= Html::encode($this->title) ?>
                            </h3>
                            <small class="d-block mt-1 opacity-75">
                                Manage system users and their company assignments
                            </small>
                        </div>
                        <div class="col-md-6 text-right">
                            <div class="btn-group" role="group">
                                <?= Html::a(
                                    '<i class="fas fa-file-export mr-1"></i>Export CSV',
                                    ['export-csv'],
                                    [
                                        'class' => 'btn btn-success btn-sm',
                                        'title' => 'Export user data to CSV',
                                        'data-toggle' => 'tooltip'
                                    ]
                                ) ?>
                                <?php if ($isAdmin): ?>
                                    <?= Html::a(
                                        '<i class="fas fa-user-plus mr-1"></i>Create Admin User', 
                                        ['create'], 
                                        [
                                            'class' => 'btn btn-warning btn-sm',
                                            'title' => 'Create new admin user',
                                            'data-toggle' => 'tooltip'
                                        ]
                                    ) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h4><?= $dataProvider->getTotalCount() ?></h4>
                    <p class="mb-0">Total Users</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-user-check fa-2x mb-2"></i>
                    <h4><?= User::find()->where(['status' => 10])->count() ?></h4>
                    <p class="mb-0">Active Users</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-building fa-2x mb-2"></i>
                    <h4><?= Company::find()->count() ?></h4>
                    <p class="mb-0">Companies</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-user-cog fa-2x mb-2"></i>
                    <h4><?= User::find()->where(['like', 'username', 'admin'])->count() ?></h4>
                    <p class="mb-0">Admin Users</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Grid Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-table mr-2"></i>
                        User Directory
                    </h4>
                </div>
                <div class="card-body">
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'tableOptions' => [
                            'class' => 'table table-bordered table-striped table-hover display nowrap',
                            'id' => 'users-table',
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
                            /* [
                                'attribute' => 'username',
                                'label' => 'Username',
                                'format' => 'html',
                                'value' => function($model) {
                                    $icon = ($model->username === 'admin') ? 
                                        '<i class="fas fa-user-shield text-danger mr-1"></i>' : 
                                        '<i class="fas fa-user text-primary mr-1"></i>';
                                    return $icon . Html::encode($model->username);
                                },
                                'contentOptions' => [
                                    'style' => 'vertical-align: middle; font-weight: 500;'
                                ],
                            ], */
                            [
                                'attribute' => 'fullname',
                                'label' => 'Full Name',
                                'value' => function($model) {
                                    return $model->fullname ?: 'Not provided';
                                },
                                'contentOptions' => [
                                    'style' => 'vertical-align: middle;'
                                ],
                            ],
                            /* [
                                'attribute' => 'email',
                                'label' => 'Email Address',
                                'format' => 'html',
                                'value' => function($model) {
                                    if ($model->email) {
                                        return '<i class="fas fa-envelope text-info mr-1"></i>' . 
                                               Html::mailto($model->email, $model->email);
                                    }
                                    return '<span class="text-muted">No email provided</span>';
                                },
                                'contentOptions' => [
                                    'style' => 'vertical-align: middle;'
                                ],
                            ], */
                            [
                                'attribute' => 'company_assignment_fkid',
                                'label' => 'Assigned Company',
                                'format' => 'html',
                                'value' => function ($model) {
                                    if (is_object($model->assignedCompany)) {
                                        return '<span class="badge badge-info badge-lg">' .
                                               '<i class="fas fa-building mr-1"></i>' .
                                               Html::encode($model->assignedCompany->company_name) .
                                               '</span>';
                                    }
                                    return '<span class="badge badge-secondary">No Company Assigned</span>';
                                },
                                'filter' => Html::activeDropDownList(
                                    $searchModel,
                                    'company_assignment_fkid',
                                    ArrayHelper::map(Company::find()->orderBy('company_name')->all(), 'id', 'company_name'),
                                    [
                                        'class' => 'form-control',
                                        'prompt' => 'All Companies'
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
								'attribute' => 'role',
								'label' => 'Role',
								'value' => function($model) {
									return implode(', ', array_keys(Yii::$app->authManager->getRolesByUser($model->id)));
								},
								'filter' => Html::activeDropDownList(
									$searchModel,
									'role',
									$roleItems,
									['class' => 'form-control', 'prompt' => 'All']
								),
							],
                            [
                                'attribute' => 'status',
                                'label' => 'Status',
                                'format' => 'html',
                                'value' => function($model) {
                                    if ($model->status == 10) {
                                        return '<span class="badge badge-success">
                                                    <i class="fas fa-check-circle mr-1"></i>Active
                                                </span>';
                                    } 
									else if ($model->status == 0) {
                                        return '<span class="badge badge-danger">
                                                    <i class="fas fa-ban mr-1"></i>Rejected
                                                </span>';
									}
									else {
                                        return '<span class="badge badge-danger">
                                                    <i class="fas fa-times-circle mr-1"></i>Inactive
                                                </span>';
                                    }
                                },
                                'filter' => Html::activeDropDownList(
                                    $searchModel,
                                    'status',
                                    [10 => 'Active', 9 => 'Inactive', 0=>'Rejected'],
                                    ['class' => 'form-control', 'prompt' => 'All Status']
                                ),
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; width: 100px;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center; width: 100px;'
                                ],
                            ],
                            /* [
                                'attribute' => 'created_at',
                                'label' => 'Joined',
                                'value' => function($model) {
                                    return $model->created_at ? 
                                        Yii::$app->formatter->asRelativeTime($model->created_at) : 
                                        'Unknown';
                                },
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; width: 120px;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center; width: 120px;'
                                ],
                            ], */
                            [
                                'class' => ActionColumn::className(),
                                'header' => 'Actions',
                                'template' => '<div class="btn-group btn-group-sm" role="group">{view} {update} </div>',
                                'buttons' => [
                                    'view' => function ($url, $model, $key) {
                                        return Html::a(
                                            '<i class="fas fa-eye"></i>',
                                            $url,
                                            [
                                                'class' => 'btn btn-info btn-sm',
                                                'title' => 'View Details',
                                                'data-toggle' => 'tooltip'
                                            ]
                                        );
                                    },
                                    'update' => function ($url, $model, $key) {
                                        return Html::a(
                                            '<i class="fas fa-edit"></i>',
                                            $url,
                                            [
                                                'class' => 'btn btn-warning btn-sm',
                                                'title' => 'Edit User',
                                                'data-toggle' => 'tooltip'
                                            ]
                                        );
                                    },
                                    /* 'delete' => function ($url, $model, $key) {
                                        return Html::a(
                                            '<i class="fas fa-trash"></i>',
                                            $url,
                                            [
                                                'class' => 'btn btn-danger btn-sm',
                                                'title' => 'Delete User',
                                                'data-toggle' => 'tooltip',
                                                'data-confirm' => 'Are you sure you want to delete this user?',
                                                'data-method' => 'post'
                                            ]
                                        );
                                    }, */
                                ],
                                'urlCreator' => function ($action, User $model, $key, $index, $column) {
                                    return Url::toRoute([$action, 'id' => $model->id]);
                                },
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; width: 120px;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center; width: 120px;'
                                ],
                            ],
							/* [
								'class' => ActionColumn::className(),
								'header' => 'Moderate',
								'template' => '{reject}',
								'buttons' => [
									'reject' => function ($url, $model, $key) {
										$isDisabled = ($model->status != 9);
										if ($model->status == 9) { // Check if the model's status is 9
											return Html::a(
												'<i class="fas fa-user-times mr-1"></i>Reject',
												['user/reject', 'id' => $model->id],
												[
													'class' => 'btn btn-outline-danger btn-sm',
													'data-confirm' => 'Are you sure you want to reject this user? This action cannot be undone.',
													'data-method' => 'post',
													'title' => 'Reject User',
													'data-toggle' => 'tooltip'
												]
											);
										} else {
											// Return a disabled button or text if the status is not 9
											return Html::a(
												'<i class="fas fa-user-times mr-1"></i>Reject',
												['user/reject', 'id' => $model->id],
												[
													'class' => 'btn btn-outline-danger btn-sm ' . ($isDisabled ? 'disabled' : ''),
													'data-confirm' => 'Are you sure you want to reject this user? This action cannot be undone.',
													'data-method' => 'post',
													'title' => 'Reject User',
													'data-toggle' => 'tooltip',
													'disabled' => 'true', // This is the key change
												]
											);
										}
									},
								],
								// ... (rest of your ActionColumn configuration) ...
								'visible' => $isAdmin,
							], */
                            /* [
                                'class' => ActionColumn::className(),
                                'header' => 'Moderate',
                                'template' => '{reject}',
                                'buttons' => [
                                    'reject' => function ($url, $model, $key) {
                                        return Html::a(
                                            '<i class="fas fa-user-times mr-1"></i>Reject',
                                            ['user/reject', 'id' => $model->id],
                                            [
                                                'class' => 'btn btn-outline-danger btn-sm',
                                                'data-confirm' => 'Are you sure you want to reject this user? This action cannot be undone.',
                                                'data-method' => 'post',
                                                'title' => 'Reject User',
                                                'data-toggle' => 'tooltip'
                                            ]
                                        );
                                    },
                                ],
                                'urlCreator' => function ($action, $model, $key, $index, $column) {
                                    if ($action === 'reject') {
                                        return Url::toRoute(['user/reject', 'id' => $model->id]);
                                    }
                                    return Url::toRoute([$action, 'id' => $model->id]);
                                },
                                'contentOptions' => [
                                    'style' => 'text-align: center; vertical-align: middle; width: 100px;'
                                ],
                                'headerOptions' => [
                                    'style' => 'text-align: center; width: 100px;'
                                ],
                                'visible' => $isAdmin, // Only show for admin users
                            ], */
                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Information -->
    <?php if (!$isAdmin): ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Note:</strong> You are logged in as a regular user. Some administrative functions may be limited.
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
/* Custom styles for enhanced user management */
.user-index .card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border: none;
    margin-bottom: 1rem;
}

.user-index .table thead th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    font-size: 0.875rem;
}

.user-index .table tbody tr:hover {
    background-color: rgba(0,123,255,.075);
}

.user-index .btn-group .btn {
    margin: 0 1px;
}

.user-index .badge {
    font-size: 0.75em;
    padding: 0.375em 0.75em;
}

.user-index .badge-lg {
    font-size: 0.875em;
    padding: 0.5em 1em;
}

.user-index .opacity-75 {
    opacity: 0.75;
}

/* Statistics cards */
.user-index .card.bg-info,
.user-index .card.bg-success,
.user-index .card.bg-warning,
.user-index .card.bg-secondary {
    transition: transform 0.2s;
}

.user-index .card.bg-info:hover,
.user-index .card.bg-success:hover,
.user-index .card.bg-warning:hover,
.user-index .card.bg-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,.2);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .user-index .btn-group {
        display: flex;
        flex-direction: column;
    }
    
    .user-index .btn-group .btn {
        margin: 1px 0;
        border-radius: 0.25rem !important;
    }
    
    .user-index .card-header .row {
        text-align: center;
    }
    
    .user-index .card-header .col-md-6:last-child {
        margin-top: 1rem;
    }
}

/* Print styles */
@media print {
    .user-index .btn,
    .user-index .card-header .btn-group,
    .user-index .alert {
        display: none !important;
    }
    
    .user-index .card {
        box-shadow: none;
        border: 1px solid #dee2e6;
    }
}
</style>