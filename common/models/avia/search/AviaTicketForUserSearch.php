<?php

namespace common\models\avia\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\avia\AviaTicket;
use yii\db\Expression;

/**
 * AviaTicketSearch represents the model behind the search form of `common\models\avia\AviaTicket`.
 *
 * @property int $city_from
 * @property int $city_to
 * @property string $class
 * @property string $date_to
 * @property string $date_back
 * @property int $number_of_adults
 * @property int $number_of_children
 * @property int $number_of_baby
 */
class AviaTicketForUserSearch extends Model
{
    public $city_from;
    public $city_to;
    public $class;
    public $date_to;
    public $date_back;
    public $number_of_adults;
    public $number_of_children;
    public $number_of_baby;

    public $type;
    public $period;
    public $class_service;
    public $luggage;
    public $airline;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                [
                    'city_from', 'city_to', 'class', 'date_to', 'date_back', 'number_of_adults', 'number_of_children',
                    'number_of_baby', 'type', 'period', 'class_service', 'luggage', 'airline',
                ]
                ,'safe'
            ],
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
     * @param $params
     * @param string $type 'to', 'big'
     * @return ActiveDataProvider
     */
    public function searchTo($params, string $type = 'to'): ActiveDataProvider
    {
        $query = AviaTicket::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, 'SearchAviaForm');

        if (!$this->validate()) {
            return $dataProvider;
        }

        $dateTo = date('Y-m-d', strtotime($this->date_to));

        // grid filtering conditions
        $query->andFilterWhere([
            'avia_tickets.city_departure_id' => $this->city_from,
            'avia_tickets.city_arrival_id' => $this->city_to,
            'avia_tickets.avia_airline_id' => $this->airline,
        ]);

        if ($this->class_service) {
            $query->andFilterWhere(['class' => $this->class_service]);
        } else {
            $query->andFilterWhere(['class' => $this->class]);
        }

        if ($this->luggage) {
            $query->innerJoinWith('aviaLuggage');
            $query->andFilterWhere(['avia_luggages.type' => $this->luggage]);
        }

        if ($this->type == 2) {
            $query->innerJoinWith('aviaTransfers');
        } elseif ($this->type == 1) {
            $query->leftJoin('avia_transfers', 'avia_tickets.id = avia_transfers.avia_ticket_id');
            $query->andWhere(['avia_transfers.avia_ticket_id' => null]);
        }

        if ($type === 'to') {
            $query->andFilterWhere(['is', 'arrival_ticket_id', new \yii\db\Expression('null')]);
        } elseif ($type === 'big') {
            $query->andFilterWhere(['is not', 'arrival_ticket_id', new \yii\db\Expression('null')]);
        }

        $query->andFilterWhere(['between', 'time_departure', $dateTo . ' 00:00:00', $dateTo . ' 23:59:59']);

        if ($this->period == 1) {
            $query->andWhere(['between', new Expression('HOUR(time_departure)'), 5, 11]);
        } elseif ($this->period == 2) {
            $query->andWhere(['between', new Expression('HOUR(time_departure)'), 12, 16]);
        } elseif ($this->period == 3) {
            $query->andWhere(['between', new Expression('HOUR(time_departure)'), 17, 23]);
        } elseif ($this->period == 4) {
            $query->andWhere(['between', new Expression('HOUR(time_departure)'), 0, 4]);
        }

        return $dataProvider;
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function searchBack($params): ActiveDataProvider
    {
        $query = AviaTicket::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, 'SearchAviaForm');

        if (!$this->validate()) {
            return $dataProvider;
        }

        $dateBack = date('Y-m-d', strtotime($this->date_back));

        // grid filtering conditions
        $query->andFilterWhere([
            'city_departure_id' => $this->city_to,
            'city_arrival_id' => $this->city_from,
            'class' => $this->class,
        ]);

        $query->andFilterWhere(['is', 'departure_ticket_id', new \yii\db\Expression('null')]);

        $query->andFilterWhere(['between', 'time_departure', $dateBack . ' 00:00:00', $dateBack . ' 23:59:59']);

        return $dataProvider;
    }
}