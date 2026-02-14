<?php

namespace common\models\tour;

use common\models\Tour;
use yii\db\ActiveRecord;

class TourVisa extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%tour_visa}}';
    }

    public function rules()
    {
        return [
            [['tour_id', 'visa_id'], 'required'],
            [['tour_id', 'visa_id'], 'integer'],
            ['visa_price', 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'visa_id' => 'Виза',
            'visa_price' => 'Стоимость визы',
        ];
    }

    public function getTour()
    {
        return $this->hasOne(Tour::class, ['id' => 'tour_id']);
    }
}
