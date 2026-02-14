<?php

namespace common\models\tour;

use common\models\City;
use common\models\TourCore;

/**
 * This is the model class for table "tour_core_city".
 *
 * @property int $id
 * @property int $tour_core_id
 * @property int $city_id
 * @property int $type
 *
 * @property TourCore $tourCore
 * @property City $city
 */
class TourCoreCity extends \yii\db\ActiveRecord
{
    const TYPE_FROM = 1;
    const TYPE_TO = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_core_city';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_core_id', 'city_id', 'type'], 'required', 'message' => 'Значение не может быть пустым'],
            [['tour_core_id', 'city_id', 'type'], 'integer'],
            [['tour_core_id'], 'exist', 'skipOnError' => true, 'targetClass' => TourCore::className(), 'targetAttribute' => ['tour_core_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_core_id' => 'Tour Core ID',
            'city_id' => 'City ID',
            'type' => 'Type',
        ];
    }

    /**
     * Gets query for [[TourCore]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTourCore()
    {
        return $this->hasOne(TourCore::className(), ['id' => 'tour_core_id']);
    }

    /**
     * Gets query for [[City]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::className(), ['id' => 'city_id']);
    }
}
