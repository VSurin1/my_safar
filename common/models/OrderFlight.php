<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%order_flight}}".
 *
 * !!!IMPORTANT!!!
 * see ../../console/migrations/m200309_181232_insert_update_trigger_4_order_flight.php
 * before_insert_order_flight and before_update_order_flight trigger in mysql
 *
 * @property int $id
 * @property int|null $order_id
 * @property int|null $plane_flight_place_id
 * @property int|null $place_count
 *
 * @property PlaneFlightPlace $planeFlightPlace
 * @property Order $order
 */
class OrderFlight extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%order_flight}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['order_id', 'plane_flight_place_id', 'place_count'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['order_id', 'plane_flight_place_id', 'place_count'], 'integer'],
            [['plane_flight_place_id'], 'exist', 'skipOnError' => true, 'targetClass' => PlaneFlightPlace::class, 'targetAttribute' => ['plane_flight_place_id' => 'id']],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order ID',
            'plane_flight_place_id' => 'Plane Flight Place ID',
            'place_count' => 'Place Count',
        ];
    }

    /**
     * Gets query for [[PlaneFlightPlace]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPlaneFlightPlace()
    {
        return $this->hasOne(PlaneFlightPlace::class, ['id' => 'plane_flight_place_id'])->inverseOf('orderFlights');
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }
}
