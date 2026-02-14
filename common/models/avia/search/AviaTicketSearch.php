<?php

namespace common\models\avia\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\avia\AviaTicket;

/**
 * AviaTicketSearch represents the model behind the search form of `common\models\avia\AviaTicket`.
 */
class AviaTicketSearch extends AviaTicket
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'avia_direction_id', 'city_departure_id', 'city_arrival_id'], 'integer'],
            [['time_departure', 'time_arrival', 'avia_airline_id', 'flight_name', 'class', 'created_at', 'updated_at', 'deleted_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params): ActiveDataProvider
    {
        $query = AviaTicket::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'avia_direction_id' => $this->avia_direction_id,
            'time_departure' => $this->time_departure,
            'time_arrival' => $this->time_arrival,
            'city_departure_id' => $this->city_departure_id,
            'city_arrival_id' => $this->city_arrival_id,
        ]);

        $query->andFilterWhere(['is', 'departure_ticket_id', new \yii\db\Expression('null')]);

        $query->andFilterWhere(['like', 'avia_airline_id', $this->avia_airline_id])
            ->andFilterWhere(['like', 'flight_name', $this->flight_name])
            ->andFilterWhere(['like', 'class', $this->class]);

        return $dataProvider;
    }
}