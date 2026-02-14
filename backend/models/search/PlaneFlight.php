<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\PlaneFlight as PlaneFlightModel;

/**
 * PlaneFlight represents the model behind the search form of `common\models\PlaneFlight`.
 */
class PlaneFlight extends PlaneFlightModel
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'from_airport_id', 'to_airport_id', 'status'], 'integer'],
            [['date_time', 'duration'], 'safe'],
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
        $query = PlaneFlightModel::find();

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
            'date_time' => $this->date_time,
            'duration' => $this->duration,
            'from_airport_id' => $this->from_airport_id,
            'to_airport_id' => $this->to_airport_id,
            'status' => $this->status,
        ]);

        return $dataProvider;
    }
}
