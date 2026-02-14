<?php

namespace common\models\tour;

use common\models\Tour;
use yii\db\ActiveRecord;

class TourFood extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%tour_food}}';
    }

    public function rules()
    {
        return [
            [['tour_id', 'food_id'], 'required'],
            [['tour_id', 'food_id'], 'integer'],
            ['food_price', 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'food_id' => 'Питание',
            'food_price' => 'Цена за питание',
        ];
    }

    public function getTour()
    {
        return $this->hasOne(Tour::class, ['id' => 'tour_id']);
    }
}
