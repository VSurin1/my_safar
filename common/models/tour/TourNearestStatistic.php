<?php

namespace common\models\tour;

/**
 * This is the model class for table "tour_nearest_statistic".
 *
 * @property int $id
 * @property string $week
 * @property integer $available
 */
class TourNearestStatistic extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_nearest_statistic';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['week', 'available'], 'required', 'message' => 'Значение не может быть пустым'],
            ['available', 'integer'],
            [['week'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'week' => 'Название',
            'available' => 'Процент',
        ];
    }
}
