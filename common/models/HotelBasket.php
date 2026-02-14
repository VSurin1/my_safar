<?php

namespace common\models;

use Yii;
use Exception;
use frontend\models\form\HotelForm;
use yii\base\InvalidConfigException;
use yii\db\Exception as DBException;
use common\Interfaces\BasketItemInterface;
use common\helpers\CurrencyHelper;

/**
 * Class HotelBasket
 *
 * @property-read string $id
 * @property-read string $checkInDateAsTimestamp
 * @property-read string $checkOutDateAsTimestamp
 * @property-read string $hotelName
 * @property-read string $cityName
 * @property-read string $nutritionAbbr
 * @property-read string $placement
 * @property-read string $sourcePrice
 * @property-read string $rate
 * @property-read string $adults
 * @property-read string $childrens
 * @property-read string $babies
 *
 * @property-read string $priceFormatted
 */
class HotelBasket extends BasketItem implements BasketItemInterface
{
    const TEMPLATE = 'hotels';

    /**
     * @var HotelRoom
     */
    private $_hotelRoomModel = null;
    private $_data = [];

    private $hotel = null;

    public $checkInDate = null;
    public $numberOfNights = null;
    public $numberOfRooms = null;
    public $modelHotel = null;
    public $start_date = null;
    public $end_date = null;

    public $adults;

    public $childrens;

    public $babies;

    /**
     * @param $models HotelRoom[]
     * @param $hotelForm HotelForm
     * @return self[]
     * @throws InvalidConfigException
     */
    public static function createFromModels($models, $hotelForm)
    {
        $objects = [];
        foreach ($models as $model) {
            $obj = new self();
            $obj->_hotelRoomModel = $model;
            $obj->checkInDate = date('Y-m-d', strtotime($hotelForm->check_in_date));
            $obj->numberOfNights = $hotelForm->numberOfNights;
            $obj->numberOfRooms = 1;
            $obj->adults = $hotelForm->adults;
            $obj->childrens = $hotelForm->childrens;
            $obj->babies = $hotelForm->babies;
            $objects[] = $obj;
        }

        return $objects;
    }

    /**
     * @param $models HotelRoom[]
     * @param $hotelForm HotelForm
     * @return self[]
     * @throws InvalidConfigException
     */
    public static function createFromModels2($models, $hotelForm)
    {

        $objects = [];
        foreach ($models as $model) {
            $obj = new self();
            $obj->_hotelRoomModel = $model;
            $obj->checkInDate = $hotelForm->check_in_date ? date('Y-m-d', strtotime($hotelForm->check_in_date)) : date('Y-m-d');
            $obj->numberOfNights = $hotelForm->numberOfNights;
            $obj->numberOfRooms = 1;
            $obj->adults = $hotelForm->adults;
            $obj->childrens = $hotelForm->childrens;
            $obj->babies = $hotelForm->babies;

            $objects[] = $obj;
        }

        return $objects;
    }

    /**
     * @param $models TourHotel[]
     * @param $quantityMultiplier integer
     * @return self[]
     */
    public static function createFromTourHotelModels($models)
    {
        $objects = [];
        foreach ($models as $model) {
            $obj = new self();

            $obj->modelHotel = $model->hotel;

            $objects[] = $obj;
        }
        return $objects;
    }

    /**
     * @inheritDoc
     */
    public function getUid()
    {
        return 'hotel: ' . $this->id . '|' . $this->checkInDate . '|' . $this->numberOfNights;
    }

    /**
     * @inheritDoc
     */
    public function getPrice()
    {
        return CurrencyHelper::getHotelRoomPrice([
            'modelHotelRoom' => $this->_hotelRoomModel,
            'adults' => $this->adults,
            'childrens' => $this->childrens,
            'babies' => $this->babies,
            'numberOfNights' => $this->numberOfNights
        ]);
    }

    public function getRoomsAvailable()
    {
        return count($this->_hotelRoomModel->hotel->getAvailableRooms());
    }

    public function getPriceFormatted($price = false)
    {
        if ($price) {
            return CurrencyHelper::convertToCurrentCurrency($price);
        }

        return CurrencyHelper::convertToCurrentCurrency($this->price);
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForBasket()
    {
        return [
            'id' => $this->id,
            'checkInDate' => $this->checkInDate,
            'numberOfNights' => $this->numberOfNights,
            'numberOfRooms' => $this->numberOfRooms,
        ];
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForOrder()
    {
        return [
            'id' => $this->id,
            'hotelName' => $this->hotelName,
            'cityName' => $this->resortName,
            'nutritionAbbr' => $this->nutritionAbbr,
            'placement' => $this->placement,
            'price' => $this->sourcePrice,
            'checkInDate' => $this->checkInDate,
            'numberOfNights' => $this->numberOfNights,
            'numberOfRooms' => $this->numberOfRooms,
            'rate' => $this->rate,
        ];
    }

    /**
     * @inheritDoc
     */
    public static function loadFromBasket($config, $id)
    {
        $obj = new self();
        $obj->_hotelRoomModel = HotelRoom::getQuery()->where(['{{%hotel_room}}.id' => $config['id']])->one();
        $obj->checkInDate = $config['checkInDate'];
        $obj->numberOfNights = $config['numberOfNights'];
        $obj->numberOfRooms = $config['numberOfRooms'];
        $obj->type = self::TYPE_BASKET;
        $obj->_basketId = $id;
        return $obj;
    }

    /**
     * @inheritDoc
     */
    public static function loadFromOrder($config, $id)
    {
        $model = new self();
        $model->numberOfRooms = $config['numberOfRooms'];
        $model->numberOfNights = $config['numberOfNights'];
        $model->checkInDate = $config['checkInDate'];
        $model->_basketId = $id;
        $model->type = self::TYPE_ORDER;
        $model->_data = $config;
        return $model;
    }

    /**
     * @inheritDoc
     */
    public function book($orderId)
    {
        try {
            Yii::$app->db->createCommand()->insert(OrderHotel::tableName(), [
                'order_id' => $orderId,
                'hotel_room_id' => $this->id,
                'check_in_date' => $this->checkInDate,
                'check_out_date' => date('Y-m-d', $this->checkOutDateAsTimestamp),
                'number_of_rooms' => $this->numberOfRooms,
            ])->execute();
        } catch (DBException $e) {
            if ($e->errorInfo[2] == 'not enough places') {
                Yii::$app->session->addFlash('error', ['title' => 'Заказ не удался', 'body' => 'Недостаточно номеров в отеле ' . $this->hotelName . '.']);
                return false;
            }
            throw $e;
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function unbook($orderId)
    {
        OrderHotel::deleteAll(['order_id' => $orderId]);
        return true;
    }

    /**
     * @inheritDoc
     * @param $item self
     */
    public function merge($item)
    {
        $this->numberOfRooms += $item->numberOfRooms;
    }

    /**
     * @return string
     */
    public function getId(): string
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->id : $this->_data['id']);
    }

    /**
     * @return integer
     */
    public function getCheckInDateAsTimestamp()
    {
        return strtotime($this->checkInDate);
    }

    /**
     * @return integer
     * @throws Exception
     */
    public function getCheckOutDateAsTimestamp()
    {
        return 50;
    }

    /**
     * @return string
     */
    public function getHotelName()
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->hotel->title : $this->_data['hotelName']);
    }
    public function getHotel()
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->hotel : $this->_data['hotel']);
    }

    /**
     * @return string
     */
    public function getHotelImage()
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->hotel->main_image : $this->_data['hotelImage']);
    }

    /**
     * @return string
     */
    public function getHotelTitle()
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->hotel->title : $this->_data['hotelTitle']);
    }

    /**
     * @return string
     */
    public function getHotelSletatID()
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->hotel->sletat_id : $this->_data['hotelID']);
    }

    /**
     * @return string
     */
    public function getResortName()
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->hotel->resort->name : $this->_data['cityName']);
    }

    /**
     * @return string
     */
    public function getNutritionAbbr()
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->nutrition->abbr : $this->_data['nutritionAbbr']);
    }

    /**
     * @return string
     */
    public function getPlacement()
    {
        return ($this->_hotelRoomModel ? ($this->_hotelRoomModel->child_place_count + $this->_hotelRoomModel->place_count) : $this->_data['placement']);
    }

    /**
     * @return string
     */
    public function getSourcePrice()
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->price : $this->_data['price']);
    }

    /**
     * @return integer
     */
    public function getRate()
    {
        return ($this->_hotelRoomModel ? $this->_hotelRoomModel->hotel->rate : $this->_data['rate']);
    }

}