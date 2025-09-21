<?php
/** @var yii\web\View $this */
/** @var yii\db\ActiveRecord $model */

$this->title = 'Create Record';
?>
<h1><?= $this->title ?></h1>

<?= $this->render('_form', ['model' => $model]) ?>