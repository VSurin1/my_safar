<?php

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%plane_flight_place}}".
 *
 * @property int $id
 * @property int $plane_flight_id
 * @property int $place_class_id
 * @property int $place_count
 * @property int $price
 *
 * @property OrderFlight[] $orderFlights
 * @property PlaceClass $placeClass
 * @property PlaneFlight $planeFlight
 * @property-read integer $numberOfFreePlaces
 */
class PlaneFlightPlace extends ActiveRecord
{
    const SCENARIO_CREATE_FLIGHT = 'create-flight';

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_CREATE_FLIGHT] = [
            'place_class_id',
            'place_count',
            'price',
        ];
        return $scenarios;
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%plane_flight_place}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['plane_flight_id', 'place_class_id'], 'required', 'message' => 'Значение не может быть пустым'],
            [['plane_flight_id', 'place_class_id'], 'integer'],
            [['place_count'], 'integer', 'max' => 255, 'min' => 0],
            [['place_class_id'], 'exist', 'skipOnError' => true, 'targetClass' => PlaceClass::class, 'targetAttribute' => ['place_class_id' => 'id']],
            [['plane_flight_id'], 'exist', 'skipOnError' => true, 'targetClass' => PlaneFlight::class, 'targetAttribute' => ['plane_flight_id' => 'id']],
            [['price'], 'integer', 'min' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'plane_flight_id' => 'Рейс',
            'place_class_id' => 'Класс',
            'price' => 'Цена в USD',
            'place_count' => 'Количество мест',
        ];
    }

    /**
     * @return ActiveQuery
     */
    public function getPlaceClass()
    {
        return $this->hasOne(PlaceClass::class, ['id' => 'place_class_id'])->inverseOf('planeFlightPlaces');
    }

    /**
     * @return ActiveQuery
     */
    public function getPlaneFlight()
    {
        return $this->hasOne(PlaneFlight::class, ['id' => 'plane_flight_id'])->inverseOf('planeFlightPlaces');
    }

    /**
     * @param $ids
     * @return self[]
     */
    public static function getModelsByIdsForBasket($ids)
    {
        return PlaneFlightPlace::find()
            ->where(['id' => $ids])
            ->indexBy(['id'])
            ->with(['planeFlight' => function (ActiveQuery $query) {
                $query->with(['fromAirport', 'toAirport']);
            }, 'placeClass'])
            ->all();
    }

    /**
     * @return integer
     */
    public function getNumberOfFreePlaces()
    {
        return $this->place_count - $this->getOrderFlights()->sum('place_count');
    }

    /**
     * Gets query for [[OrderFlights]].
     *
     * @return ActiveQuery
     */
    public function getOrderFlights()
    {
        return $this->hasMany(OrderFlight::class, ['plane_flight_place_id' => 'id'])->inverseOf('planeFlightPlace');
    }
}
