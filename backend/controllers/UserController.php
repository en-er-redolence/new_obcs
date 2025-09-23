<?php

namespace backend\controllers;

use Yii;
use backend\models\User;
use backend\models\UserSearch;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\helpers\FileHelper;
use yii\helpers\ArrayHelper;
use backend\models\Company;
use backend\models\ChangePasswordForm;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller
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
						'reject' => ['POST'], 
                    ],
                ],
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'allow' => true,
                            'roles' => ['@'], // ✅ means logged-in users
                        ],
                    ],
                ],
            ]
        );
    }


    /**
     * Lists all User models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single User model.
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
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
	public function actionCreate()
	{
		// Ensure only username 'admin' can create new admin accounts
		if (Yii::$app->user->isGuest || Yii::$app->user->identity->username !== 'admin') {
			throw new \yii\web\ForbiddenHttpException('You are not allowed to create admin accounts.');
		}

		$model = new User();
		$model->setScenario('create');
		$model->status = 10;
		if ($model->load(Yii::$app->request->post()) && $model->save()) {
			// Assign admin role automatically
			$auth = Yii::$app->authManager;
			$adminRole = $auth->getRole('admin');
			if ($adminRole) {
				$auth->assign($adminRole, $model->id);
			}
			Yii::$app->session->setFlash('success', 'User created and assigned as admin.');
			return $this->redirect(['view', 'id' => $model->id]);
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
	public function actionUpdate($id)
	{
		$model = $this->findModel($id);
		$user = $model; // use the whole model, not just ID

		if ($this->request->isPost && $model->load($this->request->post())) {
			if ($model->company_assignment_fkid !== null) {
				$model->status = 10;
			}

			if ($model->save()) {

				// Absolute login URL pointing to FRONTEND
				$loginUrl = Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/login']);

				// Send approval email to the user being updated
				$ok = Yii::$app->mailer->compose(
						['html' => 'registrationApproved-html', 'text' => 'registrationApproved-text'],
						['user' => $user, 'loginUrl' => $loginUrl]
					)
					->setFrom(['no-reply@yourdomain.com' => 'OBCS System']) // ✅ important
					->setTo($user->email)
					->setSubject('Your account has been approved')
					->send();

				Yii::$app->session->setFlash(
					$ok ? 'success' : 'warning',
					$ok ? 'User approved and email sent.' : 'User approved, but email failed to send.'
				);

				return $this->redirect(['index']);
			}
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}
	/* public function actionReject($id)
	{
		$model = $this->findModel($id);
		$model->status = 0; // mark as rejected
		if ($model->save(false)) {
			Yii::$app->session->setFlash('info', 'User has been rejected.');
		} else {
			Yii::$app->session->setFlash('error', 'Failed to reject user.');
		}
		return $this->redirect(['index']);
	} */
    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
   /*  public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    } */

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	
	//Download authorization function
	public function actionDownloadAuthorization($filename)
	{
		
		if (Yii::$app->user->isGuest || !Yii::$app->user->can('admin')) {
			throw new \yii\web\ForbiddenHttpException("You are not allowed to download this file.");
		}
		// check security
		if (strpos($filename, '..') !== false || basename($filename) !== $filename) {
			throw new \yii\web\BadRequestHttpException("Invalid file name.");
		}

		$filePath = Yii::getAlias('@common/uploads/' . $filename);

		if (!file_exists($filePath)) {
			throw new \yii\web\NotFoundHttpException("File not found.");
		}

		// Optional: Add access control here (check if user is admin or file owner)

		return Yii::$app->response->sendFile($filePath, $filename);
	}
	
	//Extract All users
	public function actionExportCsv()
	{
		$users = User::find()->all();

		$filename = 'OBCS_users_' . date('Y-m-d_His') . '.csv';

		// open temp memory stream
		$fp = fopen('php://temp', 'r+');

		// write UTF-8 BOM for Excel
		fprintf($fp, chr(0xEF).chr(0xBB).chr(0xBF));

		// write CSV header row
		fputcsv($fp, ['ID', 'Username','Fullname', 'Email', 'Contact Number','Company','Status', 'Created At']);

		foreach ($users as $user) {
			fputcsv($fp, [
				$user->id,
				$user->username,
				$user->fullname,
				$user->email,
				$user->contact_number,
				$user->company,
				$user->status,
				Yii::$app->formatter->asDatetime($user->created_at),
			]);
		}

		rewind($fp);
		$content = stream_get_contents($fp);
		fclose($fp);

		return Yii::$app->response->sendContentAsFile($content, $filename, [
			'mimeType' => 'text/csv',
			'inline' => false, // force download
		]);
	}
	
	//Change Password Controller
	public function actionChangePassword()
    {
        $model = new ChangePasswordForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $user = Yii::$app->user->identity;
            $user->password_hash = Yii::$app->security->generatePasswordHash($model->newPassword);
            if ($user->save()) {
                Yii::$app->session->setFlash('success', 'Password changed successfully!');
                return $this->redirect(['view', 'id' => $user->id]); // Redirect to user profile or another page
            } else {
                Yii::$app->session->setFlash('error', 'There was an error saving the new password.');
            }
        }

        return $this->render('change-password', [
            'model' => $model,
        ]);
    }
	
	//Count number of registered users under a company
	public function actionCheckCompanyUsers($companyId)
	{
		Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
		$count = User::find()
			->where(['company_assignment_fkid' => $companyId, 'status' => 10]) // approved status
			->count();
		return ['count' => $count];
	}
	
	//reject registration function
	public function actionReject($id)
	{
		Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
		$model = $this->findModel($id);
		$reason = Yii::$app->request->post('reason');

		if (!$reason) {
			return ['success'=>false,'message'=>'Reason is required'];
		}

		$model->status = 0; // rejected status
		$model->rejection_reason = $reason;
		if ($model->save(false)) {
			Yii::$app->mailer->compose()
				->setTo($model->email)
				->setSubject('Registration Rejected')
				->setTextBody("Your registration has been rejected.\nReason: {$reason}")
				->send();

			return ['success'=>true,'message'=>'Rejection email sent successfully.'];
		}
		return ['success'=>false,'message'=>'Failed to reject user.'];
	}

}
