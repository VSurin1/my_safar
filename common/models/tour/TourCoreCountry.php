<?php

namespace common\models\tour;

use common\models\Country;
use common\models\TourCore;

/**
 * This is the model class for table "tour_core_country".
 *
 * @property int $id
 * @property int $tour_core_id
 * @property int $country_id
 * @property int $type
 *
 * @property TourCore $tourCore
 * @property Country $country
 */
class TourCoreCountry extends \yii\db\ActiveRecord
{
    const TYPE_FROM = 1;
    const TYPE_TO = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_core_country';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_core_id', 'country_id', 'type'], 'required', 'message' => 'Значение не может быть пустым'],
            [['tour_core_id', 'country_id', 'type'], 'integer'],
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
            'country_id' => 'Country ID',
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
     * Gets query for [[Country]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::className(), ['id' => 'country_id']);
    }
}
