<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use backend\models\Company;
/** @var yii\web\View $this */
/** @var backend\models\User $model */
/** @var yii\widgets\ActiveForm $form */
use yii\web\JsExpression;

$checkUrl = Url::to(['user/check-company-users']);
$rejectUrl = Url::to(['user/reject', 'id' => $model->id]);

$script = <<<JS
// Pre-evaluation check for company user limit
$('#company-dropdown').on('change', function() {
    const companyId = $(this).val();
    if (!companyId) return;
    $.get('<?= $checkUrl ?>', {companyId: companyId}, function(data) {
        if (data.count >= 5) {
            alert('⚠️ Warning: This company already has 5 registered users.');
        }
    });
});

// Handle rejection modal
$('#reject-btn').on('click', function(e){
    e.preventDefault();
    $('#rejectModal').show();
});

$('#send-rejection').on('click', function(){
    const reason = $('#rejection-reason').val();
    if (!reason.trim()) {
        alert('Please provide a reason for rejection.');
        return;
    }
    $.post('{$rejectUrl}', {reason: reason}, function(response){
        alert(response.message);
        if (response.success) {
            location.reload();
        }
    });
});
JS;
$this->registerJs($script);

// Register custom CSS
$this->registerCss("
    .user-form-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .form-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.2);
        position: relative;
        overflow: hidden;
    }
    
    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
        background-size: 300% 100%;
        animation: gradientShift 3s ease infinite;
    }
    
    @keyframes gradientShift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    .form-header {
        text-align: center;
        margin-bottom: 2.5rem;
        position: relative;
    }
    
    .form-title {
        font-size: 2.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .form-subtitle {
        color: #666;
        font-size: 1.1rem;
        font-weight: 400;
    }
    
    .form-section {
        margin-bottom: 2rem;
    }
    
    .form-group {
        margin-bottom: 1.8rem;
        position: relative;
    }
    
    .form-group label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
        display: block;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-control {
        width: 100%;
        padding: 1rem 1.2rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }
    
    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1), 0 4px 6px rgba(0, 0, 0, 0.05);
        transform: translateY(-1px);
    }
    
    .form-control:disabled {
        background-color: #f7fafc;
        color: #a0aec0;
        cursor: not-allowed;
        border-color: #e2e8f0;
    }
    
    .btn {
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }
    
    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }
    
    .btn:hover::before {
        left: 100%;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
        box-shadow: 0 4px 6px rgba(72, 187, 120, 0.2);
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #38a169, #2f855a);
        box-shadow: 0 6px 8px rgba(72, 187, 120, 0.3);
        transform: translateY(-2px);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
        box-shadow: 0 4px 6px rgba(66, 153, 225, 0.2);
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #3182ce, #2b77cb);
        box-shadow: 0 6px 8px rgba(66, 153, 225, 0.3);
        transform: translateY(-2px);
    }
    
    .btn-sm {
        padding: 0.75rem 1.5rem;
        font-size: 0.9rem;
    }
    
    .download-section {
        background: rgba(66, 153, 225, 0.05);
        border: 1px solid rgba(66, 153, 225, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        margin: 1.5rem 0;
        text-align: center;
    }
    
    .download-title {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }
    
    .alert {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        border: 1px solid transparent;
    }
    
    .alert-danger {
        background-color: rgba(245, 87, 108, 0.1);
        border-color: rgba(245, 87, 108, 0.2);
        color: #742a2a;
    }
    
    .form-actions {
        text-align: center;
        padding-top: 2rem;
        border-top: 1px solid #e2e8f0;
        margin-top: 2rem;
    }
    
    .floating-elements {
        position: absolute;
        width: 100%;
        height: 100%;
        pointer-events: none;
        overflow: hidden;
    }
    
    .floating-elements::before,
    .floating-elements::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(102, 126, 234, 0.1);
        animation: float 6s ease-in-out infinite;
    }
    
    .floating-elements::before {
        width: 100px;
        height: 100px;
        top: 10%;
        right: 10%;
        animation-delay: -2s;
    }
    
    .floating-elements::after {
        width: 60px;
        height: 60px;
        bottom: 15%;
        left: 15%;
        animation-delay: -4s;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    
    @media (max-width: 768px) {
        .user-form-container {
            padding: 1rem;
        }
        
        .form-card {
            padding: 2rem;
            margin: 1rem;
        }
        
        .form-title {
            font-size: 2rem;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
    }
");
?>

<div class="user-form-container">
    <div class="form-card">
        <div class="floating-elements"></div>
        
        <div class="form-header">
            <h1 class="form-title">
                <?= $model->isNewRecord ? 'Create New User' : 'Update User Profile' ?>
            </h1>
            <p class="form-subtitle">
                <?= $model->isNewRecord ? 'Fill in the details to create a new user account' : 'Modify user information and settings' ?>
            </p>
        </div>

        <?php if ($model->isNewRecord): ?>
            <!-- CREATE NEW USER FORM -->
            <?php $form = ActiveForm::begin([
                'options' => ['class' => 'modern-form'],
                'fieldConfig' => [
                    'template' => '<div class="form-group">{label}{input}{error}</div>',
                    'errorOptions' => ['class' => 'help-block text-danger'],
                ],
            ]); ?>
            
            <?php if ($form->errorSummary($model)): ?>
                <div class="alert alert-danger">
                    <?= $form->errorSummary($model) ?>
                </div>
            <?php endif; ?>

            <div class="form-section">
                <div class="form-row">
                    <?= $form->field($model, 'username')->textInput([
                        'class' => 'form-control',
                        'placeholder' => 'Enter username'
                    ]) ?>
                    
                    <?= $form->field($model, 'fullname')->textInput([
                        'class' => 'form-control',
                        'placeholder' => 'Enter full name'
                    ]) ?>
                </div>
                
                <div class="form-row">
                    <?= $form->field($model, 'email')->textInput([
                        'class' => 'form-control',
                        'placeholder' => 'Enter email address',
                        'maxlength' => true
                    ]) ?>
                    
                    <?= $form->field($model, 'password')->passwordInput([
                        'class' => 'form-control',
                        'placeholder' => 'Enter password'
                    ]) ?>
                </div>
                
                <div class="form-row">
                    <?= $form->field($model, 'company')->textInput([
                        'class' => 'form-control',
                        'placeholder' => 'Enter company name',
                        'maxlength' => true
                    ]) ?>
                    
                    <?= $form->field($model, 'position')->textInput([
                        'class' => 'form-control',
                        'placeholder' => 'Enter job position',
                        'maxlength' => true
                    ]) ?>
                </div>
            </div>

            <div class="form-actions">
                <?= Html::submitButton('💾 Create User', ['class' => 'btn btn-success']) ?>
            </div>
            
            <?php ActiveForm::end(); ?>

        <?php else: ?>
            <!-- UPDATE EXISTING USER FORM -->
            <?php $form = ActiveForm::begin([
                'options' => ['class' => 'modern-form'],
                'fieldConfig' => [
                    'template' => '<div class="form-group">{label}{input}{error}</div>',
                    'errorOptions' => ['class' => 'help-block text-danger'],
                ],
            ]); ?>
            
            <?php if ($form->errorSummary($model)): ?>
                <div class="alert alert-danger">
                    <?= $form->errorSummary($model) ?>
                </div>
            <?php endif; ?>

            <div class="form-section">
                <div class="form-row">
                    <?= $form->field($model, 'username')->textInput([
                        'class' => 'form-control',
                        'disabled' => true
                    ]) ?>
                    
                    <?= $form->field($model, 'fullname')->textInput([
                        'class' => 'form-control',
                        'disabled' => true
                    ]) ?>
                </div>
                
                <div class="form-row">
                    <?= $form->field($model, 'company')->textInput([
                        'class' => 'form-control',
                        'placeholder' => 'Enter company name',
                        'maxlength' => true
                    ]) ?>
                    
                    <?= $form->field($model, 'position')->textInput([
                        'class' => 'form-control',
                        'placeholder' => 'Enter job position',
                        'maxlength' => true
                    ]) ?>
                </div>
                
                <?= $form->field($model, 'email')->textInput([
                    'class' => 'form-control',
                    'placeholder' => 'Enter email address',
                    'maxlength' => true
                ]) ?>
                
                <?= $form->field($model, 'created_at')->textInput([
                    'class' => 'form-control',
                    'value' => Yii::$app->formatter->asDatetime($model->created_at),
                    'disabled' => true
                ]) ?>
                
               <?= $form->field($model, 'company_assignment_fkid')->dropDownList(
					ArrayHelper::map(
						Company::find()->all(),
						'id',
						'company_name'
					),
					[
						'prompt' => 'Select Company',
						'id' => 'company-dropdown'
					]
				) ?>
            </div>

            <!-- Authorization File Download Section -->
            <div class="download-section">
                <div class="download-title">📎 Authorization Document</div>
                <?php
                    $filename = basename($model->upload_authorization);
                    $downloadUrl = Url::to(['user/download-authorization', 'filename' => $filename]);
                    $fullFilePath = Yii::getAlias('@common/uploads/' . $filename);
                    
                    if (!empty($filename) && file_exists($fullFilePath)) {
                        echo Html::a('📥 Download Authorization File', $downloadUrl, [
                            'class' => 'btn btn-primary btn-sm',
                            'target' => '_blank',
                            'data-pjax' => 0,
                        ]);
                    } else {
                        echo '<p class="text-muted">No authorization file available: ' . $filename . '</p>';
                    }
                ?>
            </div>

            <div class="form-actions">
                <?= Html::submitButton('💾 Update User', ['class' => 'btn btn-success']) ?>
				 
            </div>
			<?php ActiveForm::end(); ?>
			  <div class="form-actions">
                
				<!-- ✅ Reject button is separate -->
				<?= Html::button('Reject User', [
					'class' => 'btn btn-danger mt-3',
					'onclick' => "
						let reason = prompt('Reason for rejection:');
						if(reason){
							$.post('" . Url::to(['reject', 'id' => $model->id]) . "', {reason: reason})
							.done(res => {
								if(res.success){
									alert(res.message);
									window.location.href = '" . Url::to(['index']) . "';
								} else {
									alert(res.message);
								}
							})
							.fail(() => alert('Request failed.'));
						}
					"
				]) ?>
            </div>
				<!-- Rejection Modal -->
			<div id="rejectModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
				background:rgba(0,0,0,0.5); z-index:1000; text-align:center;">
				<div style="background:#fff; border-radius:10px; display:inline-block; padding:20px; margin-top:10%;">
					<h3>Reason for Rejection</h3>
					<textarea id="rejection-reason" class="form-control" rows="4" placeholder="State the reason..."></textarea>
					<br>
					<button id="send-rejection" class="btn btn-primary">Send Email</button>
					<button onclick="document.getElementById('rejectModal').style.display='none'" class="btn btn-secondary">Cancel</button>
				</div>
			</div>
            
            
        <?php endif; ?>
    </div>
</div>