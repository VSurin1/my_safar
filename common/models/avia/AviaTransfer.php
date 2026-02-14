<?php

namespace common\models\avia;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\helpers\DateHelper;
use common\models\City;
use yii\base\InvalidConfigException;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use Yii;

/**
 * This is the model class for table "{{%avia_transfers}}".
 *
 * @property int $id
 * @property int $avia_ticket_id
 * @property int $city_departure_id
 * @property string $flight_name
 * @property string|null $time_departure
 * @property string|null $time_arrival
 * @property string|null $flight_wait_time
 * @property string $class
 * @property int $avia_airline_id
 * @property string $desc_avia_company
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $deleted_at
 *
 * @property AviaTicket $aviaTicket
 * @property City $cityDeparture
 * @property AviaAirline $aviaAirline
 */
class AviaTransfer extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'avia_transfers';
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
                [
                    'avia_ticket_id', 'city_departure_id', 'flight_name', 'avia_airline_id', 'desc_avia_company'
                ],
                'required'
            ],
            [['avia_ticket_id', 'city_departure_id', 'avia_airline_id'], 'integer'],
            [['flight_name', 'class'], 'string', 'max' => 255],
            [
                [
                    'time_departure', 'time_arrival', 'flight_wait_time', 'created_at', 'updated_at', 'deleted_at'
                ],
                'safe'
            ],
            [
                ['avia_ticket_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaTicket::className(),
                'targetAttribute' => ['avia_ticket_id' => 'id']
            ],
            [
                ['city_departure_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(),
                'targetAttribute' => ['city_departure_id' => 'id']
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'city_departure_id' => 'Город отправления',
            'flight_name' => 'Рейс',
            'avia_airline_id' => 'Название авиокомпании',
            'desc_avia_company' => 'Описание авиокомпании',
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
     * Gets query for [[AviaTicket]].
     *
     * @return ActiveQuery
     */
    public function getAviaTicket(): ActiveQuery
    {
        return $this->hasOne(AviaTicket::className(), ['id' => 'avia_ticket_id']);
    }

    /**
     * Gets query for [[CityDeparture]].
     *
     * @return ActiveQuery
     */
    public function getCityDeparture(): ActiveQuery
    {
        return $this->hasOne(City::className(), ['id' => 'city_departure_id']);
    }

    /**
     * Gets query for [[AviaAirline]].
     *
     * @return ActiveQuery
     */
    public function getAviaAirline(): ActiveQuery
    {
        return $this->hasOne(AviaAirline::className(), ['id' => 'avia_airline_id']);
    }

    /**
     * Возвращяет отформатированную строку времени
     *
     * @param $value
     * @param $format
     * @return string|null
     * @throws InvalidConfigException
     */
    public function getTimeFormat($value, $format = 'php:Y.m.d H:i'): ?string
    {
        Yii::$app->formatter->timeZone = 'UTC';
        return Yii::$app->formatter->asDatetime($value, $format);
    }
}

