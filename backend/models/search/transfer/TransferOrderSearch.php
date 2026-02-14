<?php

namespace backend\models\search\transfer;

use common\models\UserDetail;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\transfer\TransferOrder;
use common\models\User;

/**
 * TransferOrderSearch represents the model behind the search form of `common\models\transfer\TransferOrder`.
 */
class TransferOrderSearch extends TransferOrder
{
    public $email;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'transfer_airport_id', 'transfer_id', 'guide_is', 'count_people'], 'integer'],
            [['phone', 'ticket', 'email'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = TransferOrder::find()->joinWith('user');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'user.email' => $this->email,
            'transfer_airport_id' => $this->transfer_airport_id,
            'transfer_id' => $this->transfer_id,
            'guide_is' => $this->guide_is,
            'count_people' => $this->count_people,
        ]);

        $query->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'ticket', $this->ticket]);

        return $dataProvider;
    }

    /**
     * Creates data provider instance with search by users query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function searchUsers($params)
    {
        $query = TransferOrder::find()
            ->joinWith(['user', 'user.userDetail'], false)
            ->groupBy(['{{%user}}.email'])
            ->where(['{{%user}}.status' => User::STATUS_ACTIVE])
            ->orderBy(['id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['AND',
            ['=', '{{%user}}.id', $this->id],
            ['like', '{{%user}}.email', !empty($this->email) ? $this->email : null],
            ['like', '{{%user_detail}}.full_name', !empty($this->user->userDetail->full_name) ? $this->user->userDetail->full_name : ''],
        ]);

        return $dataProvider;
    }
}
