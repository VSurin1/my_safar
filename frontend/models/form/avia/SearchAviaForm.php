<?php

namespace frontend\models\form\avia;

use common\models\avia\AviaTicket;
use common\models\transfer\TransferOrder;

class SearchAviaForm extends TransferOrder
{
    public $city_from;
    public $city_to;
    public $date_back;
    public $date_to;
    public $number_of_adults = 1;
    public $number_of_children = 0;
    public $number_of_baby = 0;
    public $class;
    public $type_calendar;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                [
                    'city_from', 'city_to', 'date_departure', 'date_reverse_departure', 'number_of_adults',
                    'number_of_children', 'number_of_baby', 'class', 'type_calendar', 'date_back', 'date_to'
                ],
                'required'
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'city_from' => 'Город отправления',
            'city_to' => 'Город прибытия',
            'date_departure' => 'Дата вылета',
            'date_reverse_departure' => 'Дата обратного вылета',
            'class' => 'Класс обслуживания'
        ];
    }

    public function searchAviaTickets(array $request): array
    {
        $this->load($request);
        $query = AviaTicket::find()
                    ->where(['is not', 'avia_direction_id', new \yii\db\Expression('null')]);
        $formatTime = 'Y-m-d';

        if ($this->type_calendar == 'back') {
            $query->andFilterWhere([
                'class' => $this->class,
                'city_departure_id' => $this->city_to,
                'city_arrival_id' => $this->city_from,
            ]);

            if (!empty($this->date_to)) {
                $query->andWhere(['>', 'time_departure', date($formatTime, strtotime($this->date_to))]);
            }
        } else {
            $query->andFilterWhere([
                'class' => $this->class,
                'city_departure_id' => $this->city_from,
                'city_arrival_id' => $this->city_to,
            ]);
        }

        return $query->all();
    }
}