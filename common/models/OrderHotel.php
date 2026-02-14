<?php

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%order_hotel}}".
 *
 * !!!IMPORTANT!!!
 * see ../../console/migrations/m200310_221801_order_hotel.php
 * before_insert_order_hotel and before_update_order_hotel trigger in mysql
 *
 * @property int $id
 * @property int $order_id
 * @property int $hotel_room_id
 * @property string $check_in_date
 * @property string $check_out_date
 * @property int $number_of_rooms
 *
 * @property HotelRoom $hotelRoom
 * @property Order $order
 */
class OrderHotel extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%order_hotel}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'hotel_room_id', 'check_in_date', 'check_out_date', 'number_of_rooms'], 'required'],
            [['order_id', 'hotel_room_id', 'number_of_rooms'], 'integer'],
            [['check_in_date', 'check_out_date'], 'safe'],
            [['hotel_room_id'], 'exist', 'skipOnError' => true, 'targetClass' => HotelRoom::class, 'targetAttribute' => ['hotel_room_id' => 'id']],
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
            'hotel_room_id' => 'Hotel Room ID',
            'check_in_date' => 'Check In Date',
            'check_out_date' => 'Check Out Date',
            'number_of_rooms' => 'Number Of Rooms',
        ];
    }

    /**
     * Gets query for [[HotelRoom]].
     *
     * @return ActiveQuery
     */
    public function getHotelRoom()
    {
        return $this->hasOne(HotelRoom::class, ['id' => 'hotel_room_id'])->inverseOf('orderHotels');
    }

    /**
     * Gets query for [[Order]].
     *
     * @return ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }
}
