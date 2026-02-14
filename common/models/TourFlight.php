<?php

namespace common\models;

use Yii;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "tour_flight".
 *
 * @property int $id
 * @property int $tour_id
 * @property int $type
 * @property string $date
 * @property string $date_to
 * @property string $number
 * @property string $from
 * @property string $to
 * @property string $dep_time
 * @property string $arr_time
 *
 * @property Tour $tour
 */
class TourFlight extends \yii\db\ActiveRecord
{
    const TYPE_DEPARTURE = 1;
    const TYPE_ARRIVAL = 2;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_flight';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['tour_id', 'type', 'date', 'date_to', 'number', 'from', 'to', 'dep_time', 'arr_time'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['tour_id', 'type'], 'integer'],
            [['date', 'date_to'], 'safe'],
            [['number'], 'string', 'max' => 50],
            [['dep_time', 'arr_time'], 'string', 'max' => 10],
            [['from', 'to'], 'string', 'max' => 150],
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
            'date' => 'Date',
            'date_to' => 'Date To',
            'number' => 'Number',
            'from' => 'From',
            'to' => 'To',
            'dep_time' => 'Dep Time',
            'arr_time' => 'Arr Time',
        ];
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(Tour::class, ['id' => 'tour_id'])->inverseOf('tourFlights');
    }
}
