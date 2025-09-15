<?php
namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\Url;

class BaseController extends Controller
{
    public function beforeAction($action)
    {
        $allowed = [
            'login', 'signup', 'error', 'request-password-reset', 'reset-password',
            'verify-email', 'resend-verification-email'
        ];

        if (in_array($action->id, $allowed)) {
            return parent::beforeAction($action);
        }

        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Please login first.');
             return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/login']));
			 return false;
        }

        $user = Yii::$app->user->identity;

        if (!$user) {
            Yii::$app->user->logout();
             return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/login']));
			 return false;
        }

        $role = $user->getRole();

        // Only clients need company assignment
        if ($role === 'client' && $user->companyAssigned === null) {
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'No company assigned. Contact admin.');
             return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/login']));
			 return false;
        }

        // Only clients are allowed in frontend
        if (!in_array($role, ['client'])) {
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'Unauthorized. Contact admin.');
             return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/login']));
			 return false;
        }

        return parent::beforeAction($action);
    }
}