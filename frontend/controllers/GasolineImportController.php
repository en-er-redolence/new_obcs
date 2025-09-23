<?php

namespace frontend\controllers;

use Yii;
use frontend\models\GasolineImport;
use frontend\models\GasolineImportSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * GasolineImportController implements the CRUD actions for GasolineImport model.
 */
class GasolineImportController extends BaseController
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all GasolineImport models.
     * @return string
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }

        $user = Yii::$app->user->identity;
		$role = $user->getRole();
        // Exempt admin from company assignment check
        if ($role !== 'admin' && $user->companyAssigned === null) {
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'No company assigned yet, contact the administrator.');
            return $this->redirect(['/site/login']);
        }

        $searchModel = new GasolineImportSearch();
        $company_assigned = $user->company_assignment_fkid;

        $dataProvider = $searchModel->search(
            $this->request->queryParams,
            $company_assigned
        );
		$dataProvider->pagination->pageSize = 5;
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single GasolineImport model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new GasolineImport model.
     * @param int|null $year
     * @param int|null $quarter
     * @param float|null $gasoline_volume
     * @return string|\yii\web\Response
     */
    public function actionCreate($year = null, $quarter = null, $gasoline_volume = null)
    {
        $model = new GasolineImport();

        if ($year !== null) $model->year = $year;
        if ($quarter !== null) $model->quarter = $quarter;
        if ($gasoline_volume !== null) $model->gasoline_volume = $gasoline_volume;

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->date_of_filing = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');
            $model->company_fkid = Yii::$app->user->identity->company_assignment_fkid;
            $model->input_by_fkid = Yii::$app->user->id;
			$model->is_approve = 1;

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Gasoline import record successfully created.');
                return $this->redirect(['index']); // redirect to index after creation
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing GasolineImport model.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Gasoline import record successfully updated.');
            return $this->redirect(['index']); // redirect to index after update
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing GasolineImport model.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Gasoline import record successfully deleted.');
        return $this->redirect(['index']);
    }

    /**
     * Finds the GasolineImport model based on its primary key value.
     * @param int $id ID
     * @return GasolineImport the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = GasolineImport::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}