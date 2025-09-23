<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
$this->title = 'OBCS - Enter OTP';
?>

<style>
.site-otp {
    max-width: 400px;
    margin: 50px auto;
    padding: 40px;
    background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 254, 0.1);
    border: 1px solid rgba(0, 0, 254, 0.1);
    text-align: center;
}

.site-otp h3 {
    color: #0000fe;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 0 2px 4px rgba(0, 0, 254, 0.1);
}

.site-otp p {
    color: #666;
    font-size: 16px;
    margin-bottom: 30px;
    line-height: 1.5;
}

.form-group {
    margin-bottom: 25px;
}

.form-label {
    color: #0000fe;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
    display: block;
}

.form-control {
    width: 100%;
    padding: 15px 20px;
    font-size: 18px;
    font-weight: 600;
    text-align: center;
    letter-spacing: 4px;
    border: 2px solid #e1e5f2;
    border-radius: 12px;
    background: #ffffff;
    color: #0000fe;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 254, 0.05);
}

.form-control:focus {
    outline: none;
    border-color: #0000fe;
    box-shadow: 0 0 0 4px rgba(0, 0, 254, 0.1);
    transform: translateY(-2px);
}

.btn-primary {
    background: linear-gradient(135deg, #0000fe 0%, #4040ff 100%);
    border: none;
    color: white;
    padding: 15px 40px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 8px 20px rgba(0, 0, 254, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0000cc 0%, #3030dd 100%);
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0, 0, 254, 0.4);
}

.btn-primary:active {
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(0, 0, 254, 0.3);
}

/* Animation for the container */
.site-otp {
    animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive design */
@media (max-width: 480px) {
    .site-otp {
        margin: 20px;
        padding: 30px 25px;
    }
    
    .site-otp h3 {
        font-size: 24px;
    }
    
    .form-control {
        font-size: 16px;
        padding: 12px 15px;
    }
    
    .btn-primary {
        padding: 12px 30px;
        font-size: 14px;
    }
}
</style>
<title><?php echo $this->title; ?> </title>
<div class="site-otp">
	<div class="text-start mb-3">
		<?= Html::a('← Back to Login', ['site/logout'], [
			'class' => 'btn btn-outline-secondary btn-sm'
		]) ?>
	</div>
    <h3><?= Html::encode($this->title) ?></h3>
    <p>We sent a one-time password to your email. Enter it below:</p>
    
    <?php $form = ActiveForm::begin([
        'id' => 'otp-form',
        'options' => ['class' => 'otp-verification-form']
    ]); ?>
    
        <?= $form->field($model, 'otp')->textInput([
            'maxlength' => 6,
            'autofocus' => true,
            'placeholder' => '000000',
            'class' => 'form-control'
        ])->label('OTP Code', ['class' => 'form-label']) ?>
        
        <div class="form-group">
            <?= Html::submitButton('Verify', [
                'class' => 'btn btn-primary',
                'id' => 'verify-btn'
            ]) ?>
        </div>
        
    <?php ActiveForm::end(); ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.querySelector('input[name="OtpForm[otp]"]');
    
    // Auto-format OTP input
    if (otpInput) {
        otpInput.addEventListener('input', function(e) {
            // Remove any non-numeric characters
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Limit to 6 characters
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }
        });
        
        // Add paste handling
        otpInput.addEventListener('paste', function(e) {
            setTimeout(() => {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
            }, 10);
        });
    }
});
</script>