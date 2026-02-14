<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "{{%transfer}}".
 *
 * @property int $id
 * @property int $transfer_type_id
 * @property float $price
 * @property int $from_airport_id
 * @property int $from_hotel_id
 * @property int $from_station_id
 * @property int $to_airport_id
 * @property int $to_hotel_id
 * @property int $to_station_id
 * @property integer|null $is_deleted
 *
 * @property int $toId
 *
 * @property TransferType $transferType
 *
 * @property Airport $fromAirport
 * @property Hotel $fromHotel
 * @property Station $fromStation
 * @property Airport $toAirport
 * @property Hotel $toHotel
 * @property Station $toStation
 *
 * @property integer $fromType
 * @property integer $toType
 *
 * @property Airport|Hotel|Station $from
 * @property Airport|Hotel|Station $to
 */
class Transfer extends ActiveRecord
{
    const IS_DELETED = 1;

    private $_fromType;
    private $_toType;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer';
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
     * transfer_type_id, toType, toId, price
     */
    public function rules()
    {
        return [
            [
                ['transfer_type_id', 'price', 'toType', 'toId'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['transfer_type_id', 'toType', 'toId', 'is_deleted'], 'integer'],
            [['price'], 'number'],
            [['transfer_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => TransferType::class, 'targetAttribute' => ['transfer_type_id' => 'id']],
            [['toType'], 'in', 'range' => [TransferStation::TYPE_HOTEL, TransferStation::TYPE_AIRPORT, TransferStation::TYPE_STATION]],
            [['toId'], 'exist', 'skipOnError' => true, 'targetRelation' => 'to'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'transfer_type_id' => 'Тип транспорта',
            'from' => 'Откуда',
            'to' => 'Куда',
            'price' => 'Цена',
            'toType' => 'Тип остановки',
            'toId' => 'Остановка',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransferType()
    {
        return $this->hasOne(TransferType::class, ['id' => 'transfer_type_id'])->inverseOf('transfers');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFromAirport()
    {
        return $this->hasOne(Airport::class, ['id' => 'from_airport_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFromHotel()
    {
        return $this->hasOne(Hotel::class, ['id' => 'from_hotel_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFromStation()
    {
        return $this->hasOne(Station::class, ['id' => 'from_station_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getToAirport()
    {
        return $this->hasOne(Airport::class, ['id' => 'to_airport_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getToHotel()
    {
        return $this->hasOne(Hotel::class, ['id' => 'to_hotel_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getToStation()
    {
        return $this->hasOne(Station::class, ['id' => 'to_station_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFrom()
    {
        switch (true) {
            case $this->from_hotel_id !== null:
                return $this->getFromHotel();
                break;
            case $this->from_airport_id !== null:
                return $this->getFromAirport();
                break;
            case $this->from_station_id !== null:
                return $this->getFromStation();
                break;
            default:
                return null;
                break;
        }
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTo()
    {
        switch (true) {
            case $this->to_hotel_id !== null:
                return $this->getToHotel();
                break;
            case $this->to_airport_id !== null:
                return $this->getToAirport();
                break;
            case $this->to_station_id !== null:
                return $this->getToStation();
                break;
            default:
                return null;
                break;
        }
    }

    /**
     * @return int
     */
    public function getFromType()
    {
        switch (true) {
            case $this->from_hotel_id !== null:
                return TransferStation::TYPE_HOTEL;
                break;
            case $this->from_airport_id !== null:
                return TransferStation::TYPE_AIRPORT;
                break;
            case $this->from_station_id !== null:
                return TransferStation::TYPE_STATION;
                break;
            default:
                return null;
                break;
        }
    }

    /**
     * @param int $fromType
     */
    public function setFromType($fromType)
    {
        $this->_fromType = $fromType;
    }

    /**
     * @return int
     */
    public function getToType()
    {
        switch (true) {
            case $this->to_hotel_id !== null:
                return TransferStation::TYPE_HOTEL;
                break;
            case $this->to_airport_id !== null:
                return TransferStation::TYPE_AIRPORT;
                break;
            case $this->to_station_id !== null:
                return TransferStation::TYPE_STATION;
                break;
            default:
                return null;
                break;
        }
    }

    /**
     * @param int $toType
     */
    public function setToType($toType)
    {
        $this->_toType = $toType;
    }

    /**
     * @return int
     */
    public function getToId()
    {
        return current(array_filter($this->getAllToValues()));
    }

    /**
     * @param int $toId
     */
    public function setToId($toId)
    {
        $currentType = TransferStation::getColumnNameByType($this->_toType);
        foreach (TransferStation::TYPES as $type) {
            $this->{'to_' . $type . '_id'} = ($currentType === $type ? $toId : null);
        }
    }

    /**
     * @return int
     */
    public function getFromId()
    {
        return current(array_filter($this->getAllFromValues()));
    }

    /**
     * @param int $fromId
     */
    public function setFromId($fromId)
    {
        $currentType = TransferStation::getColumnNameByType($this->_fromType);
        foreach (TransferStation::TYPES as $type) {
            $this->{'from_' . $type . '_id'} = ($currentType === $type ? $fromId : null);
        }
    }

    public function getTest()
    {
        return current(array_filter($this->getAllFromValues()));
    }

    private function getAllFromValues()
    {
        return [$this->from_station_id, $this->from_airport_id, $this->from_hotel_id];
    }

    private function getAllToValues()
    {
        return [$this->to_station_id, $this->to_airport_id, $this->to_hotel_id];
    }


    public static function getArrayForDropdownForCityAndType($cityId, $typeId, $forDepDrop = false)
    {
        $routeNameSql = <<<SQL
            CONCAT(
                CASE 
                    WHEN `from_airport`.`id` IS NOT NULL THEN `from_airport`.`title`
                    WHEN `from_hotel`.`id` IS NOT NULL THEN `from_hotel`.`title`
                    WHEN `from_station`.`id` IS NOT NULL THEN `from_station`.`title`
                END,
                ' - ',
                CASE 
                    WHEN `to_airport`.`id` IS NOT NULL THEN `to_airport`.`title`
                    WHEN `to_hotel`.`id` IS NOT NULL THEN `to_hotel`.`title`
                    WHEN `to_station`.`id` IS NOT NULL THEN `to_station`.`title`
                END
            ) as name
        SQL;


        $data = Transfer::find()
            ->select([
                'transfer.id',
                $routeNameSql,
                'from_airport_id',
                'from_hotel_id',
                'from_station_id',
                'to_airport_id',
                'to_hotel_id',
                'to_station_id',
            ])
            ->joinWith([
                'fromAirport from_airport',
                'fromHotel from_hotel',
                'fromStation from_station',
                'toAirport to_airport',
                'toHotel to_hotel',
                'toStation to_station',
            ], true)
            ->where(['transfer_type_id' => $typeId])
            ->andWhere([
                'OR',
                ['from_airport.city_id' => $cityId],
                ['from_hotel.city_id' => $cityId],
                ['from_hotel.resort_id' => $cityId],
                ['from_station.city_id' => $cityId],
            ])
            ->asArray()
            ->indexBy('id')
            ->all();
        return ($forDepDrop ? $data : ArrayHelper::getColumn($data, 'name'));
    }

    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->asArray()->all(), 'title');
    }
}
