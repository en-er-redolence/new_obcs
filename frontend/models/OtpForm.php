<?php
namespace frontend\models;

use yii\base\Model;

class OtpForm extends Model
{
    public $otp;

    public function rules()
    {
        return [
            [['otp'], 'required'],
            ['otp', 'integer'],
            ['otp', 'string', 'length' => 6],
        ];
    }
}