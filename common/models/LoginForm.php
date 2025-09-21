<?php
namespace common\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;
    public $math_captcha;

    private $_user = null;

    public function rules()
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
            ['math_captcha', 'required', 'message' => 'Please answer the CAPTCHA question.'],
            ['math_captcha', 'validateMathCaptcha'],
        ];
    }

    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Incorrect username or password.');
                return;
            }

            if ($user->status == 9) {
                $this->addError($attribute, 'Your account is not yet activated.');
            } elseif ($user->status == 0) {
                $this->addError($attribute, 'Your account has been rejected.');
            }
        }
    }

    public function validateMathCaptcha($attribute, $params)
    {
        $answer = Yii::$app->session->get('math_captcha_answer');
        if ((int)$this->$attribute !== (int)$answer) {
            $this->addError($attribute, 'Incorrect answer to the CAPTCHA question.');
        }
    }

    public function login()
    {
        if ($this->validate()) {
            // Clear captcha after successful login
            Yii::$app->session->remove('math_captcha_answer');
            Yii::$app->session->remove('math_captcha_a');
            Yii::$app->session->remove('math_captcha_b');

            return Yii::$app->user->login(
                $this->getUser(),
                $this->rememberMe ? 3600 * 24 * 30 : 0
            );
        }
        return false;
    }

    protected function getUser()
    {
        if ($this->_user === null) {
            $this->_user = \common\models\User::find()
                ->where(['username' => $this->username])
                ->with('companyAssigned')
                ->one();
        }
        return $this->_user;
    }
}