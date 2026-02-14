<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\OrderVisa as OrderVisaModel;

/**
 * OrderVisa represents the model behind the search form of `common\models\OrderVisa`.
 */
class OrderVisa extends OrderVisaModel
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'order_id', 'type', 'gender', 'created_at', 'updated_at'], 'integer'],
            [['passport_scan', 'photo', 'full_name', 'nationality', 'date_of_birth', 'phone', 'series_and_passport_number', 'issued_by'], 'safe'],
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
        $query = OrderVisaModel::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $query->andWhere(['not', ['order_id' => null]]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'order_id' => $this->order_id,
            'type' => $this->type,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'passport_scan', $this->passport_scan])
            ->andFilterWhere(['like', 'photo', $this->photo])
            ->andFilterWhere(['like', 'full_name', $this->full_name])
            ->andFilterWhere(['like', 'nationality', $this->nationality])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'series_and_passport_number', $this->series_and_passport_number])
            ->andFilterWhere(['like', 'issued_by', $this->issued_by]);

        return $dataProvider;
    }
}
