<?php

namespace backend\models\search\visa;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\visa\VisaOrder;
use common\models\User;

/**
 * VisaOrderSearch represents the model behind the search form of `common\models\visa\VisaOrder`.
 */
class VisaOrderSearch extends VisaOrder
{
    public $email;
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'country_id', 'visa_view_id', 'people_count'], 'integer'],
            [['date', 'email'], 'safe'],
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
        $query = VisaOrder::find()->joinWith(['user'], false);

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
        $query->andFilterWhere(['AND',
            'id' => $this->id,
            'user_id' => $this->user_id,
            'country_id' => $this->country_id,
            'visa_view_id' => $this->visa_view_id,
            'people_count' => $this->people_count,
            'date' => $this->date,
            ['like', '{{%user}}.email', $this->email],
        ]);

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
        $query = VisaOrder::find()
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
