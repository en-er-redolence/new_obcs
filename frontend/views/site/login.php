<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;
use yii\captcha\Captcha;

$this->title = 'OBCS - Login';
?>
<title><?= Html::encode($this->title) ?></title>
<style>
html, body {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.login-page {
    background: url('/images/login-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    box-sizing: border-box;
}

.login-card {
    width: 100%;
    max-width: 400px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.login-header {
    text-align: center;
    padding: 20px 15px;
    background-color: #0000fe;
    color: #fff;
}

.login-header img {
    width: 80px;
    height: auto;
    margin-bottom: 10px;
    opacity: 0.9;
}

.login-header h3 {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 10px 0 5px;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}

.login-header h4 {
    font-size: 0.9rem;
    font-weight: 400;
    margin: 0;
    opacity: 0.9;
}

.login-form-container {
    padding: 30px 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 1rem;
    transition: all 0.2s ease;
    width: 100%;
    box-sizing: border-box;
}

.form-control:focus {
    border-color: #0000fe;
    box-shadow: 0 0 0 3px rgba(0, 0, 254, 0.1);
    outline: none;
}

.btn-primary {
    background-color: #0000fe;
    border: none;
    border-radius: 8px;
    padding: 12px 20px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.2s ease;
    width: 100%;
}

.btn-primary:hover {
    background-color: #0000cc;
    transform: translateY(-1px);
}

.login-links {
    font-size: 0.9rem;
    color: #666;
    text-align: center;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #f0f0f0;
}

.login-links a {
    text-decoration: none;
    color: #0000fe;
    font-weight: 500;
    transition: color 0.2s ease;
}

.login-links a:hover {
    color: #0000cc;
    text-decoration: underline;
}

.alert {
    border: none;
    border-radius: 8px;
    margin-bottom: 20px;
    padding: 15px;
    font-weight: 500;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border-left: 4px solid #28a745;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .login-page {
        padding: 15px;
    }
    
    .login-card {
        max-width: 350px;
    }
    
    .login-header {
        padding: 15px;
    }
    
    .login-header h3 {
        font-size: 1.5rem;
    }
    
    .login-header h4 {
        font-size: 0.8rem;
    }
    
    .login-form-container {
        padding: 25px 20px;
    }
    
    .login-header img {
        width: 70px;
    }
}

@media (max-width: 480px) {
    .login-card {
        max-width: 320px;
    }
    
    .login-form-container {
        padding: 20px 18px;
    }
    
    .login-header {
        padding: 12px;
    }
}
</style>

<div class="login-page">
    <div class="login-card">
        <div class="login-header">
            <img src="<?= Url::to('@web/img/doe-logo.jpg') ?>" alt="DOE Logo" class="login-doe-logo"/>
            <h3>OBCS</h3>
            <h4>Online Bioethanol Calculation System</h4>
        </div>

        <div class="login-form-container">
            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= Yii::$app->session->getFlash('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
			<!-- Error messages from LoginForm -->
            <?php if ($model->hasErrors()): ?>
                <div class="alert alert-danger">
                    <?php foreach ($model->getErrors() as $attributeErrors): ?>
                        <?php foreach ($attributeErrors as $error): ?>
                            <p><?= Html::encode($error) ?></p>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

            <?= $form->field($model, 'username')->textInput([
                'autofocus' => true,
                'class' => 'form-control',
                'placeholder' => 'Enter your username'
            ]) ?>

            <?= $form->field($model, 'password', [
				'enableError' => false, // disables the inline error
			])->passwordInput([
				'class' => 'form-control',
				'placeholder' => 'Enter your password'
			]) ?>
			 <!-- CAPTCHA field -->
			<label>Solve: <?= $captchaA ?> + <?= $captchaB ?> = ?</label>
				<?= $form->field($model, 'math_captcha')->textInput() ?>
            <div class="form-group">
                <?= Html::submitButton('Login', ['class' => 'btn btn-primary']) ?>
            </div>

            <div class="login-links">
                <?= Html::a('Forgot Password?', ['site/request-password-reset']) ?><br><br>
                <?= Html::a('Create Account', ['site/signup']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
$js = <<<JS
setTimeout(function() {
    $(".alert").fadeOut("slow");
}, 3000);
JS;
$this->registerJs($js);
?>