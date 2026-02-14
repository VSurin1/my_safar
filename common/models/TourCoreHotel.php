<?php

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%tour_core_hotel}}".
 *
 * @property int $id
 * @property int $tour_id
 * @property int $hotel_room_id
 * @property int $relative_check_in_date_in_day
 * @property int $number_of_nights
 * @property int $number_of_rooms
 *
 * @property int $country
 * @property int $resort
 * @property int $hotel
 *
 * @property HotelRoom $hotelRoom
 * @property TourCore $tour
 */
class TourCoreHotel extends ActiveRecord
{
    private $_country;
    private $_resort;
    private $_hotel;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tour_core_hotel}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['hotel_room_id', 'relative_check_in_date_in_day', 'number_of_nights'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['tour_id', 'hotel_room_id'], 'integer'],
            [['hotel_room_id'], 'exist', 'skipOnError' => true, 'targetClass' => HotelRoom::class, 'targetAttribute' => ['hotel_room_id' => 'id']],
            [['tour_id'], 'exist', 'skipOnError' => true, 'targetClass' => TourCore::class, 'targetAttribute' => ['tour_id' => 'id']],

            [['relative_check_in_date_in_day'], 'integer', 'min' => 0],
            [['number_of_nights', 'number_of_rooms'], 'integer', 'min' => 1],

            [['country'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country' => 'id']],
            [['resort'], 'exist', 'skipOnError' => true, 'targetClass' => Resort::class, 'targetAttribute' => ['resort' => 'id']],
            [['hotel'], 'exist', 'skipOnError' => true, 'targetClass' => Hotel::class, 'targetAttribute' => ['hotel' => 'id']],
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
            'hotel_room_id' => 'Номер',
            'relative_check_in_date_in_day' => 'Дата',
            'number_of_nights' => 'Кол-во ночей',
            'number_of_rooms' => 'Кол-во',
            'country' => 'Страна',
            'resort' => 'Курорт',
            'hotel' => 'Отель',
        ];
    }

    /**
     * Gets query for [[HotelRoom]].
     *
     * @return ActiveQuery
     */
    public function getHotelRoom()
    {
        return $this->hasOne(HotelRoom::class, ['id' => 'hotel_room_id']);
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(TourCore::class, ['id' => 'tour_id'])->inverseOf('tourCoreHotels');
    }

    /**
     * @return int
     */
    public function getCountry()
    {
        return ($this->hotelRoom ? $this->hotelRoom->hotel->resort->country_id : $this->_country);
    }

    public function setCountry($value)
    {
        $this->_country = $value;
    }

    /**
     * @return int
     */
    public function getResort()
    {
        return ($this->hotelRoom ? $this->hotelRoom->hotel->resort_id : $this->_resort);
    }

    public function setResort($value)
    {
        $this->_resort = $value;
    }

    /**
     * @return int
     */
    public function getHotel()
    {
        return ($this->hotelRoom ? $this->hotelRoom->hotel_id : $this->_hotel);
    }

    public function setHotel($value)
    {
        $this->_hotel = $value;
    }
}
