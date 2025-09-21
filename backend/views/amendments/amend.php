<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model backend\models\LmaPurchase */
/* @var $original backend\models\LmaPurchase */
?>

<div class="amend-form">

    <h3>Amend Record #<?= $original->id ?></h3>

    <?php $form = ActiveForm::begin(); ?>

    <?php
        // Get the short class name (e.g., LmaPurchase, LmaFm)
        $className = (new \ReflectionClass($model))->getShortName();

        // Determine the field name based on model class
        switch ($className) {
            case 'LmaPurchase':
                $fieldName = 'lma_purchase_volume';
                break;
            case 'LmaFm':
                $fieldName = 'lma_fm_volume';
                break;
			case 'GasolineImport':
                $fieldName = 'gasoline_volume';
                break;
			case 'Refinery':
                $fieldName = 'refinery_volume';
                break;
			case 'BioethanolImports':
                $fieldName = 'import_volume';
                break;
            default:
                $fieldName = null;
        }

        // Conditionally show the field if it’s defined
        if ($fieldName) {
            echo $form->field($model, $fieldName)->textInput();
        } else {
            echo "<p><strong>Unknown model type:</strong> $className</p>";
        }
    ?>

    <!-- Add other fields as needed -->

    <div class="form-group">
        <?= Html::submitButton('Save Amendment', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>