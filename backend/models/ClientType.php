<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "client_type".
 *
 * @property int $id
 * @property string $client_type_name
 * @property string $client_type_code
 */
class ClientType extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'client_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_type_name', 'client_type_code'], 'required'],
            [['client_type_name', 'client_type_code'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'client_type_name' => 'Client Type Name',
            'client_type_code' => 'Client Type Code',
        ];
    }

}
