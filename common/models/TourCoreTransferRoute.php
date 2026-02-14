<?php

namespace common\models;


use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%tour_core_transfer_route}}".
 *
 * @property int $id
 * @property int $tour_id
 * @property int $transfer_id
 * @property int $relative_date_in_day
 * @property string $time
 *
 * @property integer $type
 * @property integer $country
 * @property integer $city
 *
 * @property TourCore $tour
 * @property Transfer $transfer
 */
class TourCoreTransferRoute extends ActiveRecord
{
    private $_type;
    private $_country;
    private $_city;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tour_core_transfer_route}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['transfer_id', 'relative_date_in_day', 'time'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['tour_id', 'transfer_id', 'relative_date_in_day'], 'integer', 'min' => 0],
            [['time'], 'time', 'format' => 'php:H:i'],

            [['tour_id'], 'exist', 'skipOnError' => true, 'targetClass' => TourCore::class, 'targetAttribute' => ['tour_id' => 'id']],
            [['transfer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Transfer::class, 'targetAttribute' => ['transfer_id' => 'id']],

            [['country'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country' => 'id']],
            [['city'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Тур',
            'transfer_id' => 'Трансфер',
            'relative_date_in_day' => 'Дата',
            'time' => 'Время',
            'type' => 'Тип',
            'country' => 'Страна',
            'city' => 'Город',
        ];
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(TourCore::class, ['id' => 'tour_id'])->inverseOf('tourCoreTransferRoutes');
    }

    /**
     * Gets query for [[Transfer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransfer()
    {
        return $this->hasOne(Transfer::class, ['id' => 'transfer_id']);
    }

    /**
     * @return int
     */
    public function getCountry()
    {
        return ($this->transfer ? $this->transfer->from->city->country_id : $this->_country);
    }

    public function setCountry($value)
    {
        $this->_country = $value;
    }

    /**
     * @return int
     */
    public function getCity()
    {
        return ($this->transfer ? $this->transfer->from->city_id : $this->_city);
    }

    public function setCity($value)
    {
        $this->_city = $value;
    }

    /**
     * @return int
     */
    public function getType()
    {
        return ($this->transfer ? $this->transfer->transfer_type_id : $this->_type);
    }

    public function setType($value)
    {
        $this->_type = $value;
    }
}
