<?php

namespace common\models\hotel;

use common\models\Hotel;
use yii\db\ActiveRecord;

class HotelParams extends ActiveRecord
{
    public static function tableName()
    {
        return 'hotel_params';
    }

    public function rules()
    {
        return [
            [['hotel_id', 'param_id'], 'required'],
            [['hotel_id', 'param_id'], 'integer'],
            [['hotel_id', 'param_id'], 'unique', 'targetAttribute' => ['hotel_id', 'param_id']],
            [['hotel_id'], 'exist', 'skipOnError' => true, 'targetClass' => Hotel::className(), 'targetAttribute' => ['hotel_id' => 'id']],
            [['param_id'], 'exist', 'skipOnError' => true, 'targetClass' => Param::className(), 'targetAttribute' => ['param_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'hotel_id' => 'Hotel ID',
            'param_id' => 'Param ID',
        ];
    }

    public function getHotel()
    {
        return $this->hasOne(Hotel::className(), ['id' => 'hotel_id']);
    }

    public function getParam()
    {
        return $this->hasOne(Param::className(), ['id' => 'param_id']);
    }
}