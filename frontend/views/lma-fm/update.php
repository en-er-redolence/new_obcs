<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\LmaFm $model */


$this->params['breadcrumbs'][] = ['label' => 'LMA FM', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ref_num, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lma-fm-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
