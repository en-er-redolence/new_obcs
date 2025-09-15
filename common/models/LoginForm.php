<?php
namespace common\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user = null;

    public function rules()
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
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

            // User status: 9 = inactive, 10 = active, 0 = rejected
            if ($user->status == 9) {
                $this->addError($attribute, 'Your account is not yet activated.');
            } elseif ($user->status == 0) {
                $this->addError($attribute, 'Your account has been rejected.');
            }

            // Company validation
            /* $company = $user->companyAssigned;
            if (!$company) {
                $this->addError($attribute, 'No company assigned. Contact administrator.');
            } else {
                if ($company->is_active != 1) {
                    $this->addError($attribute, 'Your assigned company is not active.');
                }

                if ($company->expiration_date && strtotime($company->expiration_date) < time()) {
                    $this->addError($attribute, 'Your company assignment has expired.');
                }
            } */
        }
    }

    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login(
                $this->getUser(),
                $this->rememberMe ? 3600*24*30 : 0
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