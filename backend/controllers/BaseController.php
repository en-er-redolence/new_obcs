<?php
namespace backend\controllers;

use Yii;
use yii\web\Controller;

class BaseController extends Controller
{
    public function beforeAction($action)
    {
        $allowed = ['login', 'error'];
        if (in_array($action->id, $allowed)) {
            return parent::beforeAction($action);
        }

        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Please login first.');
            Yii::$app->response->redirect(
                Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/index'])
            )->send();
            return false;
        }

        if (Yii::$app->user->identity->user_type !== 'admin') {
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'Unauthorized. Contact admin.');
            Yii::$app->response->redirect(
                Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/index'])
            )->send();
            return false;
        }

        return parent::beforeAction($action);
    }
}