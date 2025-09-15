<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\PasswordResetRequestForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Request Password Reset';
$this->params['breadcrumbs'][] = $this->title;

?>
<title><?= Html::encode($this->title) ?></title>

<div class="site-request-password-reset container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <!-- ✅ Back button, aligned with the card -->
            <div class="text-start mb-3">
                <?= Html::a('← Back to Login', ['site/login'], [
                    'class' => 'btn btn-outline-secondary btn-sm'
                ]) ?>
            </div>

            <div class="card shadow-lg rounded-4 border-0">
                <div class="card-body p-4">

                    <h2 class="text-center mb-3">
                        <?= Html::encode($this->title) ?>
                    </h2>
                    <p class="text-muted text-center mb-4">
                        Please enter your email address. We’ll send you a link to reset your password.
                    </p>

                    <?php $form = ActiveForm::begin([
                        'id' => 'request-password-reset-form',
                        'options' => ['class' => 'needs-validation'],
                    ]); ?>

                        <?= $form->field($model, 'email')->textInput([
                            'autofocus' => true,
                            'placeholder' => 'Enter your registered email',
                            'class' => 'form-control form-control-lg'
                        ]) ?>

                        <div class="d-grid mt-3">
                            <?= Html::submitButton('Send Reset Link', [
                                'class' => 'btn btn-primary btn-lg rounded-pill shadow-sm'
                            ]) ?>
                        </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>