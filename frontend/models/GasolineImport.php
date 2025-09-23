<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;
use common\models\User;
use common\models\Company;

/**
 * This is the model class for table "gasoline_import".
 *
 * @property int $id
 * @property int $year
 * @property int $quarter
 * @property int $company_fkid
 * @property float $gasoline_volume
 * @property int $input_by_fkid
 * @property string $date_of_filing
 * @property string|null $date_edited
 * @property int $is_approve
 * @property string|null $ref_num
 * @property string|null $date_received
 * @property string|null $date_of_approval
 * @property string|null $date_of_rejection
 */
class GasolineImport extends ActiveRecord
{
    public static function tableName()
    {
        return 'gasoline_import';
    }

    public function rules()
    {
        return [
            [['year', 'quarter', 'company_fkid', 'gasoline_volume', 'input_by_fkid', 'date_of_filing'], 'required'],
            [['year', 'quarter', 'company_fkid', 'input_by_fkid', 'is_approve'], 'integer'],
            [['gasoline_volume'], 'number'],
            [['date_of_filing', 'date_edited', 'date_received', 'date_of_approval', 'date_of_rejection','status'], 'safe'],
            [['ref_num'], 'string', 'max' => 255],
            [['is_approve'], 'default', 'value' => 0],
            [['date_edited', 'ref_num', 'date_received', 'date_of_approval', 'date_of_rejection'], 'default', 'value' => null],
            [['year', 'quarter'], 'validateYearQuarter'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'year' => 'Year',
            'quarter' => 'Quarter',
            'gasoline_volume' => 'Gasoline Volume',
            'input_by_fkid' => 'Input By',
            'date_of_filing' => 'Date Of Filing',
            'date_edited' => 'Date Edited',
            'is_approve' => 'Approved (Y/N)',
            'ref_num' => 'Reference Number',
            'date_received' => 'Date Received',
            'date_of_approval' => 'Date Of Approval',
            'date_of_rejection' => 'Date Of Rejection',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'input_by_fkid']);
    }

    public function getCompanyAssigned()
    {
        return $this->hasOne(Company::class, ['id' => 'company_fkid']);
    }

    public function validateYearQuarter($attribute, $params)
    {
        if (!empty($this->year) && empty($this->quarter)) {
            $this->addError('quarter', 'Quarter must be provided if Year is set.');
        }
        if (empty($this->year) && !empty($this->quarter)) {
            $this->addError('year', 'Year must be provided if Quarter is set.');
        }
    }

    public function beforeSave($insert)
    {
        if ($insert) {
            $this->ref_num = self::generateReference(Yii::$app->user->identity->companyAssigned->company_code);
        }

        return parent::beforeSave($insert);
    }

    /**
     * Generate a reference number in format: CompanyCode-GAS-YY-MM-xxxx
     * Sequence resets every year.
     */
    public static function generateReference($companyCode)
    {
        $year = date('y');  // last 2 digits
        $month = date('m'); // month with leading zero

        $lastRef = self::find()
            ->where(['like', 'ref_num', "$companyCode-GAS-$year"])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        if ($lastRef) {
            $lastNumber = (int) substr($lastRef->ref_num, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $number = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return "$companyCode-GAS-$year-$month-$number";
    }
}