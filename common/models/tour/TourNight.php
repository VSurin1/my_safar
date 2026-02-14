<?php

namespace common\models\tour;

use common\models\Tour;
use yii\db\ActiveRecord;


/**
 * This is the model class for table "{{%tour_nights}}".
 *
 * @property int $id
 * @property int $count
 */
class TourNight extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tour_nights}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['count'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'count' => 'Количество ночей',
        ];
    }
    
    public static function findOrCreate(int $nights)
    {

        $tourNight = TourNight::findOne(['count' => $nights]);

        if(!isset($tourNight)) {
            $tourNight = new TourNight();
            $tourNight->count = $nights;
            $tourNight->save();
        }

        return $tourNight;
    }


    public static function getAvailableDaysOnDate($date, $options = null): array
    {
        $convertedStartDate = date('Y-m-d', strtotime($date)); // Convert date format

        $query = Tour::find()
            ->select('tour_core.number_of_nights')
            ->leftJoin('tour_core', 'tour.tour_core_id = tour_core.id')
            ->leftJoin('tour_core_city AS sender', 'tour_core.id = sender.tour_core_id')
            ->leftJoin('tour_core_city AS receiver', 'tour_core.id = receiver.tour_core_id')
            ->where(['DATE_FORMAT(start_date, "%Y-%m-%d")' => $convertedStartDate]);


        if (isset($options['from_city_id']) && isset($options['to_city_id'])) {
            $query->andWhere(['sender.city_id' => $options['from_city_id']])
                ->andWhere(['receiver.city_id' => $options['to_city_id']])
                ->andWhere('sender.tour_core_id = tour.tour_core_id')
                ->andWhere('receiver.tour_core_id = tour.tour_core_id');

        }

        return $query->distinct()
            ->asArray()
            ->column();
    }


}