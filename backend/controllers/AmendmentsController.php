<?php
namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use backend\models\LmaPurchase;
use backend\models\LmaPurchaseSearch;
use backend\models\LmaFm;
use backend\models\Refinery;
use backend\models\GasolineImport;
use backend\models\BioethanolImports;
use backend\models\Company;

class AmendmentsController extends Controller
{
	
	
	public function behaviors()
	{
		return [
			'access' => [
				'class' => \yii\filters\AccessControl::class,
				'only' => ['index', 'view', 'amend'],
				'rules' => [
					[
						'allow' => true,
						'roles' => ['@'], // Allow logged-in users
					],
				],
			],
		];
	}
    /**
     * Show table of approved records based on selected model.
     */
	public function actionIndex($model = null)
	{
		// Map dropdown keys to model classes
		$modelsList = [
			'lma'    => \backend\models\LmaPurchase::class,
			'lma_fm' => \backend\models\LmaFm::class,
			'gasoline' => \backend\models\GasolineImport::class,
			'refinery' => \backend\models\Refinery::class,
			'bioethanol' => \backend\models\BioethanolImports::class,
		];

		$selectedModel = $model;
		$searchModel   = null;
		$dataProvider  = null;

		if ($model && isset($modelsList[$model])) {
			$class = $modelsList[$model];
			$searchClass = $class . 'Search';

			if (class_exists($searchClass)) {
				/** @var \yii\data\ActiveDataProvider $dataProvider */
				$searchModel = new $searchClass();

				// Load GET parameters into search model
				$searchModel->load(Yii::$app->request->queryParams);

				// Get data provider from search model (should include pagination)
				$dataProvider = $searchModel->search(Yii::$app->request->queryParams);

				// Filter statuses
				$dataProvider->query->andWhere(['status' => [10, 20]]);

				// **Optional:** force pagination page size if you want uniform page size
				$dataProvider->pagination->pageSize = 5;
			}
		}

		return $this->render('index', [
			'modelsList'    => $modelsList,
			'selectedModel' => $selectedModel,
			'searchModel'   => $searchModel,
			'dataProvider'  => $dataProvider,
		]);
	}
	 /**
     * Create a record for the selected model.
     */
    public function actionCreate($model, $data)
    {
        $class = $this->getModelClass($model);
        $record = new $class();
        $record->attributes = $data;

        // Assume $data contains company_fkid or similar for company code lookup
        $companyCode = $data['company_code'] ?? null;
        if (!$companyCode) {
            throw new \RuntimeException('Company code is required.');
        }

        // Generate reference dynamically based on model
        $record->ref_num = AmendmentsController::generateReference($companyCode, $class);

        if (!$record->save()) {
            Yii::error('Failed to create record: ' . json_encode($record->errors));
            throw new \RuntimeException('Creation failed');
        }
        return $record->id;
    }
	/**
     * View details for a selected record.
     */
    public function actionView($model, $id)
    {
        $class = $this->getModelClass($model);
        $record = $class::findOne($id);
        if (!$record) {
            throw new NotFoundHttpException('Record not found.');
        }
        return $this->render('view', ['model' => $record]);
    }

	/**
     * Amend an existing application for the selected model.
     */
    public function actionAmend($model, $id)
	{
		$class = $this->getModelClass($model);
		$original = $class::findOne($id);

		if (!$original) {
			throw new NotFoundHttpException('Original application not found.');
		}

		// Create new model for the form
		$newModel = new $class();
		$newModel->attributes = $original->getAttributes(null, ['id']);
		$newModel->original_id = $original->id;
		$newModel->date_of_approval = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');

		if ($newModel->load(Yii::$app->request->post()) && $newModel->validate()) {
			// Mark original as processed
			$original->status = 21;
			$volumeField = property_exists($original, 'lma_purchase_volume')
				? 'lma_purchase_volume'
				: (
					property_exists($original, 'lma_fm_volume')
						? 'lma_fm_volume'
						: (
							property_exists($original, 'gasoline_volume')
								? 'gasoline_volume'
								: (
									property_exists($original, 'refinery_volume')
										? 'refinery_volume'
										: (
											property_exists($original, 'import_volume')
												? 'import_volume'
												: null
										)
								)
						)
				);

			if ($volumeField) {
				$original->$volumeField = 0;
			}
			$original->save(false);
			//$original->save(false);

			// Save new amended record
			$newModel->amended_by = Yii::$app->user->id;
			$companyCode = $original->company_code ?? $original->company->company_code ?? null;
			$newModel->ref_num = self::generateReference($companyCode, $class);
			$newModel->status = 20;
			$newModel->save();

			Yii::$app->session->setFlash('success', 'Record amended successfully.');
			return $this->redirect(['index', 'model' => $model]);
		}

		return $this->render('amend', [
			'model' => $newModel,
			'original' => $original,
		]);
	}

    /**
     * Helper to resolve model class.
     */
    protected function getModelClass($modelKey)
    {
        $map = [
            'lma'     => \backend\models\LmaPurchase::class,
            'lma_fm'  => \backend\models\LmaFm::class,
            'gasoline'  => \backend\models\GasolineImport::class,
            'refinery'  => \backend\models\Refinery::class,
            'bioethanol'  => \backend\models\BioethanolImports::class,
            // Add more mappings here if needed
        ];

        if (!isset($map[$modelKey])) {
            throw new NotFoundHttpException("Unknown model: $modelKey");
        }
        return $map[$modelKey];
    }
	
	/**
	 * Generate a unique reference number based on the selected model.
	 *
	 * @param string $companyCode  Company code (e.g. "ABC")
	 * @param string $modelClass   Fully-qualified model class (e.g. \backend\models\LmaPurchase::class)
	 * @return string              Generated reference (e.g. "ABC-LMA-25-09-0001")
	 */
	public static function generateReference($companyCode, $modelClass)
	{
		$year  = date('y');  // Last two digits of year
		$month = date('m');  // Two-digit month

		// Determine prefix based on model
		switch ($modelClass) {
			case \backend\models\LmaPurchase::class:
				$prefix = 'LMA';
				break;
			case \backend\models\LmaFm::class:
				$prefix = 'LMAFM';
				break;
			case \backend\models\GasolineImport::class:
				$prefix = 'GAS';
				break;
			case \backend\models\Refinery::class:
				$prefix = 'REF';
				break;
			case \backend\models\BioethanolImports::class:
				$prefix = 'BIO';
				break;
			default:
				// Fallback for unknown models
				$prefix = 'GEN'; // or throw an exception if you prefer
				break;
		}

		// Get last reference
		$lastRef = $modelClass::find()
			->where(['like', 'ref_num', "$companyCode-$prefix-$year"])
			->orderBy(['id' => SORT_DESC])
			->one();

		if ($lastRef) {
			$lastNumber = (int) substr($lastRef->ref_num, -4);
			$nextNumber = $lastNumber + 1;
		} else {
			$nextNumber = 1;
		}

		$number = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

		return "$companyCode-$prefix-$year-$month-$number";
	}
}