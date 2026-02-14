<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\helpers\DateHelper;
use Yii;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "tour_transport".
 *
 * @property int $id
 * @property int $tour_id
 * @property string $from
 * @property string $to
 * @property string $date_time
 * @property string $flight_number
 * @property string $bus
 * @property string $pickup_location
 */
class TourTransport extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_transport';
    }
    
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['tour_id', 'from', 'to', 'date_time', 'flight_number', 'bus', 'pickup_location'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['tour_id'], 'integer'],
            [['date_time'], 'safe'],
            [['from', 'to'], 'string', 'max' => 150],
            [['flight_number', 'bus'], 'string', 'max' => 50],
            [['pickup_location'], 'string', 'max' => 255],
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
            'from' => 'From',
            'to' => 'To',
            'date_time' => 'Date Time',
            'flight_number' => 'Flight Number',
            'bus' => 'Bus',
            'pickup_location' => 'Место встречи (трансфера)',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->date_time = DateHelper::convertFlightDateToDbDateTime($this->date_time);

            return true;
        }
        return false;
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(Tour::class, ['id' => 'tour_id'])->inverseOf('tourAccommodation');
    }
}
