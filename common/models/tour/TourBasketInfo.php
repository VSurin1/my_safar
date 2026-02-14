<?php

namespace common\models\tour;

use common\models\Tour;

/**
 * This is the model class for table "tour_basket_info".
 *
 * @property int $id
 * @property int $tour_id
 * @property int $type
 * @property string $title
 */
class TourBasketInfo extends \yii\db\ActiveRecord
{
    const TYPE_BENEFIT = 1;
    const TYPE_ADDITIONALLY = 2;
    const TYPE_FLIGHT = 3;
    const TYPE_VOYAGE = 4;
    const TYPE_TIME = 5;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_basket_info';
    }


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_id', 'type'], 'required', 'message' => 'Значение не может быть пустым'],
            [['tour_id', 'type'], 'integer'],
            [['title'], 'string', 'max' => 100],
            [['airlines'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Tour ID',
            'type' => 'Type',
            'title' => 'Название',
            'airlines' => 'Авиакомпания',
        ];
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(Tour::className(), ['id' => 'tour_id']);
    }
}
