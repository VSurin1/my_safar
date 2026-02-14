<?php

namespace common\models;

use DateTime;
use Exception;
use DateInterval;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%plane_flight}}".
 *
 * @property int $id
 * @property string $date_time
 * @property int $status
 * @property int $from_airport_id
 * @property int $to_airport_id
 * @property string $duration
 * @property-read string $title
 * @property-read  integer $departureTimeAsTimestamp
 * @property-read  integer $arrivalTimeAsTimestamp
 * @property-read  integer $travelTimeInSecond
 *
 * @property string $dateTimeAsString
 * @property string $durationAsString
 *
 * @property PlaneFlightPlace[] $planeFlightPlaces
 * @property Airport $fromAirport
 * @property Airport $toAirport
 */
class PlaneFlight extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 10;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%plane_flight}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['dateTimeAsString', 'from_airport_id', 'to_airport_id', 'status'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['from_airport_id', 'to_airport_id', 'status'], 'integer'],
            [['from_airport_id'], 'exist', 'skipOnError' => true, 'targetClass' => Airport::class, 'targetAttribute' => ['from_airport_id' => 'id']],
            [['to_airport_id'], 'exist', 'skipOnError' => true, 'targetClass' => Airport::class, 'targetAttribute' => ['to_airport_id' => 'id']],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],
            [['dateTimeAsString'], 'datetime', 'format' => 'php:Y-m-d H:i'],
            [['durationAsString'], 'date', 'format' => 'php:H:i'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'dateTimeAsString' => 'Дата и время',
            'from_airport_id' => 'С аэропорта',
            'to_airport_id' => 'В аэропорт',
            'status' => 'Статус',
            'durationAsString' => 'Время полета (чч:мм)',
        ];
    }

    /**
     * @return ActiveQuery
     */
    public function getPlaneFlightPlaces()
    {
        return $this->hasMany(PlaneFlightPlace::class, ['plane_flight_id' => 'id'])->inverseOf('planeFlight');
    }

    /**
     * @return ActiveQuery
     */
    public function getFromAirport()
    {
        return $this->hasOne(Airport::class, ['id' => 'from_airport_id'])->inverseOf('planeFlightsFrom');
    }

    /**
     * @return ActiveQuery
     */
    public function getToAirport()
    {
        return $this->hasOne(Airport::class, ['id' => 'to_airport_id'])->inverseOf('planeFlightsTo');
    }

    public function getTitle()
    {
        return $this->fromAirport->title . ' - ' . $this->toAirport->title . ' (' . $this->date_time . ')';
    }

    public static function getStatuses($status = null)
    {
        $statuses = [
            self::STATUS_ACTIVE => 'Активный',
            self::STATUS_INACTIVE => 'Не активный',
        ];
        if ($status !== null) {
            return $statuses[$status];
        }
        return $statuses;
    }

    /**
     * @return false|int
     */
    public function getDepartureTimeAsTimestamp()
    {
        return strtotime($this->date_time);
    }

    /**
     * @return int
     * @throws Exception
     */
    public function getArrivalTimeAsTimestamp()
    {
        return (new DateTime($this->date_time))->add(new DateInterval('P0000-00-00T' . $this->duration))->getTimestamp();
    }

    /**
     * @return int
     */
    public function getTravelTimeInSecond()
    {
        return $this->arrivalTimeAsTimestamp - $this->departureTimeAsTimestamp;
    }

    /**
     * @return boolean
     */
    public function isAvailable()
    {
        return ($this->status === self::STATUS_ACTIVE && $this->departureTimeAsTimestamp > time());
    }

    /**
     * @return string
     */
    public function getDateTimeAsString()
    {
        return substr($this->date_time, 0, -3);
    }

    /**
     * @param string $dateTimeAsString
     */
    public function setDateTimeAsString($dateTimeAsString)
    {
        $this->date_time = $dateTimeAsString . ':00';
    }

    /**
     * @return string
     */
    public function getDurationAsString()
    {
        return substr($this->duration, 0, -3);
    }

    /**
     * @param string $durationAsString
     */
    public function setDurationAsString($durationAsString)
    {
        $this->duration = $durationAsString . ':00';
    }
}