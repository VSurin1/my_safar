<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\db\Exception;

/**
 * This is the model class for table "{{%transfer_station}}".
 *
 * @property int $id
 * @property string $title
 * @property int $city_id
 * @property string $type
 * @property-read string $strType
 *
 * @property City $city
 * @property Transfer[] $transfers
 */
class TransferStation extends ActiveRecord
{
    const TYPE_AIRPORT = 0;
    const TYPE_HOTEL = 1;
    const TYPE_STATION = 2;
    const TYPES = [
        self::TYPE_AIRPORT => 'airport',
        self::TYPE_HOTEL => 'hotel',
        self::TYPE_STATION => 'station',
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%transfer_station}}';
    }

    /**
     * @inheritDoc
     */
    public static function primaryKey()
    {
        return array('id', 'type');
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название остановки',
            'city_id' => 'Город',
            'type' => 'Тип остановки',
        ];
    }

    /**
     * @return bool|void
     * @throws Exception
     */
    public function beforeDelete()
    {
        $this->trySave();
    }

    /**
     * @param bool $insert
     * @return bool|void
     * @throws Exception
     */
    public function beforeSave($insert)
    {
        $this->trySave();
    }

    /**
     * @throws Exception
     */
    private function trySave()
    {
        throw new Exception('This model is read-only');
    }

    public static function getTypes($type = null)
    {
        $types = [
            self::TYPE_AIRPORT => 'Аэропорт',
            self::TYPE_HOTEL => 'Отель',
            self::TYPE_STATION => 'Вокзал',
        ];

        if ($type === null) {
            return $types;
        }

        return (isset($types[$type]) ? $types[$type] : null);
    }

    public function getStrType()
    {
        return self::getTypes($this->type);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return ($this->type == self::TYPE_HOTEL) ? $this->hasOne(Resort::class, ['id' => 'city_id']) : $this->hasOne(City::class, ['id' => 'city_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransfers()
    {
        return $this->hasMany(Transfer::class, ['from_' . self::getColumnNameByType($this->type) . '_id' => 'id']);
    }

    public static function getColumnNameByType($type)
    {
        return self::TYPES[$type];
    }
}
