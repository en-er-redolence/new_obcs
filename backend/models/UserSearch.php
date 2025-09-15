<?php

namespace backend\models;

use Yii; // <-- Add this
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\User;

class UserSearch extends User
{
    public $role;
    public $company_name;

    public function rules()
    {
        return [
            [['id', 'status', 'created_at', 'updated_at', 'company_assignment_fkid'], 'integer'],
            [
                [
                    'username', 'fullname', 'company', 'position', 'upload_authorization',
                    'auth_key', 'password_hash', 'password_reset_token', 'email',
                    'verification_token', 'company_assignment', 'role'
                ],
                'safe'
            ],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $formName = null)
    {
        $query = User::find()->joinWith('assignedCompany');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 5],
            'sort' => ['defaultOrder' => ['company_assignment_fkid' => SORT_ASC]],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // 🔎 Strict filter by directly assigned role only
        if ($this->role) {
            $query->join(
                'LEFT JOIN',
                'auth_assignment',
                'auth_assignment.user_id = user.id'
            )->andWhere(['auth_assignment.item_name' => $this->role]);
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'company_assignment_fkid' => $this->company_assignment_fkid,
        ]);

        $query->andFilterWhere(['like', 'username', $this->username])
            ->andFilterWhere(['like', 'fullname', $this->fullname])
            ->andFilterWhere(['like', 'company', $this->company])
            ->andFilterWhere(['like', 'position', $this->position])
            ->andFilterWhere(['like', 'upload_authorization', $this->upload_authorization])
            ->andFilterWhere(['like', 'auth_key', $this->auth_key])
            ->andFilterWhere(['like', 'password_hash', $this->password_hash])
            ->andFilterWhere(['like', 'password_reset_token', $this->password_reset_token])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'verification_token', $this->verification_token]);

        return $dataProvider;
    }
}