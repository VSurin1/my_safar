<?php

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "{{%tour_hotel}}".
 *
 * @property int $id
 * @property int $tour_core_id
 * @property int $hotel_id
 *
 * @property TourCore $tourCore
 * @property Hotel $hotel
 */
class TourHotel extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tour_hotel}}';
    }

    const SCENARIO_UPDATE_TOUR = 'update-tour';
    const SCENARIO_DEFAULT = 'default';

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_UPDATE_TOUR] = [];
        return $scenarios;
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_core_id', 'hotel_id'], 'required', 'message' => 'Значение не может быть пустым'],
            [['tour_core_id', 'hotel_id'], 'integer'],
            [['tour_core_id'], 'exist', 'skipOnError' => true, 'targetClass' => TourCore::class, 'targetAttribute' => ['tour_core_id' => 'id']],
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
            'hotel_id' => 'Отель',
        ];
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getTourCore()
    {
        return $this->hasOne(TourCore::class, ['id' => 'tour_core_id']);
    }

    /**
     * Gets query for [[Hotel]].
     *
     * @return ActiveQuery
     */
    public function getHotel()
    {
        return $this->hasOne(Hotel::class, ['id' => 'hotel_id']);
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->asArray()->all(), 'title');
    }
}
