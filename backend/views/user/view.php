<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\User $model */

$this->title = 'User Profile: ' . ($model->fullname ?: $model->username);
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$isAdmin = ($model->username === 'admin');
$isActive = ($model->status == 10);
$currentUser = Yii::$app->user->identity;
$canEdit = ($currentUser->username === 'admin' || $currentUser->id === $model->id);
?>

<div class="user-view">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header <?= $isAdmin ? 'bg-danger' : 'bg-primary' ?> text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar mr-3">
                                    <?php if ($isAdmin): ?>
                                        <i class="fas fa-user-shield fa-3x"></i>
                                    <?php else: ?>
                                        <i class="fas fa-user-circle fa-3x"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h3 class="card-title mb-0">
                                        <?= Html::encode($model->fullname ?: $model->username) ?>
                                    </h3>
                                    <small class="d-block mt-1 opacity-75">
                                        <?php if ($isAdmin): ?>
                                            <i class="fas fa-crown mr-1"></i>System Administrator
                                        <?php else: ?>
                                            <i class="fas fa-user mr-1"></i>Regular User
                                        <?php endif; ?>
                                        | User ID: <?= $model->id ?>
                                    </small>
                                    <div class="mt-2">
                                        <?php if ($isActive): ?>
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle mr-1"></i>Active Account
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">
                                                <i class="fas fa-times-circle mr-1"></i>Inactive Account
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-right">
                            <?php if ($canEdit): ?>
                                <div class="btn-group" role="group">
                                    <?= Html::a(
                                        '<i class="fas fa-edit mr-1"></i>Update Profile', 
                                        ['update', 'id' => $model->id], 
                                        ['class' => 'btn btn-warning btn-sm']
                                    ) ?>
                                    <?php if ($currentUser->username === 'admin' && !$isAdmin): ?>
                                        <?= Html::a(
                                            '<i class="fas fa-trash mr-1"></i>Delete User', 
                                            ['delete', 'id' => $model->id], 
                                            [
                                                'class' => 'btn btn-danger btn-sm',
                                                'data' => [
                                                    'confirm' => 'Are you sure you want to delete this user? This action cannot be undone.',
                                                    'method' => 'post',
                                                ],
                                            ]
                                        ) ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <?= Html::a(
                                '<i class="fas fa-list mr-1"></i>Back to Users', 
                                ['index'], 
                                ['class' => 'btn btn-secondary btn-sm ml-2']
                            ) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Information Section -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-info-circle mr-2"></i>
                        User Information
                    </h4>
                </div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-striped table-bordered detail-view'],
                        'attributes' => [
                            [
                                'attribute' => 'username',
                                'label' => 'Username',
                                'format' => 'html',
                                'value' => function($model) use ($isAdmin) {
                                    $icon = $isAdmin ? 
                                        '<i class="fas fa-user-shield text-danger mr-2"></i>' : 
                                        '<i class="fas fa-user text-primary mr-2"></i>';
                                    return $icon . Html::encode($model->username);
                                },
                                'contentOptions' => ['class' => 'font-weight-bold'],
                            ],
                            [
                                'attribute' => 'fullname',
                                'label' => 'Full Name',
                                'value' => $model->fullname ?: 'Not provided',
                                'contentOptions' => ['class' => 'font-weight-semibold'],
                            ],
                            [
                                'attribute' => 'email',
                                'label' => 'Email Address',
                                'format' => 'html',
                                'value' => function($model) {
                                    if ($model->email) {
                                        return '<i class="fas fa-envelope text-info mr-2"></i>' . 
                                               Html::mailto($model->email, $model->email);
                                    }
                                    return '<span class="text-muted">No email provided</span>';
                                },
                            ],
                            [
                                'attribute' => 'position',
                                'label' => 'Position/Title',
                                'value' => $model->position ?: 'Not specified',
                            ],
                            [
                                'attribute' => 'status',
                                'label' => 'Account Status',
                                'format' => 'html',
                                'value' => function ($model) {
                                    if ($model->status == 10) {
                                        return '<span class="badge badge-success badge-lg">
                                                    <i class="fas fa-check-circle mr-1"></i>Active
                                                </span>';
                                    } elseif ($model->status == 9) {
                                        return '<span class="badge badge-warning badge-lg">
                                                    <i class="fas fa-pause-circle mr-1"></i>Inactive
                                                </span>';
                                    } else {
                                        return '<span class="badge badge-secondary badge-lg">
                                                    <i class="fas fa-question-circle mr-1"></i>Unknown
                                                </span>';
                                    }
                                },
                            ],
                            [
                                'attribute' => 'created_at',
                                'label' => 'Account Created',
                                'value' => function($model) {
                                    if ($model->created_at) {
                                        return Yii::$app->formatter->asDateTime($model->created_at, 'php:F j, Y g:i A') .
                                               ' (' . Yii::$app->formatter->asRelativeTime($model->created_at) . ')';
                                    }
                                    return 'Unknown';
                                },
                                'contentOptions' => ['class' => 'text-info'],
                            ],
                            [
                                'attribute' => 'updated_at',
                                'label' => 'Last Updated',
                                'value' => function($model) {
                                    if ($model->updated_at) {
                                        return Yii::$app->formatter->asDateTime($model->updated_at, 'php:F j, Y g:i A') .
                                               ' (' . Yii::$app->formatter->asRelativeTime($model->updated_at) . ')';
                                    }
                                    return 'Never updated';
                                },
                                'contentOptions' => ['class' => 'text-muted'],
                            ],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>

        <!-- Company & Authorization Section -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-building mr-2"></i>
                        Company Assignment
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($model->assignedCompany): ?>
                        <div class="text-center mb-3">
                            <i class="fas fa-building fa-3x text-info mb-2"></i>
                            <h5 class="text-primary"><?= Html::encode($model->assignedCompany->company_name) ?></h5>
                            <small class="text-muted">Company ID: <?= $model->company_assignment_fkid ?></small>
                        </div>
                        
                        <?php if ($model->company): ?>
                            <div class="alert alert-info">
                                <strong>Legacy Company Field:</strong><br>
                                <?= Html::encode($model->company) ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="text-center text-muted">
                            <i class="fas fa-building-slash fa-3x mb-3"></i>
                            <h6>No Company Assigned</h6>
                            <p class="small">This user is not currently assigned to any company.</p>
                            
                            <?php if ($model->company_assignment_fkid): ?>
                                <div class="alert alert-warning">
                                    <strong>Note:</strong> Company ID <?= $model->company_assignment_fkid ?> exists but company record not found.
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($model->company): ?>
                                <div class="alert alert-info">
                                    <strong>Legacy Data:</strong><br>
                                    <?= Html::encode($model->company) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Authorization Document Section -->
            <?php if ($model->upload_authorization): ?>
            <div class="card mt-3">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-contract mr-2"></i>
                        Authorization Document
                    </h5>
                </div>
                <div class="card-body text-center">
                    <i class="fas fa-file-alt fa-3x text-success mb-3"></i>
                    <p class="mb-3">Authorization document is available</p>
                    <?= Html::a(
                        '<i class="fas fa-download mr-1"></i>Download Document',
                        ['download-auth', 'id' => $model->id],
                        ['class' => 'btn btn-outline-success btn-block']
                    ) ?>
                </div>
            </div>
            <?php else: ?>
            <div class="card mt-3">
                <div class="card-header bg-warning text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Authorization Document
                    </h5>
                </div>
                <div class="card-body text-center">
                    <i class="fas fa-file-times fa-3x text-warning mb-3"></i>
                    <p class="text-muted">No authorization document uploaded</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- System Information -->
            <div class="card mt-3">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-cog mr-2"></i>
                        System Information
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td><strong>User ID:</strong></td>
                            <td class="text-right"><?= $model->id ?></td>
                        </tr>
                        <tr>
                            <td><strong>Account Type:</strong></td>
                            <td class="text-right">
                                <?php if ($isAdmin): ?>
                                    <span class="badge badge-danger">Admin</span>
                                <?php else: ?>
                                    <span class="badge badge-primary">User</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Company Assigned:</strong></td>
                            <td class="text-right"><?= $model->company_assignment_fkid ?: 'None' ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom styles for enhanced user view */
.user-view .card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border: none;
    margin-bottom: 1rem;
}

.user-view .detail-view th {
    background-color: #f8f9fa;
    width: 30%;
    font-weight: 600;
    vertical-align: middle;
    border-right: 2px solid #dee2e6;
}

.user-view .detail-view td {
    vertical-align: middle;
    padding: 12px 15px;
}

.user-view .badge-lg {
    font-size: 0.9em;
    padding: 0.5em 1em;
}

.user-view .opacity-75 {
    opacity: 0.75;
}

.user-view .font-weight-semibold {
    font-weight: 600;
}

.user-view .user-avatar {
    min-width: 60px;
    text-align: center;
}

/* Card hover effects */
.user-view .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,.15);
    transition: all 0.3s ease;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .user-view .btn-group {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    
    .user-view .btn-group .btn {
        margin: 2px 0;
        border-radius: 0.25rem !important;
    }
    
    .user-view .card-header .row {
        text-align: center;
    }
    
    .user-view .user-avatar {
        margin-bottom: 1rem;
    }
    
    .user-view .detail-view th {
        width: 40%;
    }
}

/* Print styles */
@media print {
    .user-view .btn,
    .user-view .card-header .btn-group {
        display: none !important;
    }
    
    .user-view .card {
        box-shadow: none;
        border: 1px solid #dee2e6;
    }
}
</style>