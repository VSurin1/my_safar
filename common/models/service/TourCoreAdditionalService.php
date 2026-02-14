<?php

namespace common\models\service;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use common\models\TourCore;

/**
 * This is the model class for table "tour_core_additional_service".
 *
 * @property int $id
 * @property int $additional_service_id
 * @property int $tour_core_id
 * @property int|null $enabled
 *
 * @property AdditionalService $additionalService
 */
class TourCoreAdditionalService extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_core_additional_service';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['additional_service_id', 'tour_core_id'], 'required'],
            [['additional_service_id', 'tour_core_id', 'enabled'], 'integer'],
            [
                ['additional_service_id'], 'exist', 'skipOnError' => true,
                'targetClass' => AdditionalService::className(),
                'targetAttribute' => ['additional_service_id' => 'id']
            ],
            [
                ['tour_core_id'], 'exist', 'skipOnError' => true,
                'targetClass' => TourCore::className(),
                'targetAttribute' => ['tour_core_id' => 'id']
            ],
        ];
    }

    /**
     * Gets query for [[AdditionalService]].
     *
     * @return ActiveQuery
     */
    public function getAdditionalService(): ActiveQuery
    {
        return $this->hasOne(AdditionalService::className(), ['id' => 'additional_service_id']);
    }

    /**
     * Gets query for [[TourCore]].
     *
     * @return ActiveQuery
     */
    public function getTourCore(): ActiveQuery
    {
        return $this->hasOne(TourCore::className(), ['id' => 'tour_core_id']);
    }
}
