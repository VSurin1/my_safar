<?php

namespace backend\models\search\hotel;

use common\models\hotel\HotelOrder;
use common\models\User;
use common\models\visa\VisaOrder;
use yii\data\ActiveDataProvider;

class HotelOrderSearch extends HotelOrder
{
    public $email;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'room_id'], 'integer'],
            [['date', 'email'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return \yii\base\Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return \yii\data\ActiveDataProvider
     */
    public function search($params)
    {
        $query = HotelOrder::find()->joinWith(['user'], false);

        // add conditions that should always apply here
//        $query->andWhere(['room_id' => $room_id]);

        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
             $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'hotel_order.id' => $this->id,
            'hotel_order.user_id' => $this->user_id,
            'hotel_order.room_id' => $this->room_id,
        ]);

        $query->andFilterWhere(['like', 'user.email', $this->email]);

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
        $query = HotelOrder::find()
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
            ['like', '{{%user}}.email', !empty($this->email) ? $this->email : ''],
            ['like', '{{%user_detail}}.full_name', !empty($this->user->userDetail->full_name) ? $this->user->userDetail->full_name : ''],
        ]);

        return $dataProvider;
    }
}