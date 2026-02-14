<?php

namespace common\models\tour;

use Yii;
use yii\db\ActiveQuery;
use common\models\Tour;

/**
 * This is the model class for table "tour_madinah_makkah".
 *
 * @property int $id
 * @property int $tour_id
 * @property string $double
 * @property string $triple
 * @property string $quadra
 * @property int $male
 * @property int $female
 * @property int $total
 */
class TourMadinahMakkah extends \yii\db\ActiveRecord
{
    const TYPE_MADINAH = 1;
    const TYPE_MAKKAH = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_madinah_makkah';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_id', 'double', 'triple', 'quadra', 'male', 'female', 'total', 'type'], 'required'],
            [['tour_id', 'male', 'female', 'total', 'type'], 'integer'],
            [['double', 'triple', 'quadra'], 'string', 'max' => 50],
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
            'double' => 'Double',
            'triple' => 'Triple',
            'quadra' => 'Quadra',
            'male' => 'Male',
            'female' => 'Female',
            'total' => 'Total',
        ];
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(Tour::class, ['id' => 'tour_id'])->inverseOf('tourMadinahMakkah');
    }
}
