<?php

namespace common\models\hotel;

use yii\db\ActiveRecord;

class HotelOrderRooms extends ActiveRecord
{
    public static function tableName()
    {
        return 'hotel_order_rooms';
    }

    public function rules()
    {
        return [
            [['hotel_order_id', 'hotel_room_id', 'person'], 'required'],
            [['hotel_order_id', 'hotel_room_id', 'person'], 'integer'],
        ];
    }
}
