<?php
namespace common\models\hotel\room;

use common\models\HotelRoom;
use yii\db\ActiveRecord;


/*
 * @property int $id
 * @property int $room_id
 * @property datetime $date_from
 * @property datetime $date_to
 * @property float $price
 */
class RoomDaysRange extends ActiveRecord
{
    public static function tableName()
    {
        return 'room_days_range';
    }

    public function rules()
    {
        return [
            [['room_id', 'date_from', 'date_to', 'price'], 'required'],
            [['room_id'], 'integer'],
            [['date_from', 'date_to'], 'date', 'format' => 'php:Y-m-d'],
            [['price'], 'number'],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => HotelRoom::className(), 'targetAttribute' => ['room_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'room_id' => 'Room ID',
            'date_from' => 'Date From',
            'date_to' => 'Date To',
            'price' => 'Price',
        ];
    }

    public function getRoom()
    {
        return $this->hasOne(HotelRoom::className(), ['id' => 'room_id']);
    }
}