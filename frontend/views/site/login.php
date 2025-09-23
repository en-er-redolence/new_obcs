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
    font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
}

.login-page {
    //background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    box-sizing: border-box;
    overflow-y: auto;
    position: relative;
}

.login-page::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 30% 40%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 80%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
    pointer-events: none;
}

.login-card {
    width: 100%;
    max-width: 420px;
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15), 
                0 0 0 1px rgba(255, 255, 255, 0.2);
    overflow: hidden;
    position: relative;
    z-index: 1;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.login-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2), 
                0 0 0 1px rgba(255, 255, 255, 0.3);
}

.login-header {
    text-align: center;
    padding: 32px 20px 28px;
    background-color: #0000fe;
    background: linear-gradient(135deg, #0000fe 0%, #3b3bff 100%);
    color: #fff;
    position: relative;
    overflow: hidden;
}

.login-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
    transform: translateX(-100%);
    transition: transform 0.6s ease;
}

.login-card:hover .login-header::before {
    transform: translateX(100%);
}

.login-header img {
    max-width: 85px;
    width: 100%;
    height: auto;
    margin-bottom: 16px;
    opacity: 0.95;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.2));
    transition: transform 0.3s ease;
}

.login-header:hover img {
    transform: scale(1.05);
}

.login-header h3 {
    font-size: 1.9rem;
    font-weight: 700;
    margin: 12px 0 8px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    letter-spacing: -0.02em;
    line-height: 1.2;
}

.login-header h4 {
    font-size: 0.95rem;
    font-weight: 400;
    margin: 0;
    opacity: 0.9;
    letter-spacing: 0.01em;
}

.login-form-container {
    padding: 36px 32px 44px;
}

.form-group {
    margin-bottom: 24px;
    position: relative;
}

.form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 10px;
    font-size: 0.9rem;
    display: block;
    letter-spacing: 0.01em;
}

.form-control {
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    padding: 14px 18px;
    font-size: 1rem;
    transition: all 0.3s ease;
    width: 100%;
    box-sizing: border-box;
    background-color: #fafafa;
    position: relative;
}

.form-control:focus {
    border-color: #0000fe;
    box-shadow: 0 0 0 4px rgba(0, 0, 254, 0.08);
    outline: none;
    background-color: #fff;
    transform: translateY(-2px);
}

.form-control:hover {
    border-color: #d1d5db;
    background-color: #fff;
}

.btn-primary {
    background: linear-gradient(135deg, #0000fe 0%, #3b3bff 100%);
    border: none;
    border-radius: 12px;
    padding: 15px 24px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    width: 100%;
    color: white;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    margin-top: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 254, 0.3);
}

.btn-primary::before {
    content: '';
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