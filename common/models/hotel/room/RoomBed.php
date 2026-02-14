<?php

namespace common\models\hotel\room;

use yii\db\ActiveRecord;

/**
 * @property Bed $bed
 */
class RoomBed extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%room_beds}}';
    }

    public function rules()
    {
        return [
            [['room_id', 'bed_id'], 'required'],
            [['room_id', 'bed_id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'room_id' => 'Номер',
            'bed_id' => 'Кровать',
        ];
    }

    public function getBed()
    {
        return $this->hasOne(Bed::class, ['id' => 'bed_id']);
    }
}