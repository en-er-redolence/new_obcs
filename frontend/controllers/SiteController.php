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
				'class' => AccessControl::class,
				// 'only' => ['logout', 'captcha'],  // Remove this line
				'rules' => [
					[
						'actions' => ['captcha'],
						'allow' => true,
						'roles' => ['?', '@'],  // Allow guests and logged-in users
					],
					[
						'actions' => [
							'login', 'signup', 'error', 
							'request-password-reset', 'reset-password', 
							'verify-email', 'resend-verification-email'
						],
						'allow' => true,
						'roles' => ['?'], // guests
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

        return $this->render('index', [
            'user' => $user,
            'company' => $user->companyAssigned,
        ]);
    }

	/* public function actionLogin()
	{
		$this->layout = 'blank';

		if (!Yii::$app->user->isGuest) {
			return $this->redirect(['index']);
		}

		$model = new \common\models\LoginForm();
		
		
		$a = rand(1, 10);
		$b = rand(1, 10);
		Yii::$app->session->set('math_captcha_answer', $a + $b);
			
		$userInput = Yii::$app->request->post('math_captcha');
        $correctAnswer = Yii::$app->session->get('math_captcha_answer');
		
		if (!$model->hasErrors() && $model->load(Yii::$app->request->post()) && $model->validate() && $model->login()) {
			$user = Yii::$app->user->identity;
			$role = $user->getRole();

			// Admin and superadmin bypass company checks
			if (in_array($role, ['admin', 'superadmin'])) {
				return $this->redirect('/obcs/oimb-admin/site/index');
			}

			// Only clients require company validation
			if ($role === 'client') {
				$company = $user->companyAssigned;

				if (!$company) {
					Yii::$app->user->logout();
					Yii::$app->session->setFlash('error', 'No company assigned. Contact administrator.');
					return $this->redirect(['login']);
				}

				if ($company->is_active == 0) {
					Yii::$app->user->logout();
					Yii::$app->session->setFlash('error', 'Your assigned company is not active.');
					return $this->redirect(['login']);
				}

				if ($company->expiration_date && strtotime($company->expiration_date) < time()) {
					Yii::$app->user->logout();
					Yii::$app->session->setFlash('error', 'Your company assignment has expired.');
					return $this->redirect(['login']);
				}
			}

			// All checks passed, go to index
			return $this->redirect(['index']);
		}

		$model->password = '';
		return $this->render('login', [
					'model' => $model,
					'captchaA' => $a,
					'captchaB' => $b,
				]);
	} */
	
	public function actionLogin()
	{
		$this->layout = 'blank';

		if (!Yii::$app->user->isGuest) {
			return $this->redirect(['index']);
		}

		$model = new \common\models\LoginForm();

		if (Yii::$app->request->isGet) {
			// Generate new captcha numbers and store in session
			$a = rand(1, 10);
			$b = rand(1, 10);
			Yii::$app->session->set('math_captcha_a', $a);
			Yii::$app->session->set('math_captcha_b', $b);
			Yii::$app->session->set('math_captcha_answer', $a + $b);
		} else {
			// For POST, retrieve a and b to re-display
			$a = Yii::$app->session->get('math_captcha_a');
			$b = Yii::$app->session->get('math_captcha_b');
		}

		if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->login()) {
			$user = Yii::$app->user->identity;
			$role = $user->getRole();

			if (in_array($role, ['admin', 'superadmin'])) {
				return $this->redirect('/obcs/oimb-admin/site/index');
			}

			if ($role === 'client') {
				$company = $user->companyAssigned;

				if (!$company) {
					Yii::$app->user->logout();
					Yii::$app->session->setFlash('error', 'No company assigned. Contact administrator.');
					return $this->redirect(['login']);
				}

				if ($company->is_active == 0) {
					Yii::$app->user->logout();
					Yii::$app->session->setFlash('error', 'Your assigned company is not active.');
					return $this->redirect(['login']);
				}

				if ($company->expiration_date && strtotime($company->expiration_date) < time()) {
					Yii::$app->user->logout();
					Yii::$app->session->setFlash('error', 'Your company assignment has expired.');
					return $this->redirect(['login']);
				}
			}

			return $this->redirect(['index']);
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
}