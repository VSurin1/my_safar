<?php

namespace frontend\models\form;

use common\models\PlaneFlightRoute;
use yii\base\Model;
use yii\db\Exception;

class FlightForm extends Model
{
    public $id = null;
    public $from;
    public $to;
    public $date;

    public function rules()
    {
        return [
            [['date', 'from', 'to'], 'required'],
            [['date'], 'date', 'format' => 'php:d.m.Y', 'min' => date('d.m.Y')],
        ];
    }

    /**
     * @param $numberOfPassengers int
     * @param $flightClass int common\models\PlaceClass::id
     * @return integer[][] array of arrays with plane_flight_place.id
     * @throws Exception
     */
    public function findIds($numberOfPassengers, $flightClass)
    {
        return PlaneFlightRoute::findIds($this->from, $this->to, $this->date, $numberOfPassengers, $flightClass);
    }
}