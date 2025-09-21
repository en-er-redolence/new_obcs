<?php
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var yii\db\ActiveRecord $model */
?>
<h1>View Record #<?= $model->ref_num ?></h1>

<?= DetailView::widget([
    'model' => $model,
    'attributes' => array_keys($model->attributes),
]) ?>
