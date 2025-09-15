<?php

namespace frontend\models;

use Yii;
use yii\web\UploadedFile;
use common\models\User;
use common\models\Company;
/**
 * This is the model class for table "lma_fm".
 *
 * @property int $id
 * @property int $year
 * @property int $quarter
 * @property int $company_fkid company id of applicant
 * @property float $lma_fm_volume
 * @property string $date_of_filing
 * @property string $date_edited
 * @property int $is_approve
 * @property string $date_received
 * @property string|null $date_of_approval
 * @property string|null $date_of_rejection
 */
class LmaFm extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lma_fm';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_of_approval', 'date_of_rejection'], 'default', 'value' => null],
            [['is_approve'], 'default', 'value' => 0],
            [['year', 'quarter', 'company_fkid', 'lma_fm_volume', 'date_of_filing','upload_lma_fm'], 'required'],
            [['year', 'quarter', 'company_fkid','input_by_fkid'], 'integer'],
            [['lma_fm_volume'], 'number'],
            [['date_of_filing', 'date_edited', 'date_received', 'date_of_approval', 'date_of_rejection','is_approve'], 'safe'],
			
			['upload_lma_fm', 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ref_num', 'Reference No.',
            'year' => 'Year',
            'quarter' => 'Quarter',
            'company_fkid' => 'Company ID',
            'lma_fm_volume' => 'LMA FM Volume',
			'upload_lma_fm' => 'Upload Letter',
			'input_by_fkid' => 'Input By',
            'date_of_filing' => 'Date Of Filing',
            'date_edited' => 'Date Edited',
            'is_approve' => 'Approve (Y/N)',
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
		return $this->hasOne(Company::class, ['id' => 'company_assignment_fkid']);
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
            ->where(['like', 'ref_num', "$companyCode-LMAFM-$year"])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        if ($lastRef) {
            $lastNumber = (int) substr($lastRef->ref_num, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $number = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return "$companyCode-LMAFM-$year-$month-$number";
    }
}
