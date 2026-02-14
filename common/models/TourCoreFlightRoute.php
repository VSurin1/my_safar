<?php

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%tour_core_flight_route}}".
 *
 * @property int $id
 * @property int $tour_id
 * @property int $from_airport_id
 * @property int $to_airport_id
 * @property int $relative_date_in_day
 *
 * @property Airport $fromAirport
 * @property Airport $toAirport
 * @property TourCore $tour
 */
class TourCoreFlightRoute extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tour_core_flight_route}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['from_airport_id', 'to_airport_id', 'relative_date_in_day'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['from_airport_id', 'to_airport_id'], 'integer'],
            [['from_airport_id'], 'exist', 'skipOnError' => true, 'targetClass' => Airport::class, 'targetAttribute' => ['from_airport_id' => 'id']],
            [['to_airport_id'], 'exist', 'skipOnError' => true, 'targetClass' => Airport::class, 'targetAttribute' => ['to_airport_id' => 'id']],
            [['tour_id'], 'exist', 'skipOnError' => true, 'targetClass' => TourCore::class, 'targetAttribute' => ['tour_id' => 'id']],
            ['relative_date_in_day', 'integer', 'min' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Тур',
            'from_airport_id' => 'Из аэропорта',
            'to_airport_id' => 'В аэропорт',
            'relative_date_in_day' => 'Дата',
        ];
    }

    /**
     * Gets query for [[FromAirport]].
     *
     * @return ActiveQuery
     */
    public function getFromAirport()
    {
        return $this->hasOne(Airport::class, ['id' => 'from_airport_id']);
    }

    /**
     * Gets query for [[ToAirport]].
     *
     * @return ActiveQuery
     */
    public function getToAirport()
    {
        return $this->hasOne(Airport::class, ['id' => 'to_airport_id']);
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(TourCore::class, ['id' => 'tour_id'])->inverseOf('tourCoreFlightRoutes');
    }
}
