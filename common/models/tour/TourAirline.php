<?php

namespace common\models\tour;

use Yii;
use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\Tour;
use common\models\City;
use common\helpers\DateHelper;

/**
 * This is the model class for table "tour_airline".
 *
 * @property int $id
 * @property int $tour_id
 * @property string $time_departure
 * @property string $time_arrival
 * @property int|null $city_from
 * @property int|null $city_to
 * @property string $flight_name
 * @property string $company_name
 *
 * @property Tour $tour
 * @property City $cityFrom
 * @property City $cityTo
 */
class TourAirline extends \yii\db\ActiveRecord
{
    const CLASS_BUSINESS = 'business';
    const CLASS_ECONOMY = 'economy';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_airline';
    }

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
                ['tour_id', 'time_departure', 'time_arrival', 'flight_name', 'company_name'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['tour_id', 'city_from', 'city_to'], 'integer'],
            [['time_departure', 'time_arrival'], 'safe'],
            [['flight_name', 'company_name', 'time_of_travel'], 'string', 'max' => 255],
            [['class'], 'default', 'value' => null],
            [['class'], 'in', 'range' => ['business', 'economy']],
            [['weight'], 'number'],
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
            'time_departure' => 'Время отправления',
            'time_arrival' => 'Время прибытия',
            'city_from' => 'Город отправления',
            'city_to' => 'Город прибытия',
            'flight_name' => 'Рейс',
            'company_name' => 'Название авиакомании',
            'class' => 'Класс',
            'time_of_travel' => 'Время пути',
            'weight' => 'Вес багажа',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->time_arrival = DateHelper::convertFlightDateToDbDateTime($this->time_arrival);
            $this->time_departure = DateHelper::convertFlightDateToDbDateTime($this->time_departure);

            return true;
        }
        return false;
    }


    /**
     * Gets query for [[Tour]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(Tour::className(), ['tour_core_id' => 'tour_id']);
    }

    public function getCityFrom()
    {
        return $this->hasOne(City::className(), ['id' => 'city_from']);
    }

    public function getCityTo()
    {
        return $this->hasOne(City::className(), ['id' => 'city_to']);
    }

    public static function getClasses()
    {
        return [
            self::CLASS_BUSINESS => 'Бизнес',
            self::CLASS_ECONOMY => 'Эконом',
        ];
    }
}
