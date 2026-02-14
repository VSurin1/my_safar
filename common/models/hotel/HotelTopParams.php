<?php

namespace common\models\hotel;

use common\models\Hotel;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class HotelTopParams  extends ActiveRecord
{
    public static function tableName()
    {
        return 'hotel_top_params';
    }

    public function rules()
    {
        return [
            [['hotel_id', 'param_id'], 'required'],
            [['hotel_id', 'param_id'], 'integer'],
            [['hotel_id', 'param_id'], 'unique', 'targetAttribute' => ['hotel_id', 'param_id']],
            [['hotel_id'], 'exist', 'skipOnError' => true, 'targetClass' => Hotel::class, 'targetAttribute' => ['hotel_id' => 'id']],
            [['param_id'], 'exist', 'skipOnError' => true, 'targetClass' => HotelParams::class, 'targetAttribute' => ['param_id' => 'id']],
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
        return $this->hasOne(Hotel::class, ['id' => 'hotel_id']);
    }

    public function getParams()
    {
        return $this->hasMany(Param::class, ['id' => 'param_id']);
    }


    public function getParam()
    {
        return $this->hasOne(Param::class, ['id' => 'param_id']);
    }



    public static function getDropdownList(int $hotelId)
    {
        $params = HotelParams::find()
            ->where(['hotel_id' => $hotelId])
            ->all();

       return ArrayHelper::map($params, 'id', 'param.title');
    }



}