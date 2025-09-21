<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\LmaPurchase $model */

$this->title = 'Amend LMA';
$this->params['breadcrumbs'][] = ['label' => 'LMA Purchases', 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Amend';
?>
<div class="lma-purchase-amend">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
