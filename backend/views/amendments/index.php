<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\grid\GridView;
use backend\models\Company;

/* @var $modelsList array */
/* @var $selectedModel string|null */
/* @var $dataProvider yii\data\ActiveDataProvider|null */

$this->title = 'Approved Applications';

$volumeAttribute = null;

// Only try to detect the model class if $dataProvider is not null and has data
if ($dataProvider && $dataProvider->getCount() > 0) {
    $firstModel = $dataProvider->getModels()[0] ?? null;

    if ($firstModel instanceof \backend\models\LmaPurchase) {
        $volumeAttribute = 'lma_purchase_volume';
    } elseif ($firstModel instanceof \backend\models\LmaFm) {
        $volumeAttribute = 'lma_fm_volume';
    }elseif ($firstModel instanceof \backend\models\GasolineImport) {
        $volumeAttribute = 'gasoline_volume';
    }elseif ($firstModel instanceof \backend\models\Refinery) {
        $volumeAttribute = 'refinery_volume';
    }elseif ($firstModel instanceof \backend\models\BioethanolImports) {
        $volumeAttribute = 'import_volume';
    }
}
?>

<div class="approved-applications">

    <h3>Select a Model</h3>
    <?php $form = ActiveForm::begin(['method' => 'get', 'action' => Url::to(['amendments/index'])]); ?>
        <?= Html::dropDownList(
            'model',
            $selectedModel,
            [
                'lma'     => 'LMA Purchases',
                'lma_fm' => 'LMA Force Majeure',
				'gasoline' => 'Gasoline Import',
				'refinery' => 'Refinery',
				'bioethanol' => 'Bioethanol Import',
            ],
            [
                'prompt'   => 'Choose a model...',
                'class'    => 'form-control mb-3',
                'onchange' => 'this.form.submit()',
            ]
        ); ?>
    <?php ActiveForm::end(); ?>

    <?php if ($dataProvider): ?>
        <?= GridView::widget([
			'dataProvider' => $dataProvider,
			'filterModel'  => $searchModel,
			'columns' => [
				['class' => 'yii\grid\SerialColumn'],
				'id',
				'ref_num',
				[
					'attribute' => 'company_fkid',
					'label' => 'Company Name',
					'value' => fn($model) => $model->company ? $model->company->company_name : '(not set)',
					'filter' => Html::activeDropDownList(
						$searchModel,
						'company_fkid',
						ArrayHelper::map(Company::find()->all(), 'id', 'company_name'),
						['class' => 'form-control', 'prompt' => 'All Companies']
					),
				],
				 $volumeAttribute ? [
					'attribute' => $volumeAttribute,
					'label' => 'Volume',
				] : null,
				[
					'class'    => 'yii\grid\ActionColumn',
					'template' => '{view} {amend}',
					'buttons'  => [
						'view' => function ($url, $model) use ($selectedModel) {
							return Html::a(
								'<i class="fas fa-eye"></i>',
								['amendments/view', 'model' => $selectedModel, 'id' => $model->id],
								['class' => 'btn btn-sm btn-primary', 'title' => 'View']
							);
						},
						'amend' => function ($url, $model, $key) use ($selectedModel) {
							return Html::a(
								'<i class="fas fa-edit"></i>',
								['amendments/amend', 'model' => $selectedModel, 'id' => $model->id],
								['class' => 'btn btn-sm btn-warning ms-1', 'title' => 'Amend']
							);
						},
					],
				]
			],
		]); ?>
    <?php endif; ?>
</div>