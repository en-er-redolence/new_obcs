<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Url;

$this->context->layout = 'blank';
$this->title = 'OBCS - Signup';

// Use a more descriptive logo URL or a placeholder if the path changes
$logoUrl = Url::to('@web/img/oimb-logo.jpg');
?>
<title><?php echo $this->title ?></title>
<style>
/* Base Styles with Modern Background */
:root {
  --base-blue: #0000fe;
}

body {
  background: linear-gradient(
      135deg,
      #667eea 0%,
      #764ba2 100%
    ),
    var(--base-blue);
  background-blend-mode: overlay;
}
body {
	background: #0000fe;
    //background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	background-image: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    min-height: 100vh;
    margin: 0;
    position: relative;
    overflow-x: hidden;
}

/* Animated Background Elements */
body::before {
    content: '';
    position: fixed;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, 
        rgba(255,255,255,0.03) 0%, 
        rgba(255,255,255,0.08) 50%, 
        rgba(255,255,255,0.03) 100%);
    animation: float 20s ease-in-out infinite;
    z-index: 0;
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(2deg); }
}

/* Container for the signup form */
.site-signup {
    padding: 2rem;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
}

/* Modern Glassmorphism Card */
.signup-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 
        0 25px 45px rgba(0, 0, 0, 0.1),
        0 10px 20px rgba(0, 0, 0, 0.05),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
    max-width: 480px;
    width: 100%;
    margin: 0 auto;
    overflow: hidden;
    position: relative;
    animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(50px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Header with Enhanced Styling */
.signup-header {
    text-align: center;
    padding: 2.5rem 2rem 1.5rem;
    position: relative;
}

.signup-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
}

.signup-header img {
    width: 100px;
    height: auto;
    margin-bottom: 1rem;
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
    animation: logoFloat 3s ease-in-out infinite;
}

@keyframes logoFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
}

.signup-header h1 {
    font-size: 2rem;
    font-weight: 700;
    background: linear-gradient(135deg, #2d3748, #4a5568);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0;
    line-height: 1.2;
}

.signup-header p.text-muted {
    font-size: 0.95rem;
    color: #6b7280;
    margin-top: 0.5rem;
    font-weight: 400;
}

/* Form Body with Enhanced Spacing */
.card-body {
    padding: 1rem 2rem 2.5rem;
}

/* Modern Input Field Styling */
.form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
    display: block;
}

.form-control {
    border-radius: 12px;
    padding: 14px 18px;
    border: 2px solid #e5e7eb;
    background: rgba(255, 255, 255, 0.8);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 0.95rem;
    position: relative;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    background: rgba(255, 255, 255, 1);
    transform: translateY(-1px);
    outline: none;
}

.form-control:hover:not(:focus) {
    border-color: #d1d5db;
    background: rgba(255, 255, 255, 0.9);
}

/* File Input Styling */
.form-control[type="file"] {
    padding: 10px 18px;
    cursor: pointer;
    border-style: dashed;
    border-width: 2px;
    background: rgba(102, 126, 234, 0.02);
    transition: all 0.3s ease;
}

.form-control[type="file"]:hover {
    background: rgba(102, 126, 234, 0.05);
    border-color: #667eea;
}

/* Enhanced Button Styling */
.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 12px;
    padding: 16px 24px;
    font-weight: 600;
    font-size: 1rem;
    letter-spacing: 0.025em;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

.btn-primary:hover::before {
    left: 100%;
}

.btn-primary:active {
    transform: translateY(0);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

/* Form Text Styling */
.form-text {
    font-size: 0.8rem;
    color: #9ca3af;
    margin-top: 0.25rem;
    font-style: italic;
}

/* Spacing Adjustments */
.mb-3 {
    margin-bottom: 1.5rem !important;
}

.mt-4 {
    margin-top: 2rem !important;
}

.mt-3 {
    margin-top: 1.5rem !important;
}

/* Link Styling */
.text-center a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    position: relative;
}

.text-center a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -2px;
    left: 50%;
    background: linear-gradient(90deg, #667eea, #764ba2);
    transition: all 0.3s ease;
    transform: translateX(-50%);
}

.text-center a:hover {
    color: #5a67d8;
    transform: translateY(-1px);
}

.text-center a:hover::after {
    width: 100%;
}

/* Error Styling */
.invalid-feedback {
    color: #ef4444;
    font-size: 0.8rem;
    margin-top: 0.25rem;
    font-weight: 500;
}

.form-control.is-invalid {
    border-color: #ef4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
}

/* Responsive Design */
@media (max-width: 576px) {
    .site-signup {
        padding: 1rem;
    }
    
    .signup-card {
        margin: 1rem auto;
        border-radius: 20px;
    }
    
    .signup-header {
        padding: 2rem 1.5rem 1rem;
    }
    
    .card-body {
        padding: 1rem 1.5rem 2rem;
    }
    
    .signup-header h1 {
        font-size: 1.7rem;
    }
}

/* Add subtle animations for form fields */
.form-control, .btn {
    animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    opacity: 0;
    transform: translateY(20px);
}

.form-control:nth-child(1) { animation-delay: 0.1s; }
.form-control:nth-child(2) { animation-delay: 0.2s; }
.form-control:nth-child(3) { animation-delay: 0.3s; }
.form-control:nth-child(4) { animation-delay: 0.4s; }
.form-control:nth-child(5) { animation-delay: 0.5s; }
.form-control:nth-child(6) { animation-delay: 0.6s; }
.form-control:nth-child(7) { animation-delay: 0.7s; }
.form-control:nth-child(8) { animation-delay: 0.8s; }
.form-control:nth-child(9) { animation-delay: 0.9s; }
.btn { animation-delay: 1s; }

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<div class="site-signup">
    <div class="signup-card">
        <div class="signup-header">
            <img src="<?= Html::encode($logoUrl) ?>" alt="OBCS Logo" />
            <h1><?= Html::encode('Create OBCS Account') ?></h1>
            <p class="text-muted">Join us today by filling out the information below</p>
        </div>

        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'id' => 'signup-form',
                'options' => ['enctype' => 'multipart/form-data'],
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                    'options' => ['class' => 'mb-3']
                ],
            ]); ?>

            <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Enter your username']) ?>
            <?= $form->field($model, 'email')->input('email', ['placeholder' => 'your.email@example.com']) ?>
            <?= $form->field($model, 'contact_number')->textInput(['placeholder' => 'Your contact number', 'minlength' => 11, 'maxlength' => 11]) ?>
            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Create a secure password']) ?>
            <?= $form->field($model, 'confirm_password')->passwordInput(['placeholder' => 'Confirm your password']) ?>
            <?= $form->field($model, 'fullname')->textInput(['placeholder' => 'Your full name']) ?>
            <?= $form->field($model, 'company')->textInput(['placeholder' => 'Your company name']) ?>
            <?= $form->field($model, 'position')->textInput(['placeholder' => 'Your job position']) ?>
            
            <?= $form->field($model, 'upload_authorization')->fileInput()->hint('Upload your authorization document (PDF format only)') ?>

            <div class="d-grid gap-2 mt-4">
                <?= Html::submitButton('Create Account', ['class' => 'btn btn-primary btn-lg', 'name' => 'signup-button']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <div class="text-center mt-3">
                <?= Html::a('Already have an account? Sign In', ['site/login']) ?>
            </div>
        </div>
    </div>
</div>