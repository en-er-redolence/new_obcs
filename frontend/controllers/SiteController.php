<?php
namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;
use common\models\LoginForm;
use common\models\User;
use frontend\models\SignupForm;
use frontend\models\ContactForm;
use frontend\models\BioethanolImports;
use frontend\models\GasolineImport;
use frontend\models\LmaPurchase;
use frontend\models\LmaFm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use yii\web\Response;
use yii\web\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use yii\base\InvalidArgumentException;
use yii\captcha\CaptchaAction;
use frontend\models\ChangePasswordForm;


/* if (session_status() === PHP_SESSION_NONE) {
	session_start();
} */
class SiteController extends Controller
{
	public $layout = 'main';

   public function behaviors()
	{
		return [
			'access' => [
				'class' => \yii\filters\AccessControl::class,
				'rules' => [
					[
						'actions' => ['captcha'],
						'allow' => true,
						'roles' => ['?', '@'],
					],
					[
						'actions' => [
							'login', 'otp', 'signup', 'error',
							'request-password-reset', 'reset-password',
							'verify-email', 'resend-verification-email'
						],
						'allow' => true,
						'roles' => ['?'], // guests can access OTP now
					],
					[
						'allow' => true,
						'roles' => ['@'], // logged-in users
					],
				],
			],
		];
	}
	public function actions()
	{
		return [
			'error' => [
				'class' => \yii\web\ErrorAction::class,
			],
		   /*  'captcha' => [
				'class' => 'yii\captcha\CaptchaAction',
				//'fixedVerifyCode' => 'testme',
				 'minLength' => 4,
				'maxLength' => 6,
				'offset' => 4,
				'height' => 50,
				'width' => 150,
				//'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
			], */
		];
	}

	public function beforeAction($action)
	{
		// Skip checks for captcha action to avoid 403 errors
		if ($action->id === 'captcha') {
			return parent::beforeAction($action);
		}

		if (!Yii::$app->user->isGuest) {
			// Your existing user and company checks here...

			$user = \common\models\User::find()
				->with('companyAssigned')
				->where(['id' => Yii::$app->user->id])
				->one();

			Yii::$app->user->identity = $user;
			$role = $user->getRole();

			if ($user->status == 9) {
				Yii::$app->user->logout();
				Yii::$app->session->setFlash('error', 'Your account is inactive.');
				return $this->redirect(['login']);
			} elseif ($user->status == 0) {
				Yii::$app->user->logout();
				Yii::$app->session->setFlash('error', 'Your registration has been rejected.');
				return $this->redirect(['login']);
			}

			$company = $user->companyAssigned;
			if (!$company && in_array($role, ['admin', 'superadmin'])) {
				Yii::$app->user->logout();
				Yii::$app->session->setFlash('error', 'No company assigned. Contact administrator.');
				return $this->redirect(['login']);
			}

			if ($company->is_active != 1) {
				Yii::$app->user->logout();
				Yii::$app->session->setFlash('error', 'Your assigned company is not active.');
				return $this->redirect(['login']);
			}
		}

		return parent::beforeAction($action);
	}
	
	//the actionIndex for blank index
	/* public function actionIndex()
	{
		if (Yii::$app->user->isGuest) {
			return $this->redirect(['login']);
		}

		$user = Yii::$app->user->identity;
		$role = $user->getRole();

		if (in_array($role, ['admin', 'superadmin'])) {
			return $this->redirect('/obcs/oimb-admin/site/index');
		}

		return $this->render('index', [
			'user' => $user,
			'company' => $user->companyAssigned,
		]);
	} */
	
	public function actionIndex()
	{
		if (Yii::$app->user->isGuest) {
			return $this->redirect(['login']);
		}

		$user = Yii::$app->user->identity;
		$role = $user->getRole();

		if (in_array($role, ['admin', 'superadmin'])) {
			return $this->redirect('/obcs/oimb-admin/site/index');
		}

		$companyId = $user->companyAssigned->id ?? null;

		// Filters
		$currentYear = date('Y');
		$years = range($currentYear, $currentYear - 5);
		$quarters = [
			1 => 'Q1 (Jan–Mar)',
			2 => 'Q2 (Apr–Jun)',
			3 => 'Q3 (Jul–Sep)',
			4 => 'Q4 (Oct–Dec)',
		];

		$selectedYear = Yii::$app->request->get('year', $currentYear);
		$selectedQuarter = Yii::$app->request->get('quarter', 'all'); // "all" means all quarters

		$models = [
			'BioethanolImports' => ['class' => \frontend\models\BioethanolImports::class, 'volume' => 'import_volume'],
			'GasolineImport' => ['class' => \frontend\models\GasolineImport::class, 'volume' => 'gasoline_volume'],
			'LmaPurchase' => ['class' => \frontend\models\LmaPurchase::class, 'volume' => 'lma_purchase_volume'],
			'LmaFm' => ['class' => \frontend\models\LmaFm::class, 'volume' => 'lma_fm_volume'],
		];

		$chartData = [];

		if ($selectedQuarter === 'all') {
			// LINE CHART → grouped per quarter
			foreach ($quarters as $q => $label) {
				foreach ($models as $name => $info) {
					$sum = $info['class']::find()
						->select(['SUM('.$info['volume'].') AS total_volume'])
						->where(['year' => $selectedYear, 'quarter' => $q])
						->andWhere(['company_fkid' => $companyId])
						->andWhere(['status' => [10, 20]])
						->scalar() ?: 0;

					$chartData[$name][$label] = (float)$sum;
				}
			}
		} else {
			// BAR CHART → X-axis = models
			foreach ($models as $name => $info) {
				$sum = $info['class']::find()
					->select(['SUM('.$info['volume'].') AS total_volume'])
					->where(['year' => $selectedYear, 'quarter' => $selectedQuarter])
					->andWhere(['company_fkid' => $companyId])
					->andWhere(['status' => [10, 20]])
					->scalar() ?: 0;

				$chartData[$name] = (float)$sum;
			}
		}

		// STATUS GRID (database values: 20,21,0,9,10)
		$statusFields = [20,21,0,9,10];
		$statusGrid = [];

		foreach ($statusFields as $status) {
			$count = 0;
			foreach ($models as $name => $info) {
				$query = $info['class']::find()
					->where(['year' => $selectedYear])
					->andWhere(['company_fkid' => $companyId]);

				if ($selectedQuarter !== 'all') {
					$query->andWhere(['quarter' => $selectedQuarter]);
				}

				// Count rows where status matches current status field
				$query->andWhere(['status' => $status]);

				$count += $query->count();
			}
			$statusGrid[$status] = $count;
		}
		return $this->render('index', [
			'user' => $user,
			'company' => $user->companyAssigned,
			'years' => $years,
			'quarters' => $quarters,
			'selectedYear' => $selectedYear,
			'selectedQuarter' => $selectedQuarter,
			'chartData' => $chartData,
			'statusGrid' => $statusGrid,
		]);
	}

	public function actionLogin()
	{
		$this->layout = 'blank';

		if (!Yii::$app->user->isGuest) {
			return $this->redirect(['index']);
		}

		$model = new \common\models\LoginForm();

		// Generate math captcha
		if (Yii::$app->request->isGet) {
			$a = rand(1, 10);
			$b = rand(1, 10);
			Yii::$app->session->set('math_captcha_a', $a);
			Yii::$app->session->set('math_captcha_b', $b);
			Yii::$app->session->set('math_captcha_answer', $a + $b);
		} else {
			$a = Yii::$app->session->get('math_captcha_a');
			$b = Yii::$app->session->get('math_captcha_b');
		}

		if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			$user = $model->getUser();
			$role = $user->getRole();

			// --- Company & status checks before OTP ---
			if ($user->status == 9) {
				Yii::$app->session->setFlash('error','Your account is inactive.');
				return $this->redirect(['login']);
			}
			if ($user->status == 0) {
				Yii::$app->session->setFlash('error','Your account has been rejected.');
				return $this->redirect(['login']);
			}

			$company = $user->companyAssigned;
			if ($role === 'client') {
				if (!$company) {
					Yii::$app->session->setFlash('error','No company assigned. Contact administrator.');
					return $this->redirect(['login']);
				}
				if ($company->is_active != 1) {
					Yii::$app->session->setFlash('error','Your assigned company is not active.');
					return $this->redirect(['login']);
				}
				if ($company->expiration_date && strtotime($company->expiration_date) < time()) {
					Yii::$app->session->setFlash('error','Your company assignment has expired.');
					return $this->redirect(['login']);
				}
			}

			// --- Generate OTP ---
			$otp = random_int(100000, 999999);
			$session = Yii::$app->session;
			$session->set('pendingUserId', $user->id);
			$session->set('pendingRole', $role);
			$session->set('pendingOTP', $otp);

			Yii::$app->mailer->compose()
				->setTo($user->email)
				->setSubject('Your Login OTP')
				->setTextBody("Your OTP is: {$otp}")
				->send();

			// --- Redirect to OTP page ---
			return $this->redirect(Yii::$app->urlManager->createAbsoluteUrl(['site/otp']));
		}

		$model->password = '';
		return $this->render('login', [
			'model' => $model,
			'captchaA' => $a,
			'captchaB' => $b,
		]);
	}

	public function actionLogout()
	{
		Yii::$app->user->logout();
		return $this->goHome();
	}

	public function actionSignup()
	{
		$model = new SignupForm();
		$model->created_at = date('Y-m-d H:i:s');

		if ($model->load(Yii::$app->request->post())) {
			$model->upload_authorization = UploadedFile::getInstance($model, 'upload_authorization');
			if ($user = $model->signup()) {
				Yii::$app->session->setFlash('success', 'Registration successful! Wait for approval email.');
				return $this->redirect(['login']);
			} else {
				Yii::error($model->getErrors(), 'signup');
			}
		}

		return $this->render('signup', ['model' => $model]);
	}

	public function actionContact()
	{
		$model = new ContactForm();
		if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
				Yii::$app->session->setFlash('success', 'Thank you for contacting us.');
			} else {
				Yii::$app->session->setFlash('error', 'Error sending message.');
			}
			return $this->refresh();
		}

		return $this->render('contact', ['model' => $model]);
	}

	public function actionAbout()
	{
		return $this->render('about');
	}

	public function actionRequestPasswordReset()
	{
		$this->layout = 'blank';
		$model = new PasswordResetRequestForm();

		if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			if ($model->sendEmail()) {
				Yii::$app->session->setFlash('success', 'Check your email for instructions.');
				return $this->goHome();
			}
			Yii::$app->session->setFlash('error', 'Unable to reset password for this email.');
		}

		return $this->render('requestPasswordResetToken', ['model' => $model]);
	}

	public function actionResetPassword($token)
	{
		try {
			$model = new ResetPasswordForm($token);
		} catch (InvalidArgumentException $e) {
			throw new BadRequestHttpException($e->getMessage());
		}

		if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
			Yii::$app->session->setFlash('success', 'New password saved.');
			return $this->goHome();
		}

		return $this->render('resetPassword', ['model' => $model]);
	}

	public function actionVerifyEmail($token)
	{
		try {
			$model = new VerifyEmailForm($token);
		} catch (InvalidArgumentException $e) {
			throw new BadRequestHttpException($e->getMessage());
		}

		if ($model->verifyEmail()) {
			Yii::$app->session->setFlash('success', 'Email confirmed!');
			return $this->goHome();
		}

		Yii::$app->session->setFlash('error', 'Unable to verify your account.');
		return $this->goHome();
	}

	public function actionResendVerificationEmail()
	{
		$model = new ResendVerificationEmailForm();

		if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			if ($model->sendEmail()) {
				Yii::$app->session->setFlash('success', 'Check your email for instructions.');
				return $this->goHome();
			}
			Yii::$app->session->setFlash('error', 'Unable to resend verification email.');
		}

		return $this->render('resendVerificationEmail', ['model' => $model]);
	}

	// Chart & Excel examples
	public function actionChartData()
	{
		Yii::$app->response->format = Response::FORMAT_JSON;
		return [
			'labels' => ['Jan','Feb','Mar','Apr','May','Jun'],
			'datasets' => [[
				'label'=>'Dataset','backgroundColor'=>'rgba(54,162,235,0.5)',
				'borderColor'=>'rgba(54,162,235,1)','borderWidth'=>1,
				'data'=>[12,19,3,5,2,3]
			]]
		];
	}

	public function actionExportExcel()
	{
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$labels = ['Jan','Feb','Mar','Apr','May','Jun'];
		$data = [12,19,3,5,2,3];

		$sheet->setCellValue('A1','Month');
		$sheet->setCellValue('B1','Value');

		foreach($labels as $i=>$label){
			$row=$i+2;
			$sheet->setCellValue('A'.$row,$label);
			$sheet->setCellValue('B'.$row,$data[$i]);
		}

		$filename='chart_data_'.date('Y-m-d_H-i-s').'.xlsx';
		Yii::$app->response->headers->set('Content-Type','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		Yii::$app->response->headers->set('Content-Disposition',"attachment; filename=\"$filename\"");
		Yii::$app->response->format=Response::FORMAT_RAW;

		$writer=new Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	public function actionCalculate()
	{
		$quarter = Yii::$app->request->get('quarter');
		// calculation logic here
	}
	
	public function actionChangePassword()
	{
		$model = new ChangePasswordForm();
		if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			$user = Yii::$app->user->identity;
			$user->password_hash = Yii::$app->security->generatePasswordHash($model->newPassword);
			if ($user->save()) {
				Yii::$app->session->setFlash('success', 'Password changed successfully!');
				return $this->redirect(['index']); // Redirect to user profile or another page
			} else {
				Yii::$app->session->setFlash('error', 'There was an error saving the new password.');
			}
		}

		return $this->render('change-password', [
			'model' => $model,
		]);
	}
	
	//This is for the OTP Generation
	public function actionOtp()
	{
		$this->layout = 'blank';
		$session = Yii::$app->session;
		$pendingUserId = $session->get('pendingUserId');
		$pendingRole   = $session->get('pendingRole');
		$pendingOTP    = $session->get('pendingOTP');

		if (!$pendingUserId || !$pendingOTP) {
			Yii::$app->session->setFlash('error','Session expired. Please login again.');
			return $this->redirect(Yii::$app->urlManager->createAbsoluteUrl(['site/login']));
		}

		$model = new \frontend\models\OtpForm();

		if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			if ($model->otp == $pendingOTP) {
				$user = \common\models\User::findOne($pendingUserId);
				Yii::$app->user->login($user);

				// Clear pending session
				$session->remove('pendingUserId');
				$session->remove('pendingRole');
				$session->remove('pendingOTP');

				// Redirect based on role
				if (in_array($pendingRole, ['admin','superadmin'])) {
					return $this->redirect('/obcs/oimb-admin/site/index');
				}

				return $this->redirect(['index']); // client dashboard
			} else {
				Yii::$app->session->setFlash('error','Invalid OTP. Please try again.');
			}
		}

		return $this->render('otp', ['model'=>$model]);
	}
	
	//export graph data 
	public function actionExportCsv()
	{
		if (Yii::$app->user->isGuest) {
			return $this->redirect(['login']);
		}

		$user = Yii::$app->user->identity;
		$companyId = $user->companyAssigned->id;
		$companyCode = $user->companyAssigned->company_code;

		$selectedYear = Yii::$app->request->get('year', date('Y'));
		$selectedQuarter = Yii::$app->request->get('quarter', 'all');

		$models = [
			'BioethanolImports' => ['class' => \frontend\models\BioethanolImports::class, 'volume' => 'import_volume'],
			'GasolineImport' => ['class' => \frontend\models\GasolineImport::class, 'volume' => 'gasoline_volume'],
			'LmaPurchase' => ['class' => \frontend\models\LmaPurchase::class, 'volume' => 'lma_purchase_volume'],
			'LmaFm' => ['class' => \frontend\models\LmaFm::class, 'volume' => 'lma_fm_volume'],
		];

		$statusFilter = [10, 20]; // only approved/pending

		$csvData = [];

		foreach ($models as $alias => $info) {
			$class = $info['class'];
			$field = $info['volume'];

			$query = $class::find()
				->select(['year', 'quarter', "SUM($field) as total_volume"])
				->where(['year' => $selectedYear])
				->andWhere(['company_fkid' => $companyId])
				->andWhere(['status' => $statusFilter])
				->groupBy(['year', 'quarter']);

			if ($selectedQuarter !== 'all') {
				$query->andWhere(['quarter' => $selectedQuarter]);
			}

			$rows = $query->asArray()->all();

			// if all quarters, fill missing quarters with 0
			if ($selectedQuarter === 'all') {
				$quarterTotals = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
				foreach ($rows as $row) {
					$quarterTotals[$row['quarter']] = $row['total_volume'];
				}
				foreach ($quarterTotals as $q => $total) {
					$csvData[] = [$alias, $selectedYear, 'Q' . $q, $total];
				}
			} else {
				foreach ($rows as $row) {
					$csvData[] = [$alias, $row['year'], 'Q' . $row['quarter'], $row['total_volume']];
				}
			}
		}

		$filename = $companyCode.'_dashboard_data_' . date('Y-m-d_His') . '.csv';

		$fp = fopen('php://temp', 'r+');
		fprintf($fp, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM for Excel
		fputcsv($fp, ['Model', 'Year', 'Quarter', 'Total Volume']);

		foreach ($csvData as $row) {
			fputcsv($fp, $row);
		}

		rewind($fp);
		$content = stream_get_contents($fp);
		fclose($fp);

		return Yii::$app->response->sendContentAsFile($content, $filename, [
			'mimeType' => 'text/csv',
			'inline' => false,
		]);
	}
}