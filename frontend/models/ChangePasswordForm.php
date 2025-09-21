<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User; // Assuming your User model is in this namespace
use yii\web\IdentityInterface;

class ChangePasswordForm extends Model
{
    public $currentPassword;
    public $newPassword;
    public $repeatNewPassword;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['currentPassword', 'newPassword', 'repeatNewPassword'], 'required'],
            ['newPassword', 'string', 'min' => 6],
            ['repeatNewPassword', 'compare', 'compareAttribute' => 'newPassword', 'message' => "Passwords don't match"],
            ['currentPassword', 'validateCurrentPassword'],
        ];
    }

    /**
     * Validates the current password.
     * This method serves as a custom validation rule.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the parameters given in the rule
     */
    public function validateCurrentPassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = User::findOne(Yii::$app->user->id);
            if (!$user || !Yii::$app->security->validatePassword($this->currentPassword, $user->password_hash)) {
                $this->addError($attribute, 'Incorrect current password.');
            }
        }
    }
}